@extends('layouts.app')

@section('title', 'Login ke Akun Shopee KW')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-shopee text-white">
                <h3 class="mb-0 text-center">Login</h3>
            </div>
            <div class="card-body p-4">
                
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf 

                    <div class="mb-3">
                        <label for="username" class="form-label">Username / Email</label>
                        <input type="text" class="form-control form-control-lg" id="username" name="username" required placeholder="Masukkan username...">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" required placeholder="Masukkan password...">
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-shopee btn-lg">Login</button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="#" class="text-decoration-none">Lupa Password?</a>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center bg-light">
                <span class="text-muted">Baru di Shopee KW?</span>
                <a href="#" class="text-decoration-none text-shopee fw-bold">Daftar</a>
            </div>
        </div>
    </div>
</div>
@endsection