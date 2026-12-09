@extends('layouts.main')
@section('content')
<h5 class="mb-3 card-title fw-semibold">Order #{{ $order->id }}</h5>
<form action="{{ route('user.checkout', $order->id) }}" method="post">
  @csrf
  <input type="hidden" name="status" value="" id="status">
  <div class="gap-5 row align-items-start">
    <div class="col-md-7">
      <div class="row">
        <div class="col-md-12">
          <div class="border border-black shadow-lg card">
            <div class="card-body">
              <h6 class="mb-3 card-text fw-semibold">Detail Pengiriman</h6>
              <div class="mb-3">
                <label for="name" class="col-form-label">Nama :</label>
                <input type="text" id="name" class="form-control" value="{{ $order->user->name ?? '-' }}" readonly>
              </div>
              <div class="mb-3">
                <label for="email" class="col-form-label">Email :</label>
                <input type="email" id="email" class="form-control" value="{{ $order->user->email ?? '-' }}" readonly>
              </div>
              <div class="mb-3">
                <label for="address" class="col-form-label">Detail Alamat :</label>
                <textarea name="address" id="address" rows="5" class="form-control" placeholder="Tulis alamat pengiriman">{{ old('address', $order->address) }}</textarea>
              </div>
            </div>
          </div>

          <div class="border border-black shadow-lg card mt-4">
            <div class="card-body">
              <h6 class="mb-3 card-text fw-semibold">Metode Pembayaran</h6>
              <p class="mb-1">Metode dipilih : <strong>{{ $order->payment_method ?? '-' }}</strong></p>
              @if ($rekening)
                <p class="mb-1">Bank / E-Wallet : {{ $rekening->rekening_bank }}</p>
                <p class="mb-1">No. Rekening : {{ $rekening->nomor_rekening }}</p>
                <p class="mb-0">Atas Nama : {{ $rekening->atas_nama }}</p>
              @endif
              <hr>
              <h6 class="mb-2 card-text fw-semibold">Item Pesanan</h6>
              <div class="table-responsive">
                <table class="table mb-0 align-middle">
                  <thead>
                    <tr>
                      <th>Produk</th>
                      <th>Size</th>
                      <th>Warna</th>
                      <th>Qty</th>
                      <th>Harga</th>
                      <th>Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($order->orderItems as $item)
                      <tr>
                        <td>{{ $item->product->name ?? '-' }}</td>
                        <td>{{ $item->size }}</td>
                        <td>{{ $item->color }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>Rp. {{ number_format($item->total_price, 0, ',', '.') }}</td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="6" class="text-center">Tidak ada item.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="border border-black shadow-lg card">
        <div class="card-body">
          <h3 class="mb-4 text-center card-text fw-bold">Order Summary</h3>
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
          <span class="badge bg-{{ $order->status == 'paid' ? 'success' : ($order->status == 'done' ? 'primary' : 'warning') }}">{{ $order->status }}</span>
          @if ($order->snap_token)
            <button type="button" id="pay-button" class="mt-3 w-100 btn btn-secondary">Bayar Sekarang</button>
            <button type="submit" class="mt-2 w-100 btn btn-outline-secondary">Simpan Alamat</button>
          @else
            <button type="submit" class="mt-3 w-100 btn btn-secondary">Simpan &amp; Konfirmasi</button>
          @endif
        </div>
      </div>
    </div>
  </div>
  <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
  <script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    if (payButton) {
      payButton.onclick = function () {
        snap.pay('{{ $order->snap_token }}', {
          onSuccess: function (result) {
            document.getElementById('status').value = 'paid';
            payButton.closest('form').submit();
          },
          onPending: function (result) {
            alert('Pembayaran menunggu diselesaikan.');
          },
          onError: function (result) {
            alert('Pembayaran gagal. Silakan coba lagi.');
          }
        });
      };
    }
  </script>
</form>
@endsection
