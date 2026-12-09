@extends('layouts.main')
@section('content')
    <div class="row">
      <h5 class="mb-4 card-title fw-semibold">Product</h5>
      @forelse ($products as $product)
        <div class="col-md-3">
          <div class="shadow card">
            <img src="{{ asset('storage/'.$product->gambar) }}" class="card-img-top" style="aspect-ratio:1/1;object-fit: cover;width: 100%;height: auto;">
            <div class="card-body">
              <div class="mb-3 row">
                <div class="col-md-6">
                  <h5 class="card-title">{{ $product->name }}</h5>
                </div>
                <div class="col-md-6 text-end">
                  {{-- <p class="card-text">Category : {{ $product->catalog->name }}</p> --}}
                  <p class="btn btn-outline-dark fs-1">{{ $product->available }}</p>
                </div>
                <div class="col-md-6">
                  <p class="card-text fw-bold">Rp. {{ number_format($product->harga, '0', ',', '.') }}</p>
                </div>
              </div>
              <button type="button" data-bs-toggle="modal" data-bs-target="#modalCartCheckout{{ $product->id }}" class="btn btn-primary me-3">Checkout</button>
              <button type="button" data-bs-toggle="modal" data-bs-target="#modalCart{{ $product->id }}" class="btn btn-outline-primary"><i class="ti ti-shopping-cart"></i></button>
            </div>
          </div>
        </div>
        {{-- Modal Checkout --}}
        <div class="modal fade" id="modalCartCheckout{{ $product->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Checkout Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form action="{{ route('add.order', $product->id) }}" method="post" id="checkoutForm_{{ $product->id }}">
                @csrf
                <div class="modal-body">
                  <div class="mb-3">
                    <h2>{{ $product->name }}</h2>
                    <p>{{ $product->catalog->name }}</p>
                    <h5 class="text-bold">Rp. {{ number_format($product->harga, '0') }}</h5>
                  </div>
                  <div class="row g-3">
                    <div class="col">
                      <label for="size" class="col-form-label">Size :</label>
                      <select name="size" id="size_order_{{ $product->id }}" class="form-select">
                        <option disabled selected value="">Pilih Ukuran Pakaian</option>
                        @foreach ($product->sizes as $item)
                          <option value="{{ $item->size }}">{{ $item->size }}</option>  
                        @endforeach
                      </select>
                    </div>
                    <div class="col">
                      <label for="color" class="col-form-label">Color :</label>
                      <select name="color" id="color_order_{{ $product->id }}" class="form-select">
                        <option disabled selected value="">Pilih Warna Pakaian</option>
                        @foreach ($product->colors as $item)
                          <option value="{{ $item->color }}">{{ $item->color }}</option>  
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="row g-3">
                    <div class="col">
                      <label for="shipping" class="col-form-label">Shipping Cost :</label>
                      <input type="text" name="shipping" id="shipping_order_{{ $product->id }}" value="5,000" class="form-control" />
                    </div>
                    <div class="col">
                      <label for="admin" class="col-form-label">Admin Fee :</label>
                      <input type="text" name="admin" id="admin_order_{{ $product->id }}" value="5,000" class="form-control" />
                    </div>
                  </div>
                  <div class="row g-3">
                    <div class="col">
                      <label for="qty" class="col-form-label">Jumlah :</label>
                      <input type="number" name="qty" id="qty_order_{{ $product->id }}" class="form-control" min="1" max="{{ $product->stock ?? 0 }}" />
                    </div>
                    <div class="col">
                      <label for="total" class="col-form-label">Total :</label>
                      <input type="number" name="total" id="total_order_{{ $product->id }}" class="form-control" readonly />
                      <input type="hidden" name="total_harga" id="total_harga_order_{{ $product->id }}" class="form-control" />
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="pembayaran_{{ $product->id }}" class="col-form-label">Pembayaran :</label>
                    <select name="pembayaran" id="pembayaran_{{ $product->id }}" class="form-select" required>
                        <option value="" disabled selected>Silahkan pilih Metode Pembayaran</option>
                        @foreach ($pembayarans as $item)
                          <option value="{{ $item->rekening_bank }}">{{ ucwords($item->jenis_rekening) }} - {{ $item->rekening_bank }}</option>
                        @endforeach
                    </select>
                    <div class="text-center form-text ms-2">untuk pembayaran transfer Pilihan jenis transfer akan muncul setelah menekan tombol checkout</div>
                    <button type="submit" class="mt-3 w-100 btn btn-secondary" id="order_{{ $product->id }}" disabled>Checkout</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="modalCart{{ $product->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Keranjang</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form action="{{ route('add.cart', $product->id) }}" method="post" id="cartForm_{{ $product->id }}">
                @csrf
                <div class="modal-body">
                  <div class="mb-3">
                    <h2>{{ $product->name }}</h2>
                    <p>{{ $product->catalog->name }}</p>
                    <h5 class="text-bold">Rp. {{ number_format($product->harga, '0') }}</h5>
                  </div>
                  <div class="mb-3">
                    <label for="size" class="col-form-label">Size :</label>
                    <select name="size" id="size_{{ $product->id }}" class="form-select">
                      <option disabled selected value="">-------------------Pilih Ukuran Pakaian-------------------</option>
                      @foreach ($product->sizes as $item)
                        <option value="{{ $item->size }}">{{ $item->size }}</option>  
                      @endforeach
                    </select>
                  </div>
                  <div class="mb-3">
                    <label for="color" class="col-form-label">Color :</label>
                    <select name="color" id="color_{{ $product->id }}" class="form-select">
                      <option disabled selected value="">--------------------Pilih Warna Pakaian--------------------</option>
                      @foreach ($product->colors as $item)
                        <option value="{{ $item->color }}">{{ $item->color }}</option>  
                      @endforeach
                    </select>
                  </div>
                  <div class="mb-3">
                    <label for="qty" class="col-form-label">Jumlah :</label>
                      <input type="number" name="qty" id="qty_{{ $product->id }}" class="form-control" min="1" max="{{ $product->stock ?? 0 }}" />
                  </div>
                  <div class="mb-1">
                    <label for="total" class="col-form-label">Total :</label>
                    <input type="number" name="total" id="total_{{ $product->id }}" class="form-control" readonly />
                    <input type="hidden" name="total_harga" id="total_harga_{{ $product->id }}" class="form-control" />
                  </div>
                </div>
                <div class="modal-footer">
                  {{-- <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button> --}}
                  <button type="submit" class="btn btn-primary" id="cart_{{ $product->id }}" disabled><i class="ti ti-shopping-cart"></i> Tambah</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('cartForm_{{ $product->id }}');
            const qty = document.getElementById("qty_{{ $product->id }}");          
            const size = document.getElementById('size_{{ $product->id }}');
            const color = document.getElementById('color_{{ $product->id }}');
            const total = document.getElementById('total_{{ $product->id }}');
            const totalHidden = document.getElementById('total_harga_{{ $product->id }}');
            const cart = document.getElementById('cart_{{ $product->id }}');
            
            const qty_order = document.getElementById("qty_order_{{ $product->id }}");          
            const size_order = document.getElementById('size_order_{{ $product->id }}');
            const color_order = document.getElementById('color_order_{{ $product->id }}');
            const total_order = document.getElementById('total_order_{{ $product->id }}');
            const totalHidden_order = document.getElementById('total_harga_order_{{ $product->id }}');
            const pembayaran_order = document.getElementById('pembayaran_{{ $product->id }}');
            const order = document.getElementById('order_{{ $product->id }}');
  
  
            function checkForm() {
              const valid = qty.value && size.value !== "" && color.value !== "" && parseInt(totalHidden.value) > 0;
              const valid_order = qty_order.value && size_order.value !== "" && color_order.value !== "" && pembayaran_order.value !== "" && parseInt(totalHidden_order.value) > 0;
              cart.disabled = !valid;
              order.disabled = !valid_order;
            }
  
            function toNumber(text) {
              return parseInt(String(text).replace(/\D/g, '')) || 0;
            }

            const shippingInput = document.getElementById('shipping_order_{{ $product->id }}');
            const adminInput = document.getElementById('admin_order_{{ $product->id }}');

            function calculateTotal() {
              const harga = {{ (int) ($product->harga ?? 0) }};
              const qtyVal = parseInt(qty.value) || 0;
              const qtyValOrder = parseInt(qty_order.value) || 0;
              const subtotalVal = harga * qtyVal;
              const subtotalValOrder = harga * qtyValOrder;
              const fees = toNumber(shippingInput.value) + toNumber(adminInput.value);

              total.value = subtotalVal.toLocaleString('id-ID');
              total_order.value = (subtotalValOrder + fees).toLocaleString('id-ID');
              totalHidden_order.value = subtotalValOrder;
              totalHidden.value = subtotalVal;

              checkForm();
            }
  
            size_order.addEventListener('change', checkForm);
            color_order.addEventListener('change', checkForm);
            qty_order.addEventListener('input', () => {
              calculateTotal();
              checkForm();
            });
            shippingInput.addEventListener('input', calculateTotal);
            adminInput.addEventListener('input', calculateTotal);
            pembayaran_order.addEventListener('change', checkForm);

            size.addEventListener('change', checkForm);
            color.addEventListener('change', checkForm);
            qty.addEventListener('input', () => {
              calculateTotal();
              checkForm();
            });

            calculateTotal();
            checkForm(); 
          })
        </script>
      @empty
        <div class="col-12">
          <div class="shadow card">
            <div class="card-body text-center">
              <h5 class="mb-1 card-title fw-semibold">Belum ada produk</h5>
              <p class="mb-0 text-muted">Produk akan tampil di sini setelah ditambahkan oleh mitra.</p>
            </div>
          </div>
        </div>
      @endforelse
    </div>

@endsection