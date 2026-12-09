@extends('layouts.main')
@section('content')
<h5 class="mb-3 card-title fw-semibold">Order Process</h5>
<div class="row">
  <div class="col-md-8">
    <div class="border border-black shadow-lg card">
      <div class="card-body">
        <h3 class="mb-4 text-center card-text fw-bold">Riwayat Order</h3>
        <div class="mb-3 d-flex justify-content-between">
          <h6 class="card-text text-dark">Order</h6>
          <h5 class="card-text fs-3 fw-bold text-end">#{{ $order->id }}</h5>
        </div>
        <div class="mb-3 d-flex justify-content-between">
          <h6 class="card-text text-dark">Status</h6>
          <h5 class="card-text fs-3 fw-bold text-end">{{ $order->status }}</h5>
        </div>
        <div class="mb-3 d-flex justify-content-between">
          <h6 class="card-text text-dark">Metode Pembayaran</h6>
          <h5 class="card-text fs-3 fw-bold text-end">{{ $order->payment_method ?? '-' }}</h5>
        </div>
        @if ($order->address)
          <div class="mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Alamat</h6>
            <h5 class="card-text fs-3 fw-bold text-end">{{ $order->address }}</h5>
          </div>
        @endif
        <hr>
        <div class="mt-5 mb-3 d-flex justify-content-between">
          <h6 class="card-text text-dark">Subtotal</h6>
          <h5 class="card-text fs-3 fw-bold text-end">Rp. {{ number_format($order->subtotal, 0, ',', '.') }}</h5>
        </div>
        <div class="mb-3 d-flex justify-content-between">
          <h6 class="card-text text-dark">Shipping</h6>
          <h5 class="card-text fs-3 fw-bold text-end">Rp. {{ number_format($order->shipping_cost, 0, ',', '.') }}</h5>
        </div>
        <div class="mb-3 d-flex justify-content-between">
          <h6 class="card-text text-dark">Admin</h6>
          <h5 class="card-text fs-3 fw-bold text-end">Rp. {{ number_format($order->admin_fee, 0, ',', '.') }}</h5>
        </div>
        <hr>
        <div class="mb-3 d-flex justify-content-between">
          <h6 class="card-text text-dark">Total</h6>
          <h5 class="card-text fs-3 fw-bold text-end">Rp. {{ number_format($order->total, 0, ',', '.') }}</h5>
        </div>
        <div class="gap-2 d-flex">
          <button type="button" onclick="window.print()" class="btn btn-secondary">Print</button>
          <a href="{{ route('user.order.index') }}" class="btn btn-outline-secondary">Kembali ke Order</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="row">
      @forelse ($order->orderItems as $item)
        <div class="col-md-12">
          <div class="shadow card">
            <img src="{{ asset('storage/'.$item->product->gambar) }}" class="card-img-top" style="aspect-ratio:1/1;object-fit: cover;width: 100%;height: auto;">
            <div class="card-body">
              <div class="row">
                <div class="mb-3 col-md-12">
                  <h5 class="text-center card-title">{{ $item->product->name ?? '-' }}</h5>
                </div>
                <div class="mb-3 col-md-12">
                  <p class="card-text">Size : {{ $item->size }}</p>
                  <p class="card-text">Color : {{ $item->color }}</p>
                  <p class="card-text">Quantity : {{ $item->quantity }}</p>
                </div>
                <hr>
                <div class="mb-3 col-md-12">
                  <p class="card-text fw-bold">Harga : Rp. {{ number_format($item->price, 0, ',', '.') }}</p>
                  <p class="card-text fw-bold">Total : Rp. {{ number_format($item->total_price, 0, ',', '.') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-md-12">
          <div class="shadow card">
            <div class="card-body">
              <p class="mb-0 card-text">Tidak ada item.</p>
            </div>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</div>
@endsection
