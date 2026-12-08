@extends('layouts.main')
@section('content')
<div class="container-fluid">
  <div class="shadow card">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Profile Mitra</h5>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <p class="card-text fw-semibold">Edit Data Profile</p>
    </div>
    <div class="card-body">
      <form action="{{ route('accounts_mitra.update', $mitra->id) }}" method="post" class="form" enctype="multipart/form-data">
        @method('put')
        @csrf
        <div class="mb-3 row">
          <div class="col-lg">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control" name="name" id="name" value="{{ old('name', $mitra->name) }}" required>
          </div>
          <div class="col-lg">
            <label for="toko" class="form-label">Nama Toko</label>
            <input type="text" class="form-control" name="toko" id="toko" value="{{ old('toko', $mitra->toko) }}" required>
          </div>
        </div>
        <div class="mb-3 row">
          <div class="col-lg">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" value="{{ old('email', $mitra->email) }}" required>
          </div>
          <div class="col-lg">
            <label for="no_hp" class="form-label">Nomor Handphone</label>
            <input type="text" class="form-control" name="no_hp" id="no_hp" value="{{ old('no_hp', $mitra->no_hp) }}">
          </div>
        </div>
        <div class="mb-3 row">
          <div class="col-lg">
            <label for="logo" class="form-label">Logo</label>
            @if ($mitra->logo)
              <div class="mb-2">
                <img src="{{ asset('storage/' . $mitra->logo) }}" alt="{{ $mitra->name }}" class="rounded-circle" width="100">
              </div>
            @endif
            <input type="file" class="form-control" name="logo" id="logo" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti logo.</small>
          </div>
          <div class="col-lg">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" class="form-control" name="password" id="password">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
          </div>
        </div>
        <div class="my-3">
          <a href="{{ route('accounts_mitra.index') }}" class="btn btn-danger me-2">Back</a>
          <button type="submit" class="btn btn-info">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
