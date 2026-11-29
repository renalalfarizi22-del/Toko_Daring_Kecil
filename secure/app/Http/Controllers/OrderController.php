<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\AddressCipher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use RuntimeException;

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

        $order = DB::transaction(function () use ($validated): ?Order {
            $product = Product::findOrFail($validated['product_id']);

            if ($product->stock < $validated['quantity']) {
                return null;
            }

            $product->decrement('stock', $validated['quantity']);

            return Order::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'shipping_address_enc' => AddressCipher::encrypt($validated['shipping_address']),
                'note' => $validated['note'] ?? null,
                'status' => 'baru',
            ]);
        });

        if (! $order) {
            return back()
                ->withErrors(['quantity' => 'Stok produk tidak mencukupi.'])
                ->withInput();
        }

        if (Route::has('orders.show')) {
            return redirect()->route('orders.show', $order->id)->with('status', 'Pesanan berhasil dibuat.');
        }

        return redirect()->route('orders.index')->with('status', 'Pesanan #' . $order->id . ' berhasil dibuat.');
    }

    public function show(int $id): View
    {
        $order = Order::with(['product', 'user'])->findOrFail($id);

        $user = Auth::user();
        if (! $user || ($order->user_id !== $user->id && $user->role !== 'admin')) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // Dekripsi hanya dilakukan setelah otorisasi pemilik atau admin lolos.
        $decryptedAddress = $this->decryptAddress($order->shipping_address_enc);

        return view('orders.show', [
            'order' => $order,
            'decryptedAddress' => $decryptedAddress,
        ]);
    }

    public function edit(int $id): View
    {
        $order = Order::with('product')->findOrFail($id);
        $this->ensureOwner($order);

        return view('orders.edit', [
            'order' => $order,
            'decryptedAddress' => $this->decryptAddress($order->shipping_address_enc),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $order = Order::findOrFail($id);
        $this->ensureOwner($order);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $updated = DB::transaction(function () use ($order, $validated): bool {
            $product = Product::findOrFail($order->product_id);
            $diff = $validated['quantity'] - $order->quantity;

            if ($diff > 0 && $product->stock < $diff) {
                return false;
            }

            if ($diff > 0) {
                $product->decrement('stock', $diff);
            } elseif ($diff < 0) {
                $product->increment('stock', abs($diff));
            }

            $order->update([
                'quantity' => $validated['quantity'],
                'shipping_address_enc' => AddressCipher::encrypt($validated['shipping_address']),
                'note' => $validated['note'] ?? null,
            ]);

            return true;
        });

        if (! $updated) {
            return back()
                ->withErrors(['quantity' => 'Stok produk tidak mencukupi untuk penambahan jumlah.'])
                ->withInput();
        }

        if (Route::has('orders.show')) {
            return redirect()->route('orders.show', $order->id)->with('status', 'Pesanan berhasil diperbarui.');
        }

        return redirect()->route('orders.index')->with('status', 'Pesanan #' . $order->id . ' berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $order = Order::findOrFail($id);
        $this->ensureOwner($order);

        DB::transaction(function () use ($order): void {
            if ($order->status !== 'dibatalkan') {
                $order->product()->increment('stock', $order->quantity);
                $order->update(['status' => 'dibatalkan']);
            }
        });

        return redirect()->route('orders.index')->with('status', 'Pesanan #' . $order->id . ' berhasil dibatalkan.');
    }

    private function ensureOwner(Order $order): void
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }
    }

    private function decryptAddress(string $payload): string
    {
        try {
            return AddressCipher::decrypt($payload);
        } catch (RuntimeException) {
            return '[Alamat belum terenkripsi]';
        }
    }
}
