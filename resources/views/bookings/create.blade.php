@extends('layouts.app')

@section('title', 'Form Pemesanan Jasa')

@push('styles')
<style>
    .card {
        background: #ffffff;
        width: 100%;
        max-width: 560px;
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
    h1 {
        font-size: 22px;
        color: #1f2937;
        margin: 0 0 20px 0;
        text-align: center;
    }
    .alert-warning {
        background-color: #fef3c7;
        color: #92400e;
        padding: 12px 14px;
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
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }
    input[type="text"],
    input[type="date"],
    input[type="time"],
    select,
    textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        color: #111827;
        background-color: #ffffff;
    }
    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    textarea {
        resize: vertical;
        min-height: 84px;
    }
    .price-preview {
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        color: #374151;
    }
    .price-preview strong {
        font-size: 16px;
        color: #1f2937;
    }
    .helper {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }
    button[type="submit"] {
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
    button[type="submit"]:hover {
        background-color: #1d4ed8;
    }
    button[type="submit"]:disabled {
        background-color: #9ca3af;
        cursor: not-allowed;
    }
    @media (max-width: 520px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="card">
        <a href="{{ route('bookings.index') }}" class="back-link">&larr; Kembali ke Daftar Booking</a>
        <h1>Form Pemesanan Jasa</h1>

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if (! $hasServicesTable)
            <div class="alert-warning">
                Tabel <strong>services</strong> belum tersedia di database ini. Form booking akan aktif setelah branch <strong>fitur/katalog-layanan</strong> digabung dan migrasi dijalankan.
            </div>
        @elseif ($services->isEmpty())
            <div class="alert-warning">
                Belum ada layanan di katalog. Silakan tambahkan data pada tabel <strong>services</strong> terlebih dahulu sebelum membuat booking.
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

        @php
            $canSubmit = $hasServicesTable && $services->isNotEmpty();
        @endphp

        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="service_id">Pilih Layanan</label>
                <select id="service_id" name="service_id" required {{ $canSubmit ? '' : 'disabled' }}>
                    <option value="">-- Pilih layanan --</option>
                    @foreach ($services as $service)
                        <option
                            value="{{ $service->id }}"
                            data-price="{{ (int) $service->price }}"
                            data-duration="{{ $service->estimated_duration ?? '' }}"
                            {{ (string) old('service_id') === (string) $service->id ? 'selected' : '' }}
                        >
                            {{ $service->name }} - Rp {{ number_format((int) $service->price, 0, ',', '.') }}{{ $service->estimated_duration ? ' (' . $service->estimated_duration . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <div class="helper" id="duration-info"></div>
            </div>

            <div class="form-group">
                <label for="customer_name">Nama Pemesan</label>
                <input
                    type="text"
                    id="customer_name"
                    name="customer_name"
                    value="{{ old('customer_name') }}"
                    placeholder="Masukkan nama lengkap Anda"
                    required
                >
            </div>

            <div class="form-group">
                <label for="customer_phone">Nomor HP / WhatsApp</label>
                <input
                    type="text"
                    id="customer_phone"
                    name="customer_phone"
                    value="{{ old('customer_phone') }}"
                    placeholder="Contoh: 081234567890"
                    required
                >
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="booking_date">Tanggal Booking</label>
                    <input
                        type="date"
                        id="booking_date"
                        name="booking_date"
                        value="{{ old('booking_date', now()->toDateString()) }}"
                        min="{{ now()->toDateString() }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="booking_time">Jam Booking (Opsional)</label>
                    <input
                        type="time"
                        id="booking_time"
                        name="booking_time"
                        value="{{ old('booking_time') }}"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Catatan Tambahan (Opsional)</label>
                <textarea
                    id="notes"
                    name="notes"
                    placeholder="Contoh: Permintaan khusus atau detail lokasi pengerjaan"
                >{{ old('notes') }}</textarea>
            </div>

            <div class="price-preview">
                <span>Estimasi Total Harga</span>
                <strong id="price-preview-value">Rp 0</strong>
            </div>

            <button type="submit" {{ $canSubmit ? '' : 'disabled' }}>
                Buat Pemesanan
            </button>
        </form>
    </div>

    <script>
        (function () {
            const select = document.getElementById('service_id');
            const priceEl = document.getElementById('price-preview-value');
            const durationEl = document.getElementById('duration-info');

            function updatePreview() {
                const selected = select.options[select.selectedIndex];
                const rawPrice = selected ? selected.getAttribute('data-price') : null;
                const duration = selected ? selected.getAttribute('data-duration') : '';

                if (rawPrice !== null && rawPrice !== '') {
                    const formatted = new Intl.NumberFormat('id-ID').format(parseInt(rawPrice, 10));
                    priceEl.textContent = 'Rp ' + formatted;
                } else {
                    priceEl.textContent = 'Rp 0';
                }

                durationEl.textContent = duration ? 'Estimasi durasi: ' + duration : '';
            }

            select.addEventListener('change', updatePreview);
            updatePreview();
        })();
    </script>
@endsection
