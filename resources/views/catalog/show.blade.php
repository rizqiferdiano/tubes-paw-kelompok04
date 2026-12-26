<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary mb-4">&larr; Kembali ke Katalog</a>

    <div class="card shadow-sm border-0 mb-4">
        <div class="row g-0">
            <div class="col-md-5">
                @if ($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" class="img-fluid rounded-start h-100 w-100" alt="{{ $service->name }}" style="object-fit: cover; min-height: 280px;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100" style="min-height: 280px;">
                        <span>Tidak ada foto</span>
                    </div>
                @endif
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <span class="badge bg-info text-dark mb-2">{{ $service->category->name }}</span>
                    <h2 class="fw-bold">{{ $service->name }}</h2>
                    <p class="text-warning fw-semibold mb-2">
                        ★ {{ number_format($service->reviews->avg('rating') ?? 0, 1) }} / 5.0
                        <span class="text-muted fw-normal">({{ $service->reviews->count() }} ulasan)</span>
                    </p>
                    <h3 class="text-primary fw-bold mb-3">Rp {{ number_format($service->price, 0, ',', '.') }}</h3>
                    <p class="mb-2"><strong>Estimasi Pengerjaan:</strong> {{ $service->estimated_duration ?? '-' }}</p>
                    <p class="text-muted">{{ $service->description ?? 'Tidak ada deskripsi tambahan.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Ulasan Pelanggan</h5>
        </div>
        <div class="card-body">
            @forelse ($service->reviews as $review)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $review->user->name ?? 'Pelanggan' }}</strong>
                        <span class="text-warning">★ {{ $review->rating }}/5</span>
                    </div>
                    <p class="mb-1 text-muted">{{ $review->comment }}</p>
                    <small class="text-secondary">{{ $review->created_at?->format('d M Y') }}</small>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada ulasan untuk layanan ini.</p>
            @endforelse
        </div>
    </div>
</div>
</body>
</html>
