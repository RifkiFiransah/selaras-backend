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
        <a href="{{ route('iklans_mitra.create') }}" class="rounded-2 btn btn-info"><i class="ti ti-pencil-plus"></i> Tambah Data</a>
      </div>
      <div class="table-responsive">
        <table class="table mb-0 align-middle text-nowrap">
          <thead class="text-dark fs-4">
            <tr>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">#</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Gambar</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Judul</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Periode</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Status</h6></th>
              <th class="border-bottom-0"><h6 class="mb-0 fw-semibold">Action</h6></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($iklans as $iklan)
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                  @if ($iklan->gambar)
                    <img src="{{ asset('storage/' . $iklan->gambar) }}" alt="{{ $iklan->judul }}" width="80" style="object-fit: cover; aspect-ratio: 1/1;">
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td class="border-bottom-0">
                  <h6 class="mb-1 fw-semibold">{{ $iklan->judul }}</h6>
                  <p class="mb-0 text-muted fs-3">{{ \Illuminate\Support\Str::limit($iklan->deskripsi, 60) }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fs-3">{{ $iklan->tanggal_mulai ?? '-' }} s/d {{ $iklan->tanggal_selesai ?? '-' }}</p>
                </td>
                <td class="border-bottom-0">
                  @if ($iklan->status == 'aktif')
                    <span class="badge bg-success">{{ $iklan->status }}</span>
                  @else
                    <span class="badge bg-secondary">{{ $iklan->status }}</span>
                  @endif
                </td>
                <td class="border-bottom-0">
                  <div class="gap-2 d-flex">
                    <a href="{{ route('iklans_mitra.edit', $iklan->id) }}" class="btn btn-warning"><i class="ti ti-edit"></i></a>
                    <form action="{{ route('iklans_mitra.destroy', $iklan->id) }}" method="POST">
                      @csrf
                      @method('delete')
                      <button type="submit" class="btn btn-danger"><i class="ti ti-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td class="text-center border-bottom-0" colspan="6">
                  <h6 class="mb-0 fw-semibold">Data Belum Tersedia</h6>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
