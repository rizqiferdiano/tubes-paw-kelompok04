@extends('layouts.app')

@section('title', 'Daftar Akun - JasaKita.')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .role-option input[type="radio"] {
            display: none;
        }
        .role-option label {
            display: block;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 12px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.15s ease;
            background: #fff;
        }
        .role-option input[type="radio"]:checked + label {
            border-color: #2563eb;
            background-color: #eff6ff;
            color: #1d4ed8;
        }
    </style>
@endpush

@section('content')
<div class="container py-4" style="max-width: 460px;">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold text-center mb-1">Buat Akun Baru</h3>
            <p class="text-muted text-center small mb-4">Pilih apakah Anda ingin memesan jasa atau membuka jasa baru.</p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label small fw-semibold d-block mb-2">Daftar sebagai:</label>
                    <div class="row g-2">
                        <div class="col-6 role-option">
                            <input type="radio" id="role_customer" name="role" value="pelanggan" {{ old('role', 'pelanggan') === 'pelanggan' ? 'checked' : '' }}>
                            <label for="role_customer">
                                <div class="fw-bold">Customer</div>
                                <div class="small text-muted">Menikmati jasa</div>
                            </label>
                        </div>
                        <div class="col-6 role-option">
                            <input type="radio" id="role_owner" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}>
                            <label for="role_owner">
                                <div class="fw-bold">Owner</div>
                                <div class="small text-muted">Membuka jasa baru</div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold">Daftar</button>
            </form>

            <p class="text-center small text-muted mt-4 mb-0">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
