<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('product')
            ->where('user_id', Auth::id())
            ->orderBy('id', 'desc')
            ->get();

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function create(Request $request): View
    {
        $products = Product::orderBy('id', 'asc')->get();
        $selectedProductId = (int) $request->query('product_id', 0);

        return view('orders.create', [
            'products' => $products,
            'selectedProductId' => $selectedProductId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        if ($product->stock < $validated['quantity']) {
            return back()
                ->withErrors(['quantity' => 'Stok produk tidak mencukupi.'])
                ->withInput();
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            // Versi rentan: alamat disimpan apa adanya (tanpa enkripsi AES-256-GCM).
            'shipping_address_enc' => $validated['shipping_address'],
            'note' => $validated['note'] ?? null,
            'status' => 'baru',
        ]);

        $product->decrement('stock', $validated['quantity']);

        return redirect()->route('orders.show', $order->id)->with('status', 'Pesanan berhasil dibuat.');
    }

    public function show(int $id): View
    {
        // Celah Syarat 10 (sengaja - IDOR): mengambil pesanan berdasarkan ID tanpa cek kepemilikan atau role admin.
        $order = Order::with(['product', 'user'])->findOrFail($id);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function edit(int $id): View
    {
        // Celah Syarat 10 (sengaja - IDOR): tanpa cek kepemilikan.
        $order = Order::with('product')->findOrFail($id);
        $products = Product::orderBy('id', 'asc')->get();

        return view('orders.edit', [
            'order' => $order,
            'products' => $products,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        // Celah Syarat 10 (sengaja - IDOR): tanpa cek kepemilikan.
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update([
            'quantity' => $validated['quantity'],
            'shipping_address_enc' => $validated['shipping_address'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->route('orders.show', $order->id)->with('status', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        // Celah Syarat 10 (sengaja - IDOR): tanpa cek kepemilikan.
        $order = Order::findOrFail($id);
        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('orders.index')->with('status', 'Pesanan #' . $order->id . ' dibatalkan.');
    }
}
