<?php

namespace App\Http\Controllers;

use App\Models\AdminRekening;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'orderItems'])->where('user_id', Auth::user()->id)
            ->orderBy('updated_at', 'desc')
            ->get();
        $rekenings = AdminRekening::all();
        if ($orders->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada pesanan yang ditemukan.');
        }

        return view('pages.page_user.order_user.index', [
            'title' => 'Halaman Orders',
            'orders' => $orders,
            'rekenings' => $rekenings,
            'user' => Auth::user(),
        ]);
    }

    public function user_checkout(Request $request, $orderId){
        $validatedOrder = $request->validate([
            'address' => 'required|string|max:255',
            'pengiriman' => 'required|string|max:50',
        ]);

        $order = Order::with('user', 'orderItems')->find($orderId);

        if (!$order) {
            return redirect()->back()->with('error', 'Order tidak ditemukan.');
        }

        $order->address = $validatedOrder['address'];
        $order->save();

        return redirect(route('user.order.index'))->with('success', 'Order product berhasil dibuat.');
    }

    public function user_order($orderId){
        $order = Order::with('user', 'orderItems')->find($orderId);
        $orderItems = OrderItem::with('order', 'product')->where('order_id', $orderId)->get();

        return view('pages.page_user.order', [
            'title' => 'Keranjang User',
            'order' => $order,
            'orderItems' => $orderItems,
        ]);
    }

}
