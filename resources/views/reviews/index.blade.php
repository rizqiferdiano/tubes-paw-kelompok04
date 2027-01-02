@extends('layouts.app')

@section('title', 'Riwayat & Ringkasan Ulasan - JasaKita.')

@push('styles')
<style>
    .container { width: 100%; max-width: 760px; margin: 0 auto; background: #fff; padding: 28px 32px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08); }
    h1 { font-size: 1.5rem; margin-top: 0; margin-bottom: 20px; color: #1f2937; }
    .alert { padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; }
    .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px; }
    .stat-card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; background: #f9fafb; }
    .stat-label { color: #6b7280; font-size: 0.85rem; margin: 0 0 4px; }
    .stat-value { font-size: 1.5rem; font-weight: 700; margin: 0; color: #111; }
    .review-card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-bottom: 12px; }
    .review-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
    .stars { color: #eab308; }
    .meta { color: #6b7280; font-size: 0.8rem; margin: 0 0 8px; }
    .comment { color: #374151; margin: 0; font-size: 0.95rem; }
    .empty-state { border: 1px dashed #d1d5db; border-radius: 10px; padding: 32px 20px; text-align: center; background: #f9fafb; }
    .empty-title { font-size: 1rem; font-weight: 600; color: #1f2937; margin: 0 0 6px; }
    .empty-desc { color: #6b7280; font-size: 0.9rem; margin: 0 0 18px; line-height: 1.5; }
    .empty-actions { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
    .btn-primary { display: inline-block; background: #2563eb; color: #fff; text-decoration: none; padding: 9px 18px; border-radius: 6px; font-size: 0.9rem; font-weight: 600; }
    .btn-primary:hover { background: #1d4ed8; }
    .btn-outline { display: inline-block; background: #fff; color: #374151; border: 1px solid #d1d5db; text-decoration: none; padding: 9px 18px; border-radius: 6px; font-size: 0.9rem; font-weight: 600; }
    .btn-outline:hover { background: #f3f4f6; }
</style>
@endpush

@section('content')
    <div class="container">
        <h1>Riwayat & Ringkasan Ulasan</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif

        <div class="stats">
            <div class="stat-card">
                <p class="stat-label">Rata-rata Rating</p>
                <p class="stat-value">{{ $averageRating }} / 5</p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Total Ulasan</p>
                <p class="stat-value">{{ $totalReviews }}</p>
            </div>
        </div>

        @forelse ($reviews as $review)
            <div class="review-card">
                <div class="review-header">
                    <strong>{{ $review->user->name ?? 'Pelanggan' }}</strong>
                    <span class="stars">{{ str_repeat('★', $review->rating) }}</span>
                </div>
                <p class="meta">
                    Layanan: {{ $review->service->name ?? '-' }} • {{ $review->created_at->format('d M Y') }}
                </p>
                <p class="comment">{{ $review->comment ?: 'Tidak ada komentar.' }}</p>
            </div>
        @empty
            <div class="empty-state">
                <p class="empty-title">Belum ada ulasan</p>
                <p class="empty-desc">
                    Ulasan hanya dapat diberikan oleh pelanggan yang telah menyelesaikan pesanan (booking).<br>
                    Pesan layanan sekarang dan bagikan pengalaman Anda!
                </p>
                <div class="empty-actions">
                    @guest
                        <a href="{{ route('login') }}" class="btn-primary">Masuk untuk Booking</a>
                    @else
                        <a href="{{ route('bookings.index') }}" class="btn-primary">Lihat Booking Saya</a>
                    @endguest
                    <a href="{{ route('catalog.index') }}" class="btn-outline">Lihat Katalog</a>
                </div>
            </div>
        @endforelse

        <div style="margin-top: 20px;">
            {{ $reviews->links() }}
        </div>
    </div>
@endsection
