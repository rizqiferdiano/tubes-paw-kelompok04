@extends('layouts.app')

@section('title', 'Profil Usaha - JasaKita.')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@section('content')
@php
    $profile = \App\Models\ShopProfile::first();
@endphp

<div class="container py-5" style="max-width: 820px;">
    <div class="bg-white rounded-4 shadow-sm p-5 text-center border">
        <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill">Profil Usaha UMKM</span>

        @if($profile)
            <h1 class="fw-bold mb-3">{{ $profile->shop_name ?? $profile->name ?? 'Nama Usaha' }}</h1>
            <p class="text-muted fs-5 mb-4 mx-auto" style="max-width: 600px;">
                {{ $profile->description ?? 'Temukan berbagai layanan terbaik, lakukan pemesanan dengan mudah via WhatsApp, dan bagikan ulasan Anda dalam satu tempat.' }}
            </p>

            <div class="d-flex justify-content-center gap-3 flex-wrap text-muted small mb-4">
                @if(!empty($profile->address))
                    <span>📍 {{ $profile->address }}</span>
                @endif
                @if(!empty($profile->phone ?? $profile->whatsapp))
                    <span>📞 {{ $profile->phone ?? $profile->whatsapp }}</span>
                @endif
                @if(!empty($profile->operating_hours ?? $profile->open_hours))
                    <span>🕒 {{ $profile->operating_hours ?? $profile->open_hours }}</span>
                @endif
            </div>
        @else
            <h1 class="fw-bold mb-3">Profil Usaha Belum Diatur</h1>
            <p class="text-muted mb-4">Owner belum melengkapi informasi profil UMKM.</p>
        @endif

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-lg px-4">Lihat Katalog</a>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('shop-profile.edit') }}" class="btn btn-outline-dark btn-lg px-4">Kelola Profil UMKM</a>
            @else
                <a href="{{ route('bookings.create') }}" class="btn btn-outline-dark btn-lg px-4">Booking Sekarang</a>
            @endif
        </div>
    </div>
</div>
@endsection
