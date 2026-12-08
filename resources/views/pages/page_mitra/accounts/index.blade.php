@extends('layouts.main')

@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Profile Account Mitra</h5>
    </div>
  </div>
  <div class="card w-100">
    <div class="p-4 card-body">
      <div class="mb-4 d-flex justify-content-between">
        <h5 class="card-title fw-semibold">Data Profile</h5>
        @if ($mitra)
          <a href="{{ route('accounts_mitra.edit', $mitra->id) }}" class="rounded-2 btn btn-info"><i class="ti ti-edit"></i> Edit Profile</a>
        @endif
      </div>
      <div class="card author-box card-primary">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-2 author-box-left">
              @if ($mitra?->logo)
                <img alt="image" src="{{ asset('storage/' . $mitra->logo) }}" class="rounded-circle" width="100">
              @else
                <img alt="image" src="{{ asset('assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="100">
              @endif
              <div class="clearfix"></div>
            </div>
            <div class="col-lg author-box-details">
              <div class="">
                <h2 href="#" class="fw-bold text-info">{{ $mitra?->name ?? '-' }}</h2>
              </div>
              <div class="card-title"><h5>{{ $mitra?->toko ?? '-' }}</h5></div>
              <div class="card-text">
                <p>Email: {{ $mitra?->email ?? '-' }}</p>
                <p>No. HP: {{ $mitra?->no_hp ?? '-' }}</p>
                <p>Total Pendapatan: Rp. {{ number_format($mitra?->total_pendapatan ?? 0, 0, ',', '.') }}</p>
              </div>
              <div class="mt-3 mb-2"><div class="text-small font-weight-bold">Follow Kholifah On</div></div>
              <a href="#" class="me-1 fs-3 btn btn-info">
                <i class="ti ti-brand-facebook"></i>
              </a>
              <a href="#" class="me-1 fs-3 btn btn-secondary">
                <i class="ti ti-brand-twitter"></i>
              </a>
              <a href="#" class="me-1 fs-3 btn btn-dark">
                <i class="ti ti-brand-github"></i>
              </a>
              <a href="#" class="me-1 fs-3 btn btn-danger">
                <i class="ti ti-brand-instagram"></i>
              </a>
              <div class="w-100 d-sm-none"></div>
              {{-- <div class="float-right mt-3 mt-sm-0">
                <a href="#" class="btn">View Posts <i class="fas fa-chevron-right"></i></a>
              </div> --}}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection