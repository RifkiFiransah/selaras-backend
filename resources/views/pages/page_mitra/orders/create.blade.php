@extends('layouts.main')
@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Product</h5>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <p class="card-text fw-semibold">Tambah Data Product</p>
    </div>
    <div class="card-body">
      <form action="{{ route('products_mitra.store') }}" method="post" class="form" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="mb-3 col-lg">
            <label for="name" class="form-label">Nama Product</label>
            <input type="text" class="form-control" name="name" id="name" required value="{{ $product->name }}">
          </div>
          <div class="mb-3 col-lg">
            <label for="catalog" class="form-label">Catalog</label>
            <select name="catalog" class="form-select" id="catalog">
              <option disabled selected>Silahkan Pilih Catalog</option>
              @forelse ( $catalogs as $catalog )
                <option value="{{ $catalog->id }}">{{ $catalog->name }}</option>
              @empty
                <option >Data Belum Tersedia</option>
              @endforelse
            </select>
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-lg">
            <label for="stock" class="form-label">Stok</label>
            <input type="number" class="form-control" name="stock" id="stock" required>
          </div>
          <div class="mb-3 col-lg">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" name="harga" id="harga" required>
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-lg">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea type="number" class="form-control" name="deskripsi" id="deskripsi" required rows="5"></textarea>
          </div>
          <div class="mb-3 col-lg">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" id="gambar" required>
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
@endsection