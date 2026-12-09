<?php

namespace App\Http\Controllers;

use App\Models\AdminRekening;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function mitra_index(){
        return view('pages.dashboard', [
            'title' => 'Dashboard Mitra',
        ]);
    }

    public function user_home_index(){
        $userId = Auth::user()->id;
        $orders = Order::where('user_id', $userId)->get();

        return view('pages.page_user.home.index', [
            'title' => 'Dashboard User',
            'totalOrders' => $orders->count(),
            'pendingOrders' => $orders->where('status', 'pending')->count(),
            'completedOrders' => $orders->whereIn('status', ['paid', 'shipped', 'done'])->count(),
            'totalBelanja' => $orders->whereIn('status', ['paid', 'shipped', 'done'])->sum('total'),
            'recentOrders' => Order::where('user_id', $userId)->orderByDesc('created_at')->take(5)->get(),
            'products' => Product::with(['catalog', 'mitra'])->where('available', 'tersedia')->latest()->take(4)->get(),
        ]);
    }
    
    public function user_product(){
        $products = Product::with(['catalog', 'mitra', 'sizes', 'colors'])->get();
        $pembayarans = AdminRekening::all();
        return view('pages.page_user.product.index', [
            'title' => 'Produk User',
            'products' => $products,
            'pembayarans' => $pembayarans
        ]);
    }

    public function user_cart(){
        $products = Product::with(['catalog', 'mitra', 'sizes', 'colors'])->get();
        $carts = Cart::with('product', 'user')->where('user_id', Auth::user()->id)->get();
        $pembayarans = AdminRekening::all();

        return view('pages.page_user.cart.index', [
            'title' => 'Keranjang User',
            'products' => $products,
            'carts' => (!empty($carts)) ? $carts : [],
            'pembayarans' => $pembayarans
        ]);
    }

    public function payOrder(Request $request, $orderId){
        $order = Order::where('user_id', Auth::user()->id)->find($orderId);

        if (!$order) {
            return redirect()->route('user.order.index')->with('error', 'Order tidak ditemukan.');
        }

        if ($request->filled('address')) {
            $order->address = $request->input('address');
        }

        $status = $request->input('status');
        if (in_array($status, ['pending', 'paid', 'shipped', 'done'])) {
            $order->status = $status;
        }

        $order->save();

        return redirect(route('user.order.process', $orderId))->with('success', 'Data order berhasil di prosess');
    }

    public function user_cartCheckout(Request $request) {
        $request->validate([
            'cart_ids' => 'required|array',
            'cart_ids.*' => 'required|integer',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
            'pembayaran' => 'required|string',
        ]);

        $cartIds = $request->input('cart_ids');
        $quantities = $request->input('quantities');

        $carts = Cart::with('product')
            ->where('user_id', Auth::user()->id)
            ->whereIn('id', $cartIds)
            ->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Tidak ada item dalam pesanan.');
        }

        $shipping = $this->parseRupiah($request->input('shipping'));
        $admin = $this->parseRupiah($request->input('admin'));

        $lineItems = [];
        $subtotal = 0;

        foreach ($carts as $cart) {
            if (!$cart->product) {
                return back()->with('error', 'Produk pada keranjang sudah tidak tersedia.');
            }

            $index = array_search($cart->id, $cartIds);
            $qty = intval($quantities[$index] ?? $cart->quantity);
            $qty = max($qty, 1);

            $stock = $cart->product->stock ?? 0;

            if ($qty > $stock) {
                return back()->with('error', "Stok untuk produk {$cart->product->name} tidak mencukupi. Tersedia: $stock.");
            }

            $subtotal += $cart->price * $qty;
            $lineItems[] = ['cart' => $cart, 'qty' => $qty];
        }

        $order = Order::create([
            'user_id' => Auth::user()->id,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'admin_fee' => $admin,
            'total' => $subtotal + $shipping + $admin,
            'status' => 'pending',
            'payment_method' => $request->input('pembayaran'),
        ]);

        foreach ($lineItems as $lineItem) {
            $cart = $lineItem['cart'];
            $qty = $lineItem['qty'];

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product->id,
                'size' => $cart->size,
                'color' => $cart->color,
                'quantity' => $qty,
                'price' => $cart->price,
                'total_price' => $cart->price * $qty,
            ]);

            $cart->product->decrement('stock', $qty);
            $cart->delete();
        }

        $this->createSnapToken($order);

        return redirect(route('user.order', $order->id))->with('success', 'Data Keranjang berhasil dibuat order');
    }

    private function parseRupiah($value): int
    {
        return (int) preg_replace('/\D/', '', (string) $value);
    }

    private function createSnapToken(Order $order): void
    {
        if (empty(config('midtrans.server_key')) || $order->total <= 0) {
            return;
        }

        try {
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production', false);
            \Midtrans\Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
            \Midtrans\Config::$is3ds = (bool) config('midtrans.is_3ds', true);

            $params = [
                'transaction_details' => [
                    'order_id' => 'ORDER-' . $order->id . '-' . time(),
                    'gross_amount' => (int) $order->total,
                ],
                'customer_details' => [
                    'name' => $order->user->name ?? 'User',
                    'email' => $order->user->email ?? '',
                ],
            ];

            $order->snap_token = \Midtrans\Snap::getSnapToken($params);
            $order->save();
        } catch (\Throwable $e) {
            // Midtrans gagal: pesanan tetap dibuat, pembayaran dapat dilakukan manual.
        }
    }

    public function user_order_process($orderId) {
        $order = Order::with('user', 'orderItems.product')
            ->where('user_id', Auth::user()->id)
            ->find($orderId);

        if (!$order) {
            return redirect()->route('user.order.index')->with('error', 'Order tidak ditemukan.');
        }

        return view('pages.page_user.order.process', [
            'title' => 'Order Process',
            'order' => $order,
        ]);
    }

    public function updateQty(Request $request)
    {
        $cart = session()->get('cart');
        $productId = $request->input('product_id');
        $qty = $request->input('qty');

        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] = $qty;
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    public function user_add_cart(Request $request, $product_id) {
        $validated = $request->validate([
            'size' => 'required',
            'color' => 'required',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::find($product_id);

        if (!$product) {
            return redirect()->route('home.index')->with('error', 'Product not found!');
        }

        $qty = (int) $validated['qty'];
        $stock = $product->stock ?? 0;

        if ($qty > $stock) {
            return back()->with('error', "Stok untuk produk {$product->name} tidak mencukupi. Tersedia: $stock.");
        }

        Cart::create([
            'user_id' => Auth::user()->id,
            'product_id' => $product->id,
            'price' => $product->harga,
            'size' => $validated['size'],
            'color' => $validated['color'],
            'price_total' => $product->harga * $qty,
            'quantity' => $qty,
        ]);

        return redirect()->route('home.index')->with('success', 'Product added to cart successfully!');
    }
    
    public function user_add_order(Request $request, $product_id) {
        $validated = $request->validate([
            'size' => 'required',
            'color' => 'required',
            'qty' => 'required|integer|min:1',
            'pembayaran' => 'required|string',
        ]);

        $product = Product::find($product_id);

        if (!$product) {
            return redirect()->route('home.index')->with('error', 'Product not found!');
        }

        $quantity = (int) $validated['qty'];
        $stock = $product->stock ?? 0;

        if ($quantity > $stock) {
            return back()->with('error', "Stok untuk produk {$product->name} tidak mencukupi. Tersedia: $stock.");
        }

        $shipping = $this->parseRupiah($request->input('shipping'));
        $admin = $this->parseRupiah($request->input('admin'));
        $subtotal = $product->harga * $quantity;

        $order = Order::create([
            'user_id' => Auth::user()->id,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'admin_fee' => $admin,
            'total' => $subtotal + $shipping + $admin,
            'status' => 'pending',
            'payment_method' => $validated['pembayaran'],
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'size' => $validated['size'],
            'color' => $validated['color'],
            'quantity' => $quantity,
            'price' => $product->harga,
            'total_price' => $subtotal,
        ]);

        $product->decrement('stock', $quantity);

        $this->createSnapToken($order);

        return redirect(route('user.order', $order->id))->with('success', 'Checkout berhasil dibuat order');
    }

    public function user_delete_cart(Request $request, $product_id) {
        $cart = Cart::where('user_id', Auth::user()->id)->find($product_id);

        if ($cart) {
            $cart->delete();
        }

        return redirect()->route('user.cart')->with('success', 'Product deleted from cart successfully!');
    }
}
