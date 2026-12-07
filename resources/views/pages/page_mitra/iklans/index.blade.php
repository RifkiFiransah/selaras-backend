@extends('layouts.main')

@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Mitra Iklan</h5>
    </div>
  </div>
  <div class="card w-100">
    <div class="p-4 card-body">
      <div class="mb-4 d-flex justify-content-between">
        <h5 class="card-title fw-semibold">Data Iklan</h5>
        <a href="{{ route('products_mitra.create') }}" class="rounded-2 btn btn-info"><i class="ti ti-pencil-plus"></i> Tambah Data</a>
      </div>
      <div class="card author-box card-primary">
        <div class="card-body">
          <div class="row">
            <div class="mb-4 col-12">
              <div class="text-dark hero bg-info" style="background-image: url({{ asset('assets/images/banner/banner-5.png') }});">
                <div class="hero-inner">
                  <h2 class="text-dark">Welcome, Ujang!</h2>
                  <p class="lead w-50">You almost arrived, complete the information about your account to complete registration.</p>
                  <div class="mt-4">
                    <a href="#" class="btn btn-dark icon-left"><i class="ti ti-building-store fs-3 me-2"></i> Setup Promotion</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection