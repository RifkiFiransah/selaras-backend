@extends('layouts.main')

@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Order</h5>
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
                <h6 class="mb-0 fw-semibold">Harga</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Total</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Action</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              @php($firstItem = $order->orderItems->first())
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                    <h6 class="mb-1 fw-semibold">{{ $order->user?->name }}</h6>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $firstItem?->product?->name ?? '-' }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-semibold fs-3">Rp. {{ number_format($firstItem?->price ?? 0, 0, ',', '.') }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-semibold fs-4">Rp. {{ number_format($order->total, 0, ',', '.') }}</p>
                </td>
                <td class="border-bottom-0">
                  <form action="{{ route('orders_mitra.destroy', $order->id) }}" method="POST" class="gap-2 form d-flex justify-content-start">
                    @csrf
                    @method('DELETE')
                    <a href="{{ route('orders_mitra.show', $order->id) }}" class="btn btn-success"><i class="ti ti-eye"></i></a>
                    <a href="{{ route('orders_mitra.edit', $order->id) }}" class="btn btn-warning"><i class="ti ti-edit"></i></a>
                    <button type="submit" class="btn btn-danger"><i class="ti ti-trash"></i></button>
                  </form>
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