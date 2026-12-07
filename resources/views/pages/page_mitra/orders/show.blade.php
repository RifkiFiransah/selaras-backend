@extends('layouts.main')
@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Detail Order #{{ $order->id }}</h5>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="mb-4 row">
        <div class="col-md-4">
          <p class="mb-1 text-muted">Nama User</p>
          <h6 class="fw-semibold">{{ $order->user?->name ?? '-' }}</h6>
        </div>
        <div class="col-md-4">
          <p class="mb-1 text-muted">Status</p>
          <h6 class="fw-semibold">{{ ucfirst($order->status) }}</h6>
        </div>
        <div class="col-md-4">
          <p class="mb-1 text-muted">Metode Pembayaran</p>
          <h6 class="fw-semibold">{{ $order->payment_method ?? '-' }}</h6>
        </div>
        <div class="mt-3 col-12">
          <p class="mb-1 text-muted">Alamat</p>
          <h6 class="fw-semibold">{{ $order->address ?? '-' }}</h6>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="text-dark fs-4">
            <tr>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">#</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Product</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Size</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Color</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Qty</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Harga</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Total</h6></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($order->orderItems as $item)
              <tr>
                <td class="border-bottom-0">{{ $loop->iteration }}</td>
                <td class="border-bottom-0">{{ $item->product?->name ?? '-' }}</td>
                <td class="border-bottom-0">{{ $item->size }}</td>
                <td class="border-bottom-0">{{ $item->color }}</td>
                <td class="border-bottom-0">{{ $item->quantity }}</td>
                <td class="border-bottom-0">Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="border-bottom-0">Rp. {{ number_format($item->total_price, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr>
                <td class="text-center border-bottom-0" colspan="7">Data Belum Tersedia</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-4 d-flex justify-content-end gap-3">
        <h6>Subtotal: Rp. {{ number_format($order->subtotal, 0, ',', '.') }}</h6>
        <h6>Shipping: Rp. {{ number_format($order->shipping_cost, 0, ',', '.') }}</h6>
        <h6>Admin: Rp. {{ number_format($order->admin_fee, 0, ',', '.') }}</h6>
        <h6 class="fw-bold">Total: Rp. {{ number_format($order->total, 0, ',', '.') }}</h6>
      </div>

      <div class="mt-4">
        <a href="{{ route('orders_mitra.index') }}" class="btn btn-danger me-2">Back</a>
        <a href="{{ route('orders_mitra.edit', $order->id) }}" class="btn btn-warning">Edit</a>
      </div>
    </div>
  </div>
</div>
@endsection
