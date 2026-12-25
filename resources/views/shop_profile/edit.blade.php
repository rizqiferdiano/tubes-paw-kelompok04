@extends('layouts.app')

@section('title', 'Edit Profil UMKM')

@push('styles')
<style>
    .card {
        background: #ffffff;
        width: 100%;
        max-width: 480px;
        padding: 28px 32px;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }
    h1 {
        font-size: 22px;
        color: #1f2937;
        margin: 0 0 20px 0;
        text-align: center;
    }
    .alert-success {
        background-color: #dcfce7;
        color: #166534;
        padding: 10px 14px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 14px;
    }
    .alert-error {
        background-color: #fee2e2;
        color: #991b1b;
        padding: 10px 14px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 14px;
    }
    .alert-error ul {
        margin: 0;
        padding-left: 18px;
    }
    .form-group {
        margin-bottom: 16px;
    }
    label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }
    input[type="text"],
    textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        color: #111827;
    }
    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    textarea {
        resize: vertical;
        min-height: 80px;
    }
    button {
        width: 100%;
        padding: 12px;
        background-color: #2563eb;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
    }
    button:hover {
        background-color: #1d4ed8;
    }
</style>
@endpush

@section('content')
    <div class="card">
        <h1>Edit Profil UMKM</h1>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('shop-profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Toko</label>
                <input type="text" id="name" name="name" value="{{ old('name', $profile->name) }}" placeholder="Contoh: Kedai Kopi Nusantara">
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea id="address" name="address" placeholder="Masukkan alamat lengkap toko">{{ old('address', $profile->address) }}</textarea>
            </div>

            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" placeholder="Contoh: 081234567890">
            </div>

            <div class="form-group">
                <label for="opening_hours">Jam Buka</label>
                <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $profile->opening_hours) }}" placeholder="Contoh: Senin - Minggu, 09.00 - 21.00">
            </div>

            <button type="submit">Simpan Perubahan</button>
        </form>
    </div>
@endsection
