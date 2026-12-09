@extends('layouts.main')

@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Riwayat Order</h5>
    </div>
  </div>
  <div class="card w-100">
    <div class="p-4 card-body">
      <div class="mb-4 d-flex justify-content-between">
        <h5 class="card-title fw-semibold">Top Order</h5>
      </div>
      <div class="table-responsive">
        <table class="table mb-0 align-middle text-nowrap">
          <thead class="text-dark fs-4">
            <tr>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">#</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">SubTotal Order</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Total Pembayaran</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Metode Pembayaran</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Status</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Aksi</h6></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                  <h6 class="mb-1 fw-semibold">Rp. {{ number_format($order->subtotal, 0, ',', '.') }}</h6>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">Rp. {{ number_format($order->total, 0, ',', '.') }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $order->payment_method ?? '-' }}</p>
                </td>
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
                  <div class="gap-2 d-flex">
                    <a href="{{ route('user.order', $order->id) }}" class="btn btn-info btn-md"><i class="ti ti-eye"></i></a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td class="text-center border-bottom-0" colspan="6">
                  <h6 class="mb-0 fw-semibold">Data Belum Tersedia</h6>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
