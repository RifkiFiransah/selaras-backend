@extends('layouts.main')
@section('content')
<h5 class="mb-3 card-title fw-semibold">Order Process</h5>
<div class="row">
  <div class="col-md-8">
    <div class="border border-black shadow-lg card">
      <div class="card-body">
        <form action="{{ route('user.cartCheckout') }}" method="post" id="formCart">
          @csrf
          <div id="checkout-fields"></div>

          <input type="hidden" name="subtotal_hidden" id="subtotal_hidden">
          <input type="hidden" name="shipping_hidden" id="shipping_hidden">
          <input type="hidden" name="admin_hidden" id="admin_hidden">
          <input type="hidden" name="total_hidden" id="total_hidden">
          <h3 class="mb-4 text-center card-text fw-bold">Riwayat Order</h3>
          <div class="mt-5 mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Subtotal</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="subtotal" class="border-none text-start w-50" style="border: none; outline:none" value="{{ number_format($order->subtotal, '0', ',', '.') }}" id="subtotal" ></h5>
          </div>
          <div class="mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Shipping</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="shipping" class="border-none text-start w-50" style="border: none; outline:none" value="{{ number_format($order->shipping_cost, '0', ',', '.') }}" id="shipping"></h5>
          </div>
          <div class="mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Admin</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="admin" class="border-none text-start w-50" style="border: none; outline:none" value="{{ number_format($order->admin_fee, '0', ',', '.') }}" id="admin"></h5>
          </div>
          <hr>
          <div class="mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Total</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="total" class="border-none text-start w-50" style="border: none; outline:none" id="total" value="{{ number_format($order->total, '0', ',', '.') }}"></h5>
          </div>
          <button type="submit" class="w-100 btn btn-secondary">Print</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="row">
      @foreach ($order->orderItems as $item)
        <div class="col-md-12">
          <div class="shadow card">
            <img src="{{ asset('storage/'.$item->product->gambar) }}" class="card-img-top" style="aspect-ratio:1/1;object-fit: cover;width: 100%;height: auto;">
            <div class="card-body">
              <div class="row">
                <div class="mb-3 col-md-12">
                  <h5 class="text-center card-title">{{ $item->product->name }}</h5>
                </div>
                <div class="mb-3 col-md-12">
                  <p class="card-text">Size : {{ $item->size }}</p>
                  <p class="card-text">Color : {{ $item->color }}</p>
                  <p class="card-text">Quantity : {{ $item->quantity }}</p>
                </div>
                <hr>
                <div class="mb-3 col-md-12">
                  <p class="card-text fw-bold">Harga : Rp. {{ number_format($item->price, '0', ',', '.') }}</p>
                  <p class="card-text fw-bold">Total : Rp. {{ number_format($item->total_price, '0', ',', '.') }}</p>
                </div>
              </div>
              {{-- <form action="{{ route('user.order') }}" method="post" class="d-inline">
                @csrf --}}
                {{-- <button type="submit" class="btn btn-primary me-3">Checkout</button> --}}
              {{-- </form> --}}
              {{-- <button type="button" data-bs-toggle="modal" data-bs-target="#modalCart" class="btn btn-outline-primary"><i class="ti ti-shopping-cart"></i></button> --}}
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
