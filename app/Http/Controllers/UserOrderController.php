<?php

namespace App\Http\Controllers;

use App\Models\AdminRekening;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['orderItems.product'])
            ->where('user_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.page_user.order.index', [
            'title' => 'Halaman Orders',
            'orders' => $orders,
            'user' => Auth::user(),
        ]);
    }

    public function user_checkout(Request $request, $orderId)
    {
        $validatedOrder = $request->validate([
            'address' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,paid,shipped,done',
        ]);

        $order = Order::with('user', 'orderItems')
            ->where('user_id', Auth::user()->id)
            ->find($orderId);

        if (!$order) {
            return redirect()->route('user.order.index')->with('error', 'Order tidak ditemukan.');
        }

        if (!empty($validatedOrder['address'])) {
            $order->address = $validatedOrder['address'];
        }

        if (!empty($validatedOrder['status'])) {
            $order->status = $validatedOrder['status'];
        }

        $order->save();

        return redirect(route('user.order.index'))->with('success', 'Order product berhasil dibuat.');
    }

    public function transaksi()
    {
        $transaksis = Order::with(['orderItems.product'])
            ->where('user_id', Auth::user()->id)
            ->whereIn('status', ['paid', 'shipped', 'done'])
            ->orderByDesc('created_at')
            ->get();

        return view('pages.page_user.transaksi.index', [
            'title' => 'Transaksi',
            'transaksis' => $transaksis,
        ]);
    }

    public function user_order($orderId)
    {
        $order = Order::with(['user', 'orderItems.product'])
            ->where('user_id', Auth::user()->id)
            ->find($orderId);

        if (!$order) {
            return redirect()->route('user.order.index')->with('error', 'Order tidak ditemukan.');
        }

        $rekening = AdminRekening::where('rekening_bank', $order->payment_method)->first();

        return view('pages.page_user.order.show', [
            'title' => 'Detail Order',
            'order' => $order,
            'rekening' => $rekening,
        ]);
    }
}
