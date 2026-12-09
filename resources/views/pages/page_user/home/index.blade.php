@extends('layouts.main')
@section('content')
<div class="row">
  <div class="col-md-3">
    <div class="shadow card">
      <div class="card-body">
        <h6 class="mb-1 text-muted">Total Order</h6>
        <h3 class="mb-0 fw-bold">{{ $totalOrders }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="shadow card">
      <div class="card-body">
        <h6 class="mb-1 text-muted">Menunggu Pembayaran</h6>
        <h3 class="mb-0 fw-bold">{{ $pendingOrders }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="shadow card">
      <div class="card-body">
        <h6 class="mb-1 text-muted">Order Selesai</h6>
        <h3 class="mb-0 fw-bold">{{ $completedOrders }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="shadow card">
      <div class="card-body">
        <h6 class="mb-1 text-muted">Total Belanja</h6>
        <h3 class="mb-0 fw-bold">Rp. {{ number_format($totalBelanja, 0, ',', '.') }}</h3>
      </div>
    </div>
  </div>
</div>

<div class="mt-4 row">
  <div class="col-lg-8">
    <div class="shadow card">
      <div class="card-body">
        <div class="mb-3 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 card-title fw-semibold">Pesanan Terbaru</h5>
          <a href="{{ route('user.order.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
          <table class="table mb-0 align-middle text-nowrap">
            <thead class="text-dark fs-4">
              <tr>
                <th class="border-bottom-0">#</th>
                <th class="border-bottom-0">Total</th>
                <th class="border-bottom-0">Metode</th>
                <th class="border-bottom-0">Status</th>
                <th class="border-bottom-0">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($recentOrders as $order)
                <tr>
                  <td class="border-bottom-0">{{ $order->id }}</td>
                  <td class="border-bottom-0">Rp. {{ number_format($order->total, 0, ',', '.') }}</td>
                  <td class="border-bottom-0">{{ $order->payment_method ?? '-' }}</td>
                  <td class="border-bottom-0">
                    @switch($order->status)
                      @case('pending')
                        <span class="badge bg-warning">{{ $order->status }}</span>
                        @break
                      @case('paid')
                        <span class="badge bg-success">{{ $order->status }}</span>
                        @break
                      @case('shipped')
                        <span class="badge bg-info">{{ $order->status }}</span>
                        @break
                      @case('done')
                        <span class="badge bg-primary">{{ $order->status }}</span>
                        @break
                      @default
                        <span class="badge bg-secondary">{{ $order->status }}</span>
                    @endswitch
                  </td>
                  <td class="border-bottom-0">
                    <a href="{{ route('user.order', $order->id) }}" class="btn btn-sm btn-info"><i class="ti ti-eye"></i></a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center border-bottom-0">
                    <h6 class="mb-0 fw-semibold">Belum ada pesanan</h6>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="shadow card">
      <div class="card-body">
        <div class="mb-3 d-flex justify-content-between align-items-center">
          <h5 class="mb-0 card-title fw-semibold">Produk Terbaru</h5>
          <a href="{{ route('user.product') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
        </div>
        @forelse ($products as $product)
          <div class="pb-3 mb-3 border-bottom d-flex align-items-center">
            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->name }}" width="60" height="60" class="rounded me-3" style="object-fit: cover;">
            <div>
              <h6 class="mb-0 fw-semibold">{{ $product->name }}</h6>
              <p class="mb-0 text-muted fs-3">Rp. {{ number_format($product->harga, 0, ',', '.') }}</p>
            </div>
          </div>
        @empty
          <p class="mb-0 text-muted">Belum ada produk tersedia.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
