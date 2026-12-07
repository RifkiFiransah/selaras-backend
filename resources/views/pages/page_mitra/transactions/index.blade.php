@extends('layouts.main')

@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Transaksi</h5>
    </div>
  </div>
  <div class="card w-100">
    <div class="p-4 card-body">
      <div class="mb-4 d-flex justify-content-between">
        <h5 class="card-title fw-semibold">Top Transaksi</h5>
      </div>
      <div class="table-responsive">
        <table class="table mb-0 align-middle text-nowrap">
          <thead class="text-dark fs-4">
            <tr>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">#</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Nama</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Product</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Metode</h6>
              </th>
              <th class="mx-auto border-bottom-0">
                <h6 class="mb-0 fw-semibold">Status</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse ($transactions as $transaksi)
              @php($product = $transaksi->order?->orderItems?->first()?->product)
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                    <h6 class="mb-1 fw-semibold">{{ $transaksi->order?->user?->name ?? '-' }}</h6>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $product?->name ?? '-' }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-semibold fs-3">{{ $transaksi->pembayaran?->metode ?? '-' }}</p>
                </td>
                <td class="border-bottom-0">
                  @if ($transaksi->pembayaran?->status == 'success')
                    <p class="mb-0 fs-3 rounded-3 badge bg-success">{{ $transaksi->pembayaran->status }}</p>
                  @elseif ($transaksi->pembayaran?->status == 'pending')
                    <p class="mb-0 fs-3 rounded-3 badge bg-warning">{{ $transaksi->pembayaran->status }}</p>
                  @else
                    <p class="mb-0 fs-3 rounded-3 badge bg-danger">{{ $transaksi->pembayaran?->status ?? 'unknown' }}</p>
                  @endif
                </td>
              </tr> 
            @empty
              <tr>
                <td class="text-center border-bottom-0" colspan="7">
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