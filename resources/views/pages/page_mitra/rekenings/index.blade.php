@extends('layouts.main')

@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Rekening Mitra</h5>
    </div>
  </div>
  <div class="card w-100">
    <div class="p-4 card-body">
      <div class="mb-4 d-flex justify-content-between">
        <h5 class="card-title fw-semibold">Top Product</h5>
        <a href="{{ route('mitra_rekening.create') }}" class="rounded-2 btn btn-info"><i class="ti ti-pencil-plus"></i> Tambah Rekening</a>
      </div>
      <div class="table-responsive">
        <table class="table mb-0 align-middle text-nowrap">
          <thead class="text-dark fs-4">
            <tr>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">#</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Mitra</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">No Rek</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Jenis</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Bank</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Nama</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Action</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse ($mitraRekenings as $rekening)
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                    <h6 class="mb-1 fw-semibold">{{ $rekening->mitra->name }}</h6>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $rekening->nomor_rekening }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $rekening->jenis_rekening }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-semibold fs-3">{{ $rekening->rekening_bank }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-semibold fs-4">{{ $rekening->atas_nama }}</p>
                </td>
                <td class="border-bottom-0">
                  <form action="{{ route('mitra_rekening.destroy', $rekening->id) }}" method="POST" class="gap-2 form d-flex justify-content-start">
                    @csrf
                    @method('delete')
                    <a href="{{ route('mitra_rekening.edit', $rekening->id) }}" class="btn btn-warning"><i class="ti ti-edit"></i></a>
                    <button type="submit" class="btn btn-danger"><i class="ti ti-trash"></i></button>
                  </form>
                </td>
              </tr> 
            @empty
              <tr>
                <td class="text-center border-bottom-0" colspan="7">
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