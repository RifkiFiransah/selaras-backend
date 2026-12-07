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
      <form action="{{ route('mitra_rekening.update', $mitraRekening->id) }}" method="post" class="form" enctype="multipart/form-data">
        @method('put')
        @csrf
        <div class="row">
          <div class="mb-3 col-lg">
            <input type="hidden" name="mitra_id" value="{{ auth()->guard('mitra')->user()->id }}">
            <label for="name" class="form-label">Nama Mitra</label>
            <input type="text" class="form-control" name="name" id="name" value="{{ auth()->guard('mitra')->user()->name }}" required readonly>
          </div>
           <div class="mb-3 col-lg">
            <label for="nomor_rekening" class="form-label">Nomor Rekening</label>
            <input type="number" class="form-control" placeholder="e.g. 121221535321" value="{{ old('nomor_rekening', $mitraRekening->nomor_rekening) }}" name="nomor_rekening" id="nomor_rekening" required>
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-lg">
            <label for="jenis_rekening" class="form-label">Jenis Rekening</label>
            <select name="jenis_rekening" class="form-select" id="jenis_rekening">
              <option disabled selected>Silahkan Pilih Rekening(Bank atau E-Wallet)</option>
              <option {{ ($mitraRekening->jenis_rekening == 'Bank' ) ? 'selected' : '' }} value="Bank">Bank</option>
              <option {{ ($mitraRekening->jenis_rekening == 'E-Wallet' ) ? 'selected' : '' }} value="E-Wallet">E-Wallet</option>
            </select>
          </div>
          <div class="mb-3 col-lg">
            <label for="rekening_bank" class="form-label">Bank</label>
            <input type="text" class="form-control" name="rekening_bank" id="rekening_bank" required placeholder="Tulis Nama Bank (e.g. BCA, BRI, Mandiri) atau Ewallet (e.g. Gopay, OVO)" value="{{ old('rekening_bank', $mitraRekening->rekening_bank) }}">
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-lg-6">
            <label for="atas_nama" class="form-label">Atas Nama</label>
            <input type="text" class="form-control" name="atas_nama" id="atas_nama" required placeholder="Tulis atas nama" value="{{ old('atas_nama', $mitraRekening->atas_nama) }}">
          </div>
        </div>
        <div class="my-3">
          <a href="{{ route('mitra_rekening.index') }}" class="btn btn-danger me-2">Back</a>
          <button type="submit" class="btn btn-info">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
