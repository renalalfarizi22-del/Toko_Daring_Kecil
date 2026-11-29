<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AddressCipher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class AdminOrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['user', 'product'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(function (Order $order): Order {
                $order->setAttribute('decrypted_address', $this->decryptAddress($order->shipping_address_enc));

                return $order;
            });

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function updateStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'status' => ['required', 'in:baru,diproses,dikirim,selesai,dibatalkan'],
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $order->update(['status' => $validated['status']]);

        return redirect()->route('admin.orders.index')->with('status', 'Status pesanan #' . $order->id . ' diperbarui.');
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
