@extends('layouts.main')
@section('content')
<div class="container-fluid">
  <div class="shadow card">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Product</h5>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <p class="card-text fw-semibold">Edit Data Product</p>
    </div>
    <div class="card-body">
      <form action="{{ route('products_mitra.update', $product->id) }}" method="post" class="form" enctype="multipart/form-data">
        @method('put')
        @csrf
        <div class="row">
          <div class="mb-3 col-lg">
            <label for="name" class="form-label">Nama Product</label>
            <input type="text" class="form-control" name="name" id="name" required value="{{ old('name', $product->name) }}">
          </div>
          <div class="mb-3 col-lg">
            <label for="catalog_id" class="form-label">Catalog</label>
            <select name="catalog_id" class="form-select" id="catalog_id" required>
              <option disabled>Silahkan Pilih Catalog</option>
              @forelse ($catalogs as $catalog)
                <option value="{{ $catalog->id }}" {{ $product->catalog_id == $catalog->id ? 'selected' : '' }}>
                  {{ $catalog->name }}
                </option>
              @empty
                <option>Data Belum Tersedia</option>
              @endforelse
            </select>
          </div>
        </div>

        <div class="row">
          <div class="mb-3 col-lg">
            <label for="stock" class="form-label">Stok</label>
            <input type="number" class="form-control" name="stock" id="stock" required value="{{ old('stock', $product->stock) }}">
          </div>
          <div class="mb-3 col-lg">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" name="harga" id="harga" required value="{{ old('harga', $product->harga) }}">
          </div>
        </div>

        <div class="row">
          <div class="mb-3 col-lg">
            <div class="my-1">
              <label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea class="form-control" name="deskripsi" id="deskripsi" required rows="5">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>
            <div class="mt-4">
              <label for="available" class="form-label">Tersedia</label>
              <select name="available" id="available" class="form-select">
                <option value="tersedia" {{ ($product->available == 'tersedia') ? 'selected' : '' }}>Tersedia</option>
                <option value="tidak tersedia" {{ ($product->available == 'tidak tersedia') ? 'selected' : '' }}>Tidak Tersedia</option>
              </select>
            </div>
          </div>
          <div class="mb-3 col-lg">
            <label for="gambar" class="form-label">Gambar (opsional jika tidak diubah)</label>
            <input type="file" class="form-control" name="gambar" id="gambar">

            @if ($product->gambar)
              <small class="text-muted">Gambar saat ini:</small><br>
              <img src="{{ asset('storage/' . $product->gambar) }}" alt="gambar" class="mt-2 img-thumbnail" width="130">
            @endif
          </div>
        </div>
        
        <div class="gap-4 row">
          <div class="mb-3 border border-black col-lg card">
            <div class="card-body">
              <div id="colors-wrapper">
                <label class="form-label">Colors</label>
                @foreach ($product->colors as $item)
                  <div class="mb-3 color-group">
                    <input type="text" name="colors[]" class="form-control d-inline-block w-75" placeholder="Color Name" required value="{{ $item->color }}">
                    <button type="button" class="btn btn-danger btn-sm ms-2 remove-color">Hapus</button>
                  </div>
                @endforeach
              </div>
              <button type="button" class="my-2 btn btn-secondary btn-sm" id="add-color">Tambah Warna</button>            
            </div>
          </div>
          <div class="mb-3 border border-black col-lg card">
            <div class="card-body">
              <div id="sizes-wrapper">
                <label class="form-label">Sizes</label>
                @foreach ($product->sizes as $item)
                  <div class="mb-3 size-group">
                    <input type="text" name="sizes[]" class="form-control d-inline-block w-75" value="{{ $item->size }}" placeholder="Size (e.g. S, M, L)" required>
                    <button type="button" class="btn btn-danger btn-sm ms-2 remove-size">Hapus</button>
                  </div>
                @endforeach
              </div>
              <button type="button" class="my-2 btn btn-secondary btn-sm" id="add-size">Tambah Ukuran</button>
            </div>
          </div>
        </div>

        <div class="my-3">
          <a href="{{ route('products_mitra.index') }}" class="btn btn-danger me-2">Back</a>
          <button type="submit" class="btn btn-info">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.getElementById('add-color').addEventListener('click', function () {
    const wrapper = document.getElementById('colors-wrapper');
    const div = document.createElement('div');
    div.classList.add('color-group', 'mb-2');
    div.innerHTML = `
      <input type="text" name="colors[]" class="form-control d-inline-block w-75" placeholder="Color Name" required>
      <button type="button" class="btn btn-danger btn-sm ms-2 remove-color">Hapus</button>`;
    wrapper.appendChild(div);
  });

  document.getElementById('colors-wrapper').addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-color')) {
      e.target.parentElement.remove();
    }
  });

  document.getElementById('add-size').addEventListener('click', function () {
    const wrapper = document.getElementById('sizes-wrapper');
    const div = document.createElement('div');
    div.classList.add('size-group', 'mb-2');
    div.innerHTML = `
      <input type="text" name="sizes[]" class="form-control d-inline-block w-75" placeholder="Size (e.g. S, M, L)" required>
      <button type="button" class="btn btn-danger btn-sm ms-2 remove-size">Hapus</button>`;
    wrapper.appendChild(div);
  });

  document.getElementById('sizes-wrapper').addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-size')) {
      e.target.parentElement.remove();
    }
  });
</script>
@endsection
