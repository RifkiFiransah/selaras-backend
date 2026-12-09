@extends('layouts.main')

@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Riwayat Transaksi</h5>
    </div>
  </div>
  <div class="card w-100">
    <div class="p-4 card-body">
      <div class="mb-4 d-flex justify-content-between">
        <h5 class="card-title fw-semibold">Transaksi Pembayaran</h5>
      </div>
      <div class="table-responsive">
        <table class="table mb-0 align-middle text-nowrap">
          <thead class="text-dark fs-4">
            <tr>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">#</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Tanggal</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Order</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Total</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Metode</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Status</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Aksi</h6></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($transaksis as $transaksi)
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-semibold fs-3">{{ $transaksi->created_at?->format('d M Y H:i') }}</p>
                </td>
                <td class="border-bottom-0">
                  <h6 class="mb-1 fw-semibold">#{{ $transaksi->id }}</h6>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">Rp. {{ number_format($transaksi->total, 0, ',', '.') }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $transaksi->payment_method ?? '-' }}</p>
                </td>
                <td class="border-bottom-0">
                  @switch($transaksi->status)
                    @case('paid')
                      <span class="badge bg-success">{{ $transaksi->status }}</span>
                      @break
                    @case('shipped')
                      <span class="badge bg-info">{{ $transaksi->status }}</span>
                      @break
                    @case('done')
                      <span class="badge bg-primary">{{ $transaksi->status }}</span>
                      @break
                    @default
                      <span class="badge bg-secondary">{{ $transaksi->status }}</span>
                  @endswitch
                </td>
                <td class="border-bottom-0">
                  <div class="gap-2 d-flex">
                    <a href="{{ route('user.order', $transaksi->id) }}" class="btn btn-info btn-md"><i class="ti ti-eye"></i></a>
                  </div>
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
