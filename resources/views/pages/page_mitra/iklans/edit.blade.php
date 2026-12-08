@extends('layouts.main')
@section('content')
<div class="container-fluid">
  <div class="shadow card">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Iklan</h5>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <p class="card-text fw-semibold">Edit Data Iklan</p>
    </div>
    <div class="card-body">
      <form action="{{ route('iklans_mitra.update', $iklan->id) }}" method="post" class="form" enctype="multipart/form-data">
        @method('put')
        @csrf
        <div class="mb-3 row">
          <div class="col-lg">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" class="form-control" name="judul" id="judul" value="{{ old('judul', $iklan->judul) }}" required>
          </div>
          <div class="col-lg">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select" id="status" required>
              <option value="aktif" {{ old('status', $iklan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="nonaktif" {{ old('status', $iklan->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label for="deskripsi" class="form-label">Deskripsi</label>
          <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3">{{ old('deskripsi', $iklan->deskripsi) }}</textarea>
        </div>
        <div class="mb-3 row">
          <div class="col-lg">
            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
            <input type="date" class="form-control" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $iklan->tanggal_mulai) }}">
          </div>
          <div class="col-lg">
            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
            <input type="date" class="form-control" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $iklan->tanggal_selesai) }}">
          </div>
        </div>
        <div class="mb-3">
          <label for="gambar" class="form-label">Gambar</label>
          @if ($iklan->gambar)
            <div class="mb-2">
              <img src="{{ asset('storage/' . $iklan->gambar) }}" alt="{{ $iklan->judul }}" width="120" style="object-fit: cover; aspect-ratio: 1/1;">
            </div>
          @endif
          <input type="file" class="form-control" name="gambar" id="gambar" accept="image/*">
          <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>
        <div class="my-3">
          <a href="{{ route('iklans_mitra.index') }}" class="btn btn-danger me-2">Back</a>
          <button type="submit" class="btn btn-info">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
