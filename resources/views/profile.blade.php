@extends('layouts.app')

@section('title', 'Profile Saya')

@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-shopee">{{ $username }}</h5>
                    <small class="text-muted">Ubah Profile</small>
                </div>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
                        Akun Saya
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">Pesanan Saya</a>
                    <a href="#" class="list-group-item list-group-item-action">Notifikasi</a>
                    <a href="#" class="list-group-item list-group-item-action">Voucher Saya</a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="text-shopee">Profile Saya</h3>
                    <p>Kelola informasi profil Anda untuk mengontrol, melindungi, dan mengamankan akun.</p>
                    <hr>

                    <table class="table table-borderless fs-5">
                        <tr>
                            <td style="width: 200px;" class="text-muted">Username</td>
                            <td><strong>{{ $username }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email</td>
                            <td>{{ strtolower($username) }}@example.com</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nomor Telepon</td>
                            <td>0812-3456-xxxx</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat</td>
                            <td>Jalan Urip Sumoharjo, No. 1, Jember</td>
                        </tr>
                    </table>

                    <button class="btn btn-shopee">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>
@endsection