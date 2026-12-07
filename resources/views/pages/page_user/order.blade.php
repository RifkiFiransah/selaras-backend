@extends('layouts.main')
@section('content')
<h5 class="mb-3 card-title fw-semibold">Order</h5>
<form action="{{ route('user.checkout', $order->id) }}" method="post">
@csrf
<div class="gap-5 row align-items-start">
    <div class="col-md-7">
        <div class="row">
            <div class="col-md-12">
                <div class="border border-black shadow-lg card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="mb-3">
                                <input type="hidden" name="status" value="" id="status">
                                <label for="name" class="col-form-label">Nama :</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ $order->user->name }}">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="col-form-label">Email :</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ $order->user->email }}">
                            </div>
                            <div class="mb-3">
                                <label for="pengiriman" class="col-form-label">Pengiriman :</label>
                                <select name="pengiriman" id="pengiriman" class="form-select">
                                    <option value="" disabled selected>Silahkan pilih pengiriman</option>
                                    <option value="jnt">JNT</option>
                                    <option value="sicepat">Sicepat</option>
                                    <option value="ninja">Ninja Express</option>
                                    <option value="jne">JNE</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="col-form-label">Detail Alamat :</label>
                                <textarea name="address" id="address" rows="5" class="form-control"></textarea>
                            </div>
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
                    <h5 class="card-text fs-3 fw-bold text-end">Rp. <input class="border-none text-start w-50"
                            style="border: none; outline:none" value="{{ number_format($order->subtotal, '0', ',', '.') }}" id="subtotal"></h5>
                </div>
                <div class="mb-3 d-flex justify-content-between">
                    <h6 class="card-text text-dark">Shipping</h6>
                    <h5 class="card-text fs-3 fw-bold text-end">Rp. <input class="border-none text-start w-50"
                            style="border: none; outline:none" value="{{ number_format($order->shipping_cost, '0', ',', '.') }}" id="shipping"></h5>
                </div>
                <div class="mb-3 d-flex justify-content-between">
                    <h6 class="card-text text-dark">Admin</h6>
                    <h5 class="card-text fs-3 fw-bold text-end">Rp. <input class="border-none text-start w-50"
                            style="border: none; outline:none" value="{{ number_format($order->admin_fee, '0', ',', '.') }}" id="admin"></h5>
                </div>
                <hr>
                <div class="mb-3 d-flex justify-content-between">
                    <h6 class="card-text text-dark">Total</h6>
                    <h5 class="card-text fs-3 fw-bold text-end">Rp. <input class="border-none text-start w-50"
                            style="border: none; outline:none" id="total" value="{{ number_format($order->total, '0', ',', '.') }}"></h5>
                </div>
                @if ($order->snap_token)
                  <button type="button" id="pay-button" class="w-100 btn btn-secondary">Bayar Sekarang</button>
                  <button type="submit" class="mt-2 w-100 btn btn-outline-secondary">Simpan Alamat</button>
                @else
                  <button type="submit" class="w-100 btn btn-secondary">Checkout</button>
                @endif
            </div>
        </div>
    </div>
  </div>
  <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script type="text/javascript">
      const payButton = document.getElementById('pay-button');
      if (payButton) {
        payButton.onclick = function(){
          snap.pay('{{ $order->snap_token }}', {
            onSuccess: function(result){
              document.getElementById('status').value = 'paid';
              const form = payButton.closest('form');
              form.submit();
            },
            onPending: function(result){
              console.log('Payment pending', result);
            },
            onError: function(result){
              console.log('Payment error', result);
            }
          });
        };
      }
    </script>
</form>
@endsection
