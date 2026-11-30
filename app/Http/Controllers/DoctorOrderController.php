<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DoctorOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'medicine'])
            ->latest()
            ->get();

        return view('doctor.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:dikonfirmasi,selesai'],
        ]);

        $order = Order::findOrFail($id);

        if ($order->status === 'selesai') {
            return back()->with('error', 'Pesanan ini sudah selesai.');
        }

        if ($order->status === 'dikonfirmasi' && $validated['status'] === 'dikonfirmasi') {
            return back()->with('error', 'Pesanan ini sudah dikonfirmasi.');
        }

        $order->update([
            'status' => $validated['status'],
        ]);

        $message = $validated['status'] === 'dikonfirmasi'
            ? 'Pesanan berhasil dikonfirmasi.'
            : 'Pesanan berhasil ditandai selesai.';

        return back()->with('success', $message);
    }
}
