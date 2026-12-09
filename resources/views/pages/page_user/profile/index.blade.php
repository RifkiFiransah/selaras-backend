@extends('layouts.main')
@section('content')
@php
  $hasProfile = $user->profile && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile);
  $avatar = $hasProfile ? asset('storage/' . $user->profile) : asset('assets/images/profile/user-1.jpg');
@endphp
<div class="container-fluid">
  <div class="shadow card">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Profile</h5>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if (isset($errors) && $errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-header">
      <p class="card-text fw-semibold">Edit Data Profile</p>
    </div>
    <div class="card-body">
      <form action="{{ route('user.profile.update') }}" method="post" class="form" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="gap-3 mb-4 d-flex align-items-center">
          <img src="{{ $avatar }}" alt="{{ $user->name }}" class="rounded-circle" width="90" height="90" style="object-fit: cover;">
          <div>
            <div class="fw-semibold fs-4">{{ $user->name }}</div>
            <div class="text-muted">Pelanggan Selaras</div>
          </div>
        </div>

        <div class="mb-3 row">
          <div class="col-lg">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control" name="name" id="name" value="{{ old('name', $user->name) }}" required>
          </div>
          <div class="col-lg">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" value="{{ old('email', $user->email) }}" required>
          </div>
        </div>

        <div class="mb-3 row">
          <div class="col-lg">
            <label for="no_hp" class="form-label">Nomor Handphone</label>
            <input type="text" class="form-control" name="no_hp" id="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
          </div>
          <div class="col-lg">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
          </div>
        </div>

        <div class="mb-3 row">
          <div class="col-lg">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select class="form-select" name="jenis_kelamin" id="jenis_kelamin">
              <option value="">- Pilih -</option>
              <option value="pria" {{ old('jenis_kelamin', $user->jenis_kelamin) === 'pria' ? 'selected' : '' }}>Pria</option>
              <option value="wanita" {{ old('jenis_kelamin', $user->jenis_kelamin) === 'wanita' ? 'selected' : '' }}>Wanita</option>
            </select>
          </div>
          <div class="col-lg">
            <label for="profile" class="form-label">Foto Profile</label>
            <input type="file" class="form-control" name="profile" id="profile" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
          </div>
        </div>

        <div class="mb-3 row">
          <div class="col-lg">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" class="form-control" name="password" id="password">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
          </div>
          <div class="col-lg">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" name="password_confirmation" id="password_confirmation">
          </div>
        </div>

        <div class="my-3">
          <a href="{{ route('home.index') }}" class="btn btn-danger me-2">Back</a>
          <button type="submit" class="btn btn-info">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
