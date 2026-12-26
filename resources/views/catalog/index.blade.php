<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Layanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Katalog Layanan</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">Kelola Kategori</a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-primary btn-sm">Kelola Layanan</a>
        </div>
    </div>

    <form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Cari layanan..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-grid">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($services as $service)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    @if ($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}" class="card-img-top" alt="{{ $service->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span>Tidak ada foto</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-info text-dark align-self-start mb-2">{{ $service->category->name }}</span>
                        <h5 class="card-title fw-bold">{{ $service->name }}</h5>
                        <p class="card-text text-muted small mb-2">
                            Estimasi: {{ $service->estimated_duration ?? '-' }}
                        </p>
                        <p class="fw-bold text-primary fs-5 mb-2">
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                        </p>
                        <p class="small text-warning mb-3">
                            ★ {{ number_format($service->reviews->avg('rating') ?? 0, 1) }} ({{ $service->reviews->count() }} ulasan)
                        </p>
                        <a href="{{ route('catalog.show', $service->id) }}" class="btn btn-outline-primary mt-auto">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Belum ada layanan yang tersedia.</div>
            </div>
        @endforelse
    </div>
</div>
</body>
</html>
