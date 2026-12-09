@extends('layouts.main')
@section('content')
<h5 class="mb-5 card-title fw-semibold">Keranjang</h5>
<div class="gap-5 row align-items-start">
  <div class="col-md-7">
    <div class="row">
      @forelse ($carts as $cart)
      <div class="col-md-12">
        <div class="border border-black shadow-lg card cart-item" data-cart-id="{{ $cart->id }}" data-price="{{ $cart->price }}" data-stock="{{ $cart->product->stock ?? 0 }}">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md-4" style="width: 130px">
                <img src="{{ asset('storage/'.$cart->product->gambar) }}" class="" style="aspect-ratio:1/1;object-fit: cover;width: 100px;height: auto;">
              </div>
              <div class="col-md-4">
                <h5 class="card-text">{{ $cart->product->name }}</h5>
                <span class="card-text d-block">Size - {{ $cart->size }}</span>
                <span class="card-text d-block">Color - {{ $cart->color }}</span>
                <p class="card-text">Rp. {{ number_format($cart->price, 0, ',', '.') }}</p>
                <div class="gap-3 d-flex justify-content-start align-items-center">
                  <span id="minus_{{ $cart->id }}" class="p-2 border badge border-dark text-dark" role="button" style="cursor: pointer;">
                    <i class="ti ti-minus"></i>
                  </span>
                  <span class="card-text" id="qty_{{ $cart->id }}">{{ $cart->quantity }}</span>
                  <span id="plus_{{ $cart->id }}" class="p-2 border badge border-dark text-dark" role="button" style="cursor: pointer;">
                    <i class="ti ti-plus"></i>
                  </span>
                </div>
              </div>
              <div class="col-md-4 d-flex justify-content-end">
                <form action="{{ route('delete.cart', $cart->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-2 border badge border-danger text-danger" style="background-color: transparent;">
                    <i class="ti ti-trash"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>   
      @empty
      <div class="col-md-6">
        <div class="border border-black shadow-lg card">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-md">
                <p class="card-text">Belum ada product dalam keranjang</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforelse
    </div>
  </div>
  <div class="col-md-4">
    <div class="border border-black shadow-lg card">
      <div class="card-body">
        <form action="{{ route('user.cartCheckout') }}" method="post" id="formCart">
          @csrf
          <div id="checkout-fields"></div>

          <input type="hidden" name="subtotal_hidden" id="subtotal_hidden">
          <input type="hidden" name="shipping_hidden" id="shipping_hidden">
          <input type="hidden" name="admin_hidden" id="admin_hidden">
          <input type="hidden" name="total_hidden" id="total_hidden">
          <h3 class="mb-4 text-center card-text fw-bold">Order Summary</h3>
          <div class="mt-5 mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Subtotal</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="subtotal" class="border-none text-start w-50" style="border: none; outline:none" value="" id="subtotal" ></h5>
          </div>
          <div class="mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Shipping</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="shipping" class="border-none text-start w-50" style="border: none; outline:none" value="5.000" id="shipping"></h5>
          </div>
          <div class="mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Admin</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="admin" class="border-none text-start w-50" style="border: none; outline:none" value="5.000" id="admin"></h5>
          </div>
          <hr>
          <div class="mb-3 d-flex justify-content-between">
            <h6 class="card-text text-dark">Total</h6>
            <h5 class="card-text fs-3 fw-bold text-end">Rp. <input name="total" class="border-none text-start w-50" style="border: none; outline:none" id="total" value="0"></h5>
          </div>
          <button type="button" data-bs-toggle="modal" data-bs-target="#modalCart" class="w-100 btn btn-secondary" id="checkout">Checkout</button>

          <div class="modal fade" id="modalCart" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Metode Pembayaran</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label for="pembayaran" class="col-form-label">Pembayaran :</label>
                    <select name="pembayaran" id="pembayaran" class="form-select" required>
                        <option value="" disabled selected>Silahkan pilih Metode Pembayaran</option>
                        @foreach ($pembayarans as $item)
                          <option value="{{ $item->rekening_bank }}">{{ ucwords($item->jenis_rekening) }} - {{ $item->rekening_bank }}</option>
                        @endforeach
                    </select>
                    <div class="form-text w-75 ms-2">untuk pembayaran transfer Pilihan jenis transfer akan muncul setelah menekan tombol checkout</div>
                    <button type="submit" class="mt-3 w-100 btn btn-secondary">Checkout</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    function parseRupiah(text) {
      return parseInt(text.replace(/\./g, '').replace(',', '')) || 0;
    }

    function formatRupiah(number) {
      return number.toLocaleString('id-ID');
    }

    function updateHargaGlobal() {
      let allItems = document.querySelectorAll('.cart-item');
      let subtotal = 0;

      allItems.forEach(item => {
        const id = item.getAttribute('data-cart-id');
        const price = parseInt(item.getAttribute('data-price'));
        const qty = parseInt(document.getElementById('qty_' + id).textContent) || 1;
        subtotal += price * qty;
      });

      let biayaAdmin = parseRupiah(document.getElementById("admin").value);
      let biayaShipping = parseRupiah(document.getElementById("shipping").value);
      let total = subtotal + biayaAdmin + biayaShipping;

      document.getElementById("subtotal").value = formatRupiah(subtotal);
      document.getElementById("total").value = formatRupiah(total);
    }

    // Pasang event listener untuk semua item
    document.querySelectorAll('.cart-item').forEach(item => {
      const id = item.getAttribute('data-cart-id');
      const max = parseInt(item.getAttribute('data-stock'));
      const qtyElem = document.getElementById('qty_' + id);
      const btnPlus = document.getElementById('plus_' + id);
      const btnMinus = document.getElementById('minus_' + id);

      let qty = parseInt(qtyElem.textContent) || 1;

      btnPlus.addEventListener('click', () => {
        if (qty < max) {
          qty++;
          qtyElem.textContent = qty;
          updateHargaGlobal();
        }
      });

      btnMinus.addEventListener('click', () => {
        if (qty > 1) {
          qty--;
          qtyElem.textContent = qty;
          updateHargaGlobal();
        }
      });
    });

    // Hitung harga awal saat halaman dimuat
    updateHargaGlobal();

    const subTotal = document.getElementById('subtotal');
    const btnCheckout = document.getElementById('checkout');
    console.log(subTotal.value);
    
    if(parseRupiah(subTotal.value) <= 0){
      btnCheckout.disabled = true;
    } else {
      btnCheckout.disabled = false;
    }

    const form = document.getElementById('formCart');
    form.addEventListener('submit', function(e) {
      let valid = true;
      const checkoutField = document.getElementById('checkout-fields');
      checkoutField.innerHTML = ''; // Perbaikan di sini (innerHTML, bukan innerHtml)

      document.querySelectorAll('.cart-item').forEach(item => {
        const cartId = item.getAttribute('data-cart-id');
        const price = parseInt(item.getAttribute('data-price'));
        const stock = parseInt(item.getAttribute('data-stock'));
        const qty = parseInt(document.getElementById('qty_' + cartId).textContent) || 1;

        const inputCart = `<input type="hidden" name="cart_ids[]" value="${cartId}">`;
        const inputQty = `<input type="hidden" name="quantities[]" value="${qty}">`;

        checkoutField.innerHTML += inputCart + inputQty;

        if (qty > stock) {
          alert(`Stok untuk item ID ${cartId} tidak mencukupi (Max: ${stock})`);
          valid = false;
        }
      });

      if (!valid) {
        e.preventDefault();
        return;
      }

      // Set nilai-nilai tersembunyi
      document.getElementById('subtotal_hidden').value = parseRupiah(document.getElementById('subtotal').value);
      document.getElementById('shipping_hidden').value = parseRupiah(document.getElementById('shipping').value);
      document.getElementById('admin_hidden').value = parseRupiah(document.getElementById('admin').value);
      document.getElementById('total_hidden').value = parseRupiah(document.getElementById('total').value);
    });
  });
</script>
@endsection