@extends('layouts.app')

@section('title', 'Shopee KW Indonesia | Jual Beli Online')

@section('content')
    <div class="alert alert-success" role="alert">
        Selamat Datang, <strong>{{ $username }}</strong>!
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-shopee text-white p-4 text-center">
                <h2>FLASH SALE 10.10!</h2>
                <p>Dapatkan diskon hingga 90% untuk produk pilihan. Serbu sekarang!</p>
            </div>
        </div>
    </div>

    <h3 class="mb-3">Kategori Pilihan</h3>
    <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
        <div class="col">
            <div class="card text-center p-3 shadow-sm">Elektronik</div>
        </div>
        <div class="col">
            <div class="card text-center p-3 shadow-sm">Fashion Pria</div>
        </div>
        <div class="col">
            <div class="card text-center p-3 shadow-sm">Fashion Wanita</div>
        </div>
        <div class="col">
            <div class="card text-center p-3 shadow-sm">Kebutuhan Rumah</div>
        </div>
    </div>
    
    <h3 class="mb-3">Produk Terlaris</h3>
    <p>Ini adalah halaman Dashboard/Homepage. Untuk melihat daftar produk sesuai syarat UTS (data dari controller), silakan klik link "Produk" di Navbar.</p>
@endsection