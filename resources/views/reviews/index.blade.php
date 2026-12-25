<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat & Ringkasan Ulasan</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #fff; color: #111; margin: 0; padding: 32px 16px; }
        .container { max-width: 760px; margin: 0 auto; }
        h1 { font-size: 1.5rem; margin-bottom: 20px; }
        .alert { padding: 12px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
        .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px; }
        .stat-card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; }
        .stat-label { color: #6b7280; font-size: 0.85rem; margin: 0 0 4px; }
        .stat-value { font-size: 1.5rem; font-weight: 700; margin: 0; }
        .review-card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-bottom: 12px; }
        .review-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
        .stars { color: #eab308; }
        .meta { color: #6b7280; font-size: 0.8rem; margin: 0 0 8px; }
        .comment { color: #374151; margin: 0; font-size: 0.95rem; }
        .empty { color: #6b7280; font-size: 0.95rem; }
    </style>
</head>
<body>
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
            <p class="empty">Belum ada ulasan.</p>
        @endforelse

        <div style="margin-top: 20px;">
            {{ $reviews->links() }}
        </div>
    </div>
</body>
</html>
