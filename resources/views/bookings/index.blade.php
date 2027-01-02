@extends('layouts.app')

@section('title', 'Daftar Booking')

@push('styles')
<style>
    .card {
        background: #ffffff;
        width: 100%;
        max-width: 960px;
        padding: 28px 32px;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }
    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    h1 {
        font-size: 22px;
        color: #1f2937;
        margin: 0;
    }
    .btn-primary {
        display: inline-block;
        padding: 10px 16px;
        background-color: #2563eb;
        color: #ffffff;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }
    .btn-primary:hover {
        background-color: #1d4ed8;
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
    .filter-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }
    .filter-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        background-color: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
    }
    .filter-tab:hover {
        background-color: #e5e7eb;
    }
    .filter-tab.active {
        background-color: #1f2937;
        color: #ffffff;
        border-color: #1f2937;
    }
    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    th, td {
        text-align: left;
        padding: 12px 10px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }
    th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        background-color: #f9fafb;
    }
    tr:last-child td {
        border-bottom: none;
    }
    .muted {
        color: #6b7280;
        font-size: 12px;
    }
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-menunggu {
        background-color: #fef3c7;
        color: #92400e;
    }
    .badge-dikonfirmasi {
        background-color: #dbeafe;
        color: #1e40af;
    }
    .badge-diproses {
        background-color: #e0e7ff;
        color: #3730a3;
    }
    .badge-selesai {
        background-color: #dcfce7;
        color: #166534;
    }
    .badge-dibatalkan {
        background-color: #fee2e2;
        color: #991b1b;
    }
    .btn-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
    }
    .btn-link:hover {
        text-decoration: underline;
    }
    .empty-state {
        text-align: center;
        padding: 36px 16px;
        color: #6b7280;
        font-size: 14px;
    }
    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: #4b5563;
    }
    .pagination-links {
        display: flex;
        gap: 8px;
    }
    .pagination-links a,
    .pagination-links span {
        padding: 6px 12px;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        text-decoration: none;
        color: #374151;
    }
    .pagination-links .disabled {
        color: #9ca3af;
        border-color: #e5e7eb;
    }
</style>
@endpush

@section('content')
    <div class="card">
        <div class="header-row">
            <h1>Daftar Booking Jasa</h1>
            <a href="{{ route('bookings.create') }}" class="btn-primary">+ Buat Booking</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="filter-tabs">
            <a href="{{ route('bookings.index') }}" class="filter-tab {{ $activeStatus === null ? 'active' : '' }}">
                Semua ({{ $totalCount }})
            </a>
            @foreach (\App\Models\Booking::ALL_STATUSES as $status)
                <a
                    href="{{ route('bookings.index', ['status' => $status]) }}"
                    class="filter-tab {{ $activeStatus === $status ? 'active' : '' }}"
                >
                    {{ \App\Models\Booking::labelFor($status) }} ({{ (int) ($statusCounts[$status] ?? 0) }})
                </a>
            @endforeach
        </div>

        @if ($bookings->isEmpty())
            <div class="empty-state">
                Belum ada data booking{{ $activeStatus ? ' dengan status "' . \App\Models\Booking::labelFor($activeStatus) . '"' : '' }}.
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemesan</th>
                            <th>Layanan</th>
                            <th>Jadwal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td><strong>#{{ $booking->id }}</strong></td>
                                <td>
                                    <div>{{ $booking->customer_name }}</div>
                                    <div class="muted">{{ $booking->customer_phone }}</div>
                                </td>
                                <td>{{ $serviceNames[$booking->service_id] ?? 'Layanan #' . $booking->service_id }}</td>
                                <td>
                                    <div>{{ $booking->booking_date?->format('d/m/Y') ?? '-' }}</div>
                                    <div class="muted">{{ $booking->formatted_time }}</div>
                                </td>
                                <td><strong>{{ $booking->formatted_total_price }}</strong></td>
                                <td>
                                    <span class="badge badge-{{ $booking->status }}">
                                        {{ $booking->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('bookings.show', $booking) }}" class="btn-link">Detail</a>
                                    @if ($booking->status === 'selesai')
                                    <br>
                                        <a href="{{ route('reviews.create', $booking->id) }}" class="btn-link" style="color: #059669;">Beri Ulasan</a>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                <div class="pagination">
                    <div>
                        Menampilkan {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} dari {{ $bookings->total() }} booking
                    </div>
                    <div class="pagination-links">
                        @if ($bookings->onFirstPage())
                            <span class="disabled">Sebelumnya</span>
                        @else
                            <a href="{{ $bookings->previousPageUrl() }}">Sebelumnya</a>
                        @endif

                        @if ($bookings->hasMorePages())
                            <a href="{{ $bookings->nextPageUrl() }}">Berikutnya</a>
                        @else
                            <span class="disabled">Berikutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
