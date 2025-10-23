@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <h1 class="mb-4">Rekomendasi Produk Untukmu</h1>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3">
        
        @forelse($list_produk as $produk)
            <div class="col">
                <div class="card card-product h-100">
                    <img src="{{ $produk['img'] }}" class="card-product-img" alt="{{ $produk['nama'] }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-product-title">{{ $produk['nama'] }}</h5>
                        <div class="mt-auto">
                            <p class="card-product-price mb-1">
                                Rp {{ number_format($produk['harga'], 0, ',', '.') }}
                            </p>
                            <small class="card-product-sold">{{ $produk['terjual'] }} terjual</small>
                            <small class="card-product-sold d-block">{{ $produk['lokasi'] }}</small>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Tidak ada produk untuk ditampilkan.
                </div>
            </div>
        @endforelse

    </div>
@endsection