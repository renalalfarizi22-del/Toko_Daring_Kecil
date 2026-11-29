<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    private function ensureAdmin(): void
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus admin.');
        }
    }

    public function index(): View
    {
        $this->ensureAdmin();

        $orders = Order::with(['user', 'product'])->orderBy('id', 'desc')->get();

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function updateStatus(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'status' => ['required', 'in:baru,diproses,dikirim,selesai,dibatalkan'],
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $order->update(['status' => $validated['status']]);

        return redirect()->route('admin.orders.index')->with('status', 'Status pesanan #' . $order->id . ' diperbarui.');
    }
}
