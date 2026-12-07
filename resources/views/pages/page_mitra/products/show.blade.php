@extends('layouts.main') {{-- Sesuaikan dengan layout utama kamu --}}
@section('content')
<div class="container px-4 py-6 mx-auto">
    <div class="overflow-hidden bg-white rounded-lg shadow-md">
        <div class="md:flex">
            <div class="md:w-1/2">
                <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->name }}" class="object-cover" width="100">
            </div>
            <div class="p-6 md:w-1/2">
                <h2 class="mb-2 text-2xl font-bold">{{ $product->name }}</h2>
                <p class="mb-2 text-gray-600">
                    <strong>Catalog:</strong> {{ $product->catalog->name }}
                </p>
                <p class="mb-2 text-gray-600">
                    <strong>Harga:</strong> Rp. {{ number_format($product->harga, 0, ',', '.') }}
                </p>
                <p class="mb-2 text-gray-600">
                    <strong>Stock:</strong> {{ $product->stock }}
                </p>
                <p class="mt-4 mb-4 text-gray-700">
                    {{ $product->deskripsi }}
                </p>

                <a href="{{ route('products_mitra.index') }}" class="px-4 py-2 text-white rounded bg-secondary d-inline-block">
                    ← Kembali ke Daftar Produk
                </a>
            </div>
        </div>
    </div>
</div>
@endsection