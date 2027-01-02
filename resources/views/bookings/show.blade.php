@extends('layouts.app')

@section('title', 'Detail Booking #' . $booking->id)

@push('styles')
<style>
    .card {
        background: #ffffff;
        width: 100%;
        max-width: 760px;
        padding: 28px 32px;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }
    .back-link {
        display: inline-block;
        margin-bottom: 12px;
        font-size: 13px;
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
    }
    .back-link:hover {
        text-decoration: underline;
    }
    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    h1 {
        font-size: 22px;
        color: #1f2937;
        margin: 0;
    }
    h2 {
        font-size: 16px;
        color: #1f2937;
        margin: 0 0 12px 0;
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
    .alert-warning {
        background-color: #fef3c7;
        color: #92400e;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 14px;
    }
    .alert-warning a {
        color: #92400e;
        font-weight: 600;
    }
    .badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
    }
    .badge-menunggu { background-color: #fef3c7; color: #92400e; }
    .badge-dikonfirmasi { background-color: #dbeafe; color: #1e40af; }
    .badge-diproses { background-color: #e0e7ff; color: #3730a3; }
    .badge-selesai { background-color: #dcfce7; color: #166534; }
    .badge-dibatalkan { background-color: #fee2e2; color: #991b1b; }

    .section {
        border-top: 1px solid #e5e7eb;
        padding-top: 20px;
        margin-top: 20px;
    }
    .stepper {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin: 12px 0 8px 0;
    }
    .step {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 10px 8px;
        text-align: center;
        background-color: #f9fafb;
        color: #6b7280;
        font-size: 12px;
    }
    .step .step-num {
        display: inline-flex;
        width: 24px;
        height: 24px;
        border-radius: 999px;
        align-items: center;
        justify-content: center;
        background-color: #e5e7eb;
        color: #4b5563;
        font-weight: 700;
        margin-bottom: 6px;
        font-size: 12px;
    }
    .step.done {
        border-color: #86efac;
        background-color: #f0fdf4;
        color: #166534;
    }
    .step.done .step-num {
        background-color: #16a34a;
        color: #ffffff;
    }
    .step.current {
        border-color: #2563eb;
        background-color: #eff6ff;
        color: #1e40af;
        font-weight: 600;
    }
    .step.current .step-num {
        background-color: #2563eb;
        color: #ffffff;
    }
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 20px;
    }
    .detail-item {
        font-size: 14px;
    }
    .detail-item.full {
        grid-column: 1 / -1;
    }
    .detail-label {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 3px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .detail-value {
        color: #111827;
        font-weight: 500;
        white-space: pre-line;
    }
    .price-value {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
    }
    .action-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }
    .btn {
        display: inline-block;
        padding: 10px 18px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-primary {
        background-color: #2563eb;
        color: #ffffff;
    }
    .btn-primary:hover {
        background-color: #1d4ed8;
    }
    .btn-danger {
        background-color: #dc2626;
        color: #ffffff;
    }
    .btn-danger:hover {
        background-color: #b91c1c;
    }
    .btn-whatsapp {
        background-color: #16a34a;
        color: #ffffff;
        padding: 12px 20px;
        font-size: 15px;
    }
    .btn-whatsapp:hover {
        background-color: #15803d;
    }
    .helper {
        font-size: 13px;
        color: #6b7280;
        margin-top: 8px;
    }
    @media (max-width: 600px) {
        .stepper {
            grid-template-columns: 1fr 1fr;
        }
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="card">
        <a href="{{ route('bookings.index') }}" class="back-link">&larr; Kembali ke Daftar Booking</a>

        <div class="header-row">
            <h1>Detail Booking #{{ $booking->id }}</h1>
            <span class="badge badge-{{ $booking->status }}">
                {{ $booking->status_label }}
            </span>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div>
            <h2>Progres Pesanan</h2>
            @if ($booking->isCancelled())
                <div class="alert-error">
                    Booking ini telah <strong>dibatalkan</strong>. Status tidak dapat diubah kembali.
                </div>
            @else
                @php
                    $currentIndex = $booking->progressStepIndex();
                @endphp
                <div class="stepper">
                    @foreach (\App\Models\Booking::PROGRESS_STATUSES as $idx => $status)
                        @php
                            $stepClass = '';
                            if ($idx < $currentIndex) {
                                $stepClass = 'done';
                            } elseif ($idx === $currentIndex) {
                                $stepClass = $status === \App\Models\Booking::STATUS_SELESAI ? 'done' : 'current';
                            }
                        @endphp
                        <div class="step {{ $stepClass }}">
                            <div class="step-num">{{ $idx + 1 }}</div>
                            <div>{{ \App\Models\Booking::labelFor($status) }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="section">
            <h2>Informasi Pemesanan</h2>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Layanan</div>
                    <div class="detail-value">
                        {{ $service->name ?? 'Layanan #' . $booking->service_id }}
                        @if (! empty($service?->estimated_duration))
                            ({{ $service->estimated_duration }})
                        @endif
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Total Harga</div>
                    <div class="detail-value price-value">{{ $booking->formatted_total_price }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Nama Pemesan</div>
                    <div class="detail-value">{{ $booking->customer_name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">No. HP / WhatsApp Pemesan</div>
                    <div class="detail-value">{{ $booking->customer_phone }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tanggal Booking</div>
                    <div class="detail-value">{{ $booking->booking_date?->format('d/m/Y') ?? '-' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Jam Booking</div>
                    <div class="detail-value">{{ $booking->formatted_time }}</div>
                </div>
                <div class="detail-item full">
                    <div class="detail-label">Catatan</div>
                    <div class="detail-value">{{ $booking->notes ?: '-' }}</div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Checkout Manual via WhatsApp</h2>
            @if ($whatsappUrl)
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                    Lanjut ke WhatsApp
                </a>
                <div class="helper">
                    Pesan akan diarahkan ke nomor <strong>{{ $shopProfile?->name ?: 'UMKM' }}</strong> (+{{ $whatsappNumber }}) sesuai data pada Profil UMKM.
                </div>
            @else
                <div class="alert-warning">
                    Nomor WhatsApp toko belum diatur atau tidak valid di Profil UMKM.
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('shop-profile.edit') }}">Lengkapi di sini</a> agar tombol checkout WhatsApp aktif.
                    @else
                        Silakan hubungi admin untuk informasi lebih lanjut.
                    @endif
                </div>
            @endif
        </div>

        <div class="section">
            <h2>Ubah Status Booking</h2>
            @if ($booking->isFinal())
                <div class="helper">
                    Booking berada pada status akhir (<strong>{{ $booking->status_label }}</strong>) dan tidak dapat diubah lagi.
                </div>
            @else
                <div class="action-row">
                    {{-- Tombol konfirmasi / ubah progres hanya tampil untuk Owner (Admin) --}}
                    @if (auth()->check() && auth()->user()->role === 'admin' && $nextStatus !== null)
                        <form action="{{ route('bookings.update-status', $booking) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $nextStatus }}">
                            <button type="submit" class="btn btn-primary">
                                Lanjutkan ke: {{ \App\Models\Booking::labelFor($nextStatus) }}
                            </button>
                        </form>
                    @endif

                    @if ($booking->canTransitionTo(\App\Models\Booking::STATUS_DIBATALKAN))
                        <form
                            action="{{ route('bookings.update-status', $booking) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin membatalkan booking ini?');"
                        >
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_DIBATALKAN }}">
                            <button type="submit" class="btn btn-danger">
                                Batalkan Booking
                            </button>
                        </form>
                    @endif
                </div>

                @if (!auth()->check() || auth()->user()->role !== 'admin')
                    <div class="helper">
                        Menunggu konfirmasi dari Owner. Anda dapat membatalkan pesanan selama status belum selesai.
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
