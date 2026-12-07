@extends('layouts.main')

@section('content')
<style>
  .is-invalid {
    border-color: #dc3545;
  }
</style>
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
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">#</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">SubTotal Order</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Total Pembayaran</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Metode Pembayaran</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">status</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Aksi</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                    <h6 class="mb-1 fw-semibold">{{ $order->subtotal }}</h6>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $order->total }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $order->payment_method }}</p>
                </td>
                <td class="border-bottom-0">
                  @if ($order->status == 'paid')
                    <p class="mb-0 fw-semibold fs-3 badge bg-warning">{{ $order->status }}</p>
                  @elseif ($order->status == 'pending')
                    <p class="mb-0 fw-semibold fs-3 badge bg-danger">{{ $order->status }}</p>
                  @elseif ($order->status == 'done')
                    <p class="mb-0 fw-semibold fs-3 badge bg-success">{{ $order->status }}</p>
                  @endif
                </td>
                <td class="border-bottom-0">
                  <div class="gap-2 d-flex">
                    <a href="{{ route('user.order', $order->id) }}" class="btn btn-info btn-md"><i class="ti ti-eye"></i></a>
                  </div>
                </td>
              </tr> 
              {{-- Modal Checkout --}}
              {{-- <div class="modal fade" id="order_{{ $order->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="p-5 modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="staticBackdropLabel">Form Pembayaran</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('mitra_penarikan.store') }}" method="post" id="checkoutForm_{{ $order->id }}">
                      @csrf
                      <div class="modal-body">
                        <h6 class="mb-3 card-title fs-3">Total Pembayaran: Rp. {{ number_format($order->total, "0", ',', '.') }}</h6>
                        <input type="hidden" name="order_id" value="{{ $order->id }}" />
                        <div class="row g-3">
                          <div class="col">
                            <label for="order" class="col-form-label">Rekening Bank :</label>
                            <input type="text" name="order" id="order_{{ $rekenings->id }}" value="{{ $rekenings->bank }}" class="form-control" readonly />
                          </div>
                          <div class="col">
                            <label for="jumlah_ambil" class="col-form-label">No Rekening :</label>
                            <input type="text" name="jumlah_ambil" id="jumlah_ambil{{ $order->no_rek }}" placeholder="1500000" class="form-control" />
                          </div>
                        </div>
                        <div class="mb-3">
                          <button type="submit" class="mt-3 w-100 btn btn-secondary" id="order_{{ $order->id }}" disabled>Submit</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div> --}}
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