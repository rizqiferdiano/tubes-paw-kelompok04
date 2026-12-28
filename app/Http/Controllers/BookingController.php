<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ShopProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $requestedStatus = $request->query('status');
        $activeStatus = is_string($requestedStatus) && in_array($requestedStatus, Booking::ALL_STATUSES, true)
            ? $requestedStatus
            : null;

        $bookings = Booking::query()
            ->when($activeStatus !== null, fn ($query) => $query->where('status', $activeStatus))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $serviceNames = collect();
        if ($bookings->isNotEmpty() && Schema::hasTable('services')) {
            $serviceIds = $bookings->getCollection()
                ->pluck('service_id')
                ->unique()
                ->values();

            $serviceNames = DB::table('services')
                ->whereIn('id', $serviceIds)
                ->pluck('name', 'id');
        }

        $statusCounts = Booking::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalCount = (int) $statusCounts->sum();

        return view('bookings.index', compact(
            'bookings',
            'serviceNames',
            'activeStatus',
            'statusCounts',
            'totalCount'
        ));
    }

    public function create(): View
    {
        $hasServicesTable = Schema::hasTable('services');

        $services = $hasServicesTable
            ? DB::table('services')
                ->select('id', 'name', 'price', 'estimated_duration')
                ->orderBy('name')
                ->get()
            : collect();

        return view('bookings.create', compact('hasServicesTable', 'services'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('services')) {
            return back()
                ->withInput()
                ->with('error', 'Tabel layanan (services) belum tersedia. Silakan gabungkan branch fitur/katalog-layanan terlebih dahulu.');
        }

        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'service_id.required' => 'Silakan pilih layanan terlebih dahulu.',
            'service_id.exists' => 'Layanan yang dipilih tidak ditemukan.',
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'customer_phone.regex' => 'Format nomor HP/WhatsApp tidak valid.',
            'booking_date.required' => 'Tanggal booking wajib diisi.',
            'booking_date.date' => 'Format tanggal booking tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh sebelum hari ini.',
            'booking_time.date_format' => 'Format jam booking harus HH:MM.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $service = DB::table('services')
            ->select('id', 'price')
            ->where('id', $validated['service_id'])
            ->first();

        if ($service === null) {
            return back()
                ->withInput()
                ->withErrors(['service_id' => 'Layanan yang dipilih tidak ditemukan.']);
        }

        $booking = Booking::create([
            'user_id' => $request->user()?->id,
            'service_id' => (int) $service->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'total_price' => (int) $service->price,
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pemesanan berhasil dibuat! Silakan lanjutkan konfirmasi melalui WhatsApp.');
    }

    public function show(Booking $booking): View
    {
        $service = Schema::hasTable('services')
            ? DB::table('services')
                ->select('id', 'name', 'description', 'price', 'estimated_duration')
                ->where('id', $booking->service_id)
                ->first()
            : null;

        $shopProfile = ShopProfile::first();
        $whatsappUrl = $booking->buildWhatsappUrl($shopProfile, $service?->name);
        $whatsappNumber = Booking::formatWhatsappNumber($shopProfile?->phone);
        $nextStatus = $booking->nextProgressStatus();

        return view('bookings.show', compact(
            'booking',
            'service',
            'shopProfile',
            'whatsappUrl',
            'whatsappNumber',
            'nextStatus'
        ));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Booking::ALL_STATUSES)],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        $newStatus = $validated['status'];

        if (! $booking->canTransitionTo($newStatus)) {
            return back()->with(
                'error',
                'Status tidak dapat diubah dari "' . $booking->status_label . '" ke "' . Booking::labelFor($newStatus) . '".'
            );
        }

        $booking->update(['status' => $newStatus]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Status booking berhasil diperbarui menjadi "' . Booking::labelFor($newStatus) . '".');
    }
}
