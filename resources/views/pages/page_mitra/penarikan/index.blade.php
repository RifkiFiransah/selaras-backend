@extends('layouts.main')

@section('content')
<style>
  .is-invalid {
    border-color: #dc3545;
  }
</style>
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Riwayat Penarikan</h5>
    </div>
  </div>
  <div class="card w-100">
    <div class="p-4 card-body">
      <div class="mb-4 d-flex justify-content-between">
        <h5 class="card-title fw-semibold">Top Product</h5>
        <button type="button" class="rounded-2 btn btn-info" data-bs-toggle="modal" data-bs-target="#penarikan_{{ $mitra->id }}"><i class="ti ti-pencil-plus"></i> Penarikan Keuangan</button>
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
                <h6 class="mb-0 fw-semibold">Jumlah Ambil</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Tanggal Ambil</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">Catatan</h6>
              </th>
              <th class="border-bottom-0">
                <h6 class="mb-0 fw-semibold">status</h6>
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse ($mitraKeuangans as $penarikan)
              <tr>
                <td class="border-bottom-0"><h6 class="mb-0 fw-semibold">{{ $loop->iteration }}</h6></td>
                <td class="border-bottom-0">
                    <h6 class="mb-1 fw-semibold">{{ $penarikan->mitra->name }}</h6>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $penarikan->jumlah_ambil }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-bold fs-3">{{ $penarikan->tanggal_ambil }}</p>
                </td>
                <td class="border-bottom-0">
                  <p class="mb-0 fw-semibold fs-3">{{ $penarikan->catatan }}</p>
                </td>
                <td class="border-bottom-0">
                  @if ($penarikan->status == 'proccess')
                    <p class="mb-0 fw-semibold fs-3 badge bg-warning">{{ $penarikan->status }}</p>
                  @elseif ($penarikan->status == 'failed')
                    <p class="mb-0 fw-semibold fs-3 badge bg-danger">{{ $penarikan->status }}</p>
                  @elseif ($penarikan->status == 'success')
                    <p class="mb-0 fw-semibold fs-3 badge bg-success">{{ $penarikan->status }}</p>
                  @endif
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
  {{-- Modal Checkout --}}
  <div class="modal fade" id="penarikan_{{ $mitra->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="p-5 modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Penarikan</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('mitra_penarikan.store') }}" method="post" id="checkoutForm_{{ $mitra->id }}">
          @csrf
          <div class="modal-body">
            <h6 class="mb-3 card-title fs-3">Total Keuangan: Rp. {{ number_format($mitra->total_pendapatan, "0", ',', '.') }}</h6>
            <input type="hidden" name="mitra_id" value="{{ $mitra->id }}" />
            <div class="row g-3">
              <div class="col">
                <label for="mitra" class="col-form-label">Nama Mitra :</label>
                <input type="text" name="mitra" id="mitra_{{ $mitra->id }}" value="{{ $mitra->name }}" class="form-control" readonly />
              </div>
              <div class="col">
                <label for="jumlah_ambil" class="col-form-label">Jumlah Ambil :</label>
                <input type="text" name="jumlah_ambil" id="jumlah_ambil{{ $mitra->id }}" placeholder="1500000" class="form-control" />
              </div>
            </div>
            <div class="row g-3">
              <div class="col">
                <label for="tanggal_ambil" class="col-form-label">Tanggal Ambil :</label>
                <input type="date" name="tanggal_ambil" id="tanggal_ambil_{{ $mitra->id }}" class="form-control" />
              </div>
              <div class="col">
                <label for="catatan" class="col-form-label">Catatan :</label>
                <input type="text" name="catatan" id="catatan{{ $mitra->id }}" placeholder="masukan catatan disini" class="form-control" />
              </div>
            </div>
            <div class="mb-3">
              <button type="submit" class="mt-3 w-100 btn btn-secondary" id="order_{{ $mitra->id }}" disabled>Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mitraId = {{ $mitra->id }};
    const jumlahAmbilInput = document.getElementById('jumlah_ambil' + mitraId);
    const tanggalAmbilInput = document.getElementById('tanggal_ambil_' + mitraId);
    const catatanInput = document.getElementById('catatan' + mitraId);
    const submitBtn = document.getElementById('order_' + mitraId);

    const totalPendapatan = {{ $mitra->total_pendapatan }};

    function validateForm() {
      const jumlahAmbil = parseInt(jumlahAmbilInput.value.replace(/\D/g, '')) || 0;
      const tanggalAmbil = tanggalAmbilInput.value.trim();
      const catatan = catatanInput.value.trim();

      const allFieldsFilled = jumlahAmbil > 0 && tanggalAmbil !== '' && catatan !== '';
      const withinLimit = jumlahAmbil <= totalPendapatan;

      if (allFieldsFilled && withinLimit) {
        submitBtn.disabled = false;
        jumlahAmbilInput.classList.remove('is-invalid');
      } else {
        submitBtn.disabled = true;
        if (!withinLimit && jumlahAmbil > 0) {
          jumlahAmbilInput.classList.add('is-invalid');
        } else {
          jumlahAmbilInput.classList.remove('is-invalid');
        }
      }
    }

    jumlahAmbilInput.addEventListener('input', validateForm);
    tanggalAmbilInput.addEventListener('input', validateForm);
    catatanInput.addEventListener('input', validateForm);
  });
</script>

@endsection