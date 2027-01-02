@extends('layouts.app')

@section('title', 'Beranda - JasaKita.')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container py-5" style="max-width: 960px;">
    <div class="bg-white rounded-4 shadow-sm p-5 text-center border">
        <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill">Platform Layanan UMKM</span>
        <h1 class="fw-bold mb-3">Selamat Datang di JasaKita.</h1>
        <p class="text-muted fs-5 mb-4 mx-auto" style="max-width: 600px;">
            Temukan berbagai layanan terbaik, lakukan pemesanan dengan mudah via WhatsApp, dan bagikan ulasan Anda dalam satu tempat.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg px-4">Lihat Katalog</a>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('shop-profile.show') }}" class="btn btn-outline-dark btn-lg px-4">Lihat Profil Usaha</a>
            @else
                <a href="{{ route('bookings.create') }}" class="btn btn-outline-dark btn-lg px-4">Booking Sekarang</a>
            @endif
        </div>
    </div>

    <div class="row g-4 mt-4 text-center">
        <div class="col-md-4">
            <div class="bg-white rounded-3 shadow-sm p-4 h-100 border">
                <h5 class="fw-bold">Katalog Lengkap</h5>
                <p class="text-muted small mb-0">Cari dan filter layanan berdasarkan kategori dengan harga yang transparan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white rounded-3 shadow-sm p-4 h-100 border">
                <h5 class="fw-bold">Booking Cepat</h5>
                <p class="text-muted small mb-0">Pesan layanan pilihanmu dan konfirmasi langsung melalui WhatsApp.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white rounded-3 shadow-sm p-4 h-100 border">
                <h5 class="fw-bold">Ulasan & Rating</h5>
                <p class="text-muted small mb-0">Lihat pengalaman pelanggan lain sebelum menentukan pilihan layanan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
