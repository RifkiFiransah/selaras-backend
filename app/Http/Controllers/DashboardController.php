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
        $products = Product::with(['catalog', 'mitra', 'sizes', 'colors'])->get();
        $pembayarans = AdminRekening::all();
        return view('pages.page_user.home', [
            'title' => 'Home User',
            'products' => $products,
            'pembayarans' => $pembayarans
        ]);
    }
    
    public function user_product(){
        $products = Product::with(['catalog', 'mitra', 'sizes', 'colors'])->get();
        $pembayarans = AdminRekening::all();
        return view('pages.page_user.home', [
            'title' => 'Produk User',
            'products' => $products,
            'pembayarans' => $pembayarans
        ]);
    }

    public function user_cart(){
        $products = Product::with(['catalog', 'mitra', 'sizes', 'colors'])->get();
        $carts = Cart::with('product', 'user')->where('user_id', Auth::user()->id)->get();
        $pembayarans = AdminRekening::all();

        return view('pages.page_user.cart', [
            'title' => 'Keranjang User',
            'products' => $products,
            'carts' => (!empty($carts)) ? $carts : [],
            'pembayarans' => $pembayarans
        ]);
    }

    public function checkout_midtrans($orderId, $price_total, $name, $email){
        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;

        $params = array(
            'transaction_details' => array(
                'order_id' => rand(),
                'gross_amount' => 10000,
            ),
            'customer-details' => array(
                'name' => '',
                'email' => ''
            )
        );

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return $snapToken;
    }

    public function payOrder(Request $request, $orderId){
        $order = Order::find($orderId);

        $order->address = $request->input('address');
        $order->status = $request->input('status');

        $order->save();

        return redirect(route('user.order.process', $orderId))->with('success', 'Data order berhasil di prosess');
    }

    public function user_cartCheckout(Request $request) {
        $cartIds = $request->input('cart_ids');
        $quantities = $request->input('quantities');
        $pembayaran = $request->input('pembayaran');

        function parseTotal($string) {
            return (int) str_replace('.', '', $string);
        }        

        $order = [
            'user_id' => Auth::user()->id,
            'subtotal' => parseTotal($request->input('subtotal')),
            'shipping_cost' => parseTotal($request->input('shipping')),
            'admin_fee' => parseTotal($request->input('admin')),
            'total' => parseTotal($request->input('total')),
            'payment_method' => $pembayaran,
        ];

        $order = Order::create($order);

        if (empty($cartIds) || empty($quantities)) {
            return back()->with('error', 'Tidak ada item dalam pesanan.');
        }

        foreach ($cartIds as $index => $cartId) {
            $cart = Cart::with('product')->find($cartId);
    
            if (!$cart) {
                return back()->with('error', 'Cart item tidak ditemukan.');
            }
    
            $qty = intval($quantities[$index]);
            $stock = $cart->product->stock;
    
            if ($qty > $stock) {
                return back()->with('error', "Stok untuk produk {$cart->product->name} tidak mencukupi. Tersedia: $stock.");
            }

            $orderItems = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product->id,
                'size' => $cart->size,
                'color' => $cart->color,
                'quantity' => $qty,
                'price' => $cart->price,
                'total_price' => $cart->price * $qty,
            ]);

            $cart->delete();

            if (!$orderItems) {
                return back()->with('error', 'Order item tidak dapat dilakukan.');
            }
        }

        if($pembayaran == 'transfer'){
            // Set your Merchant Server Key
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
            \Midtrans\Config::$isProduction = false;
            // Set sanitization on (default)
            \Midtrans\Config::$isSanitized = true;
            // Set 3DS transaction for credit card to true
            \Midtrans\Config::$is3ds = true;
    
            $params = array(
                'transaction_details' => array(
                    // 'order_id' => rand(),
                    // 'gross_amount' => 10000,
                    'order_id' => rand(),
                    'gross_amount' => $order->total,
                ),
                'customer-details' => array(
                    'name' => 'user',
                    'email' => 'user@gmail.com'
                )
            );
    
            $snapToken = \Midtrans\Snap::getSnapToken($params);
    
            $order->snap_token = $snapToken;
            $order->save();
        }

        return redirect(route('user.order', $order->id))->with('success', 'Data Keranjang berhasil dibuat order');
    }

    public function user_order_process($orderId) {
        $order = Order::with('user', 'orderItems')->find($orderId);

        return view('pages.page_user.order-process', [
            'title' => 'Order Process',
            'order' => $order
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
        $size = $request->input('size');
        $color = $request->input('color');
        $total = $request->input('total_harga');
        $jumlah = $request->input('qty');
        $userId = Auth::user()->id;
        $product = Product::find($product_id);
    
        $validatedCart = $request->validate([
            'size' => 'required',
            'color' => 'required',
            'total_harga' => 'required',
            'qty' => 'required',
        ]);

        if (!$product || !$validatedCart) {
            return redirect()->route('home.index')->with('error', 'Product not found!');
        }
        $cart = [
            'user_id' => $userId,
            'product_id' => $product->id,
            'price' => $product->harga,
            'size' => $size,
            'color' => $color,
            'price_total' => $total,
            'quantity' => $jumlah,
        ];

        $insert = Cart::create($cart);

        return redirect()->route('home.index')->with('success', 'Product added to cart successfully!');
    }
    
    public function user_add_order(Request $request, $product_id) {
        $size = $request->input('size');
        $color = $request->input('color');
        $total = $request->input('total_harga');
        $quantity = $request->input('qty');
        $pembayaran = $request->input('pembayaran');
        $userId = Auth::user()->id;
        $product = Product::find($product_id);
    
        $validatedOrder = $request->validate([
            "size" => 'required',
            "color" => 'required',
            "total_harga" => 'required',
            "qty" => 'required',
        ]);

        if (!$product || !$validatedOrder) {
            return redirect()->route('home.index')->with('error', 'Product not found!');
        }

        function parseTotalHarga($string) {
            return (int) str_replace(',', '', $string);
        }        

        $shipping = parseTotalHarga($request->input('shipping'));
        $admin = parseTotalHarga($request->input('admin'));
        $subtotal = parseTotalHarga($total);
        $total = $subtotal + $admin + $shipping;

        $order = [
            'user_id' => $userId,
            'subtotal' => $subtotal, 
            'shipping_cost' => $shipping,
            'admin_fee' => $admin,
            'total' =>$total,
            'payment_method' => $pembayaran,
        ];

        $order = Order::create($order);

        $orderItems = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'size' => $size,
            'color' => $color,
            'quantity' => $quantity,
            'price' => $product->harga,
            'total_price' => $product->harga * $quantity,
        ]);

        if (!$orderItems) {
            return back()->with('error', 'Order item tidak dapat dilakukan.');
        }

        if($pembayaran == 'transfer'){
            // Set your Merchant Server Key
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
            \Midtrans\Config::$isProduction = false;
            // Set sanitization on (default)
            \Midtrans\Config::$isSanitized = true;
            // Set 3DS transaction for credit card to true
            \Midtrans\Config::$is3ds = true;
    
            $params = array(
                'transaction_details' => array(
                    // 'order_id' => rand(),
                    // 'gross_amount' => 10000,
                    'order_id' => rand(),
                    'gross_amount' => $order->total,
                ),
                'customer-details' => array(
                    'name' => $order->user->name,
                    'email' => $order->user->email,
                )
            );
    
            $snapToken = \Midtrans\Snap::getSnapToken($params);
    
            $order->snap_token = $snapToken;
            $order->save();
        }

        return redirect(route('user.order', $order->id))->with('success', 'Checkout berhasil dibuat order');
    }

    public function user_delete_cart(Request $request, $product_id) {
        $cart = Cart::find($product_id);
        $cart->delete();

        return redirect()->route('user.cart')->with('success', 'Product deleted from cart successfully!');
    }
}
