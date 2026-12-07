@extends('layouts.main')
@section('content')
<div class="container-fluid">
  <div class="shadow card ">
    <div class="card-body">
      <h5 class="card-title fw-semibold">Halaman Order</h5>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <p class="card-text fw-semibold">Edit Data Order #{{ $order->id }}</p>
    </div>
    <div class="card-body">
      <form action="{{ route('orders_mitra.update', $order->id) }}" method="post" class="form">
        @method('put')
        @csrf
        <div class="row">
          <div class="mb-3 col-lg">
            <label for="name" class="form-label">Nama User</label>
            <input type="text" class="form-control" id="name" value="{{ $order->user?->name }}" readonly>
          </div>
          <div class="mb-3 col-lg">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select" id="status" required>
              @foreach (['pending', 'paid', 'shipped', 'done'] as $status)
                <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-lg">
            <label for="address" class="form-label">Alamat</label>
            <textarea name="address" id="address" rows="5" class="form-control">{{ old('address', $order->address) }}</textarea>
          </div>
        </div>
        <div class="my-3">
          <a href="{{ route('orders_mitra.index') }}" class="btn btn-danger me-2">Back</a>
          <button type="submit" class="btn btn-info">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
