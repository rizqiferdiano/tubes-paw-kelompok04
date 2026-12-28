<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const PROGRESS_STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIKONFIRMASI,
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
    ];

    public const ALL_STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIKONFIRMASI,
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
        self::STATUS_DIBATALKAN,
    ];

    public const STATUS_LABELS = [
        self::STATUS_MENUNGGU => 'Menunggu Konfirmasi',
        self::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
        self::STATUS_DIPROSES => 'Sedang Diproses',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    public const ALLOWED_TRANSITIONS = [
        self::STATUS_MENUNGGU => [self::STATUS_DIKONFIRMASI, self::STATUS_DIBATALKAN],
        self::STATUS_DIKONFIRMASI => [self::STATUS_DIPROSES, self::STATUS_DIBATALKAN],
        self::STATUS_DIPROSES => [self::STATUS_SELESAI, self::STATUS_DIBATALKAN],
        self::STATUS_SELESAI => [],
        self::STATUS_DIBATALKAN => [],
    ];

    protected $fillable = [
        'user_id',
        'service_id',
        'customer_name',
        'customer_phone',
        'booking_date',
        'booking_time',
        'notes',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public static function labelFor(string $status): string
    {
        return self::STATUS_LABELS[$status] ?? ucfirst($status);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::labelFor($this->status);
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getFormattedTimeAttribute(): string
    {
        return $this->booking_time ? substr((string) $this->booking_time, 0, 5) : '-';
    }

    /**
     * @return list<string>
     */
    public function allowedNextStatuses(): array
    {
        return self::ALLOWED_TRANSITIONS[$this->status] ?? [];
    }

    public function canTransitionTo(string $targetStatus): bool
    {
        return in_array($targetStatus, $this->allowedNextStatuses(), true);
    }

    public function nextProgressStatus(): ?string
    {
        foreach ($this->allowedNextStatuses() as $status) {
            if ($status !== self::STATUS_DIBATALKAN) {
                return $status;
            }
        }

        return null;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }

    public function isFinal(): bool
    {
        return $this->allowedNextStatuses() === [];
    }

    public function progressStepIndex(): int
    {
        $index = array_search($this->status, self::PROGRESS_STATUSES, true);

        return $index === false ? -1 : $index;
    }

    public static function formatWhatsappNumber(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return strlen($digits) >= 8 ? $digits : null;
    }

    public function buildWhatsappUrl(?ShopProfile $shopProfile = null, ?string $serviceName = null): ?string
    {
        $profile = $shopProfile ?? ShopProfile::first();
        $number = self::formatWhatsappNumber($profile?->phone);

        if ($number === null) {
            return null;
        }

        $shopName = $profile?->name ?: 'JasaKita';
        $serviceText = $serviceName ?: ('Layanan #' . $this->service_id);
        $dateText = $this->booking_date?->format('d/m/Y') ?? '-';
        $notesText = $this->notes !== null && trim($this->notes) !== '' ? trim($this->notes) : '-';

        $message = implode("\n", [
            "Halo {$shopName}, saya ingin melakukan pemesanan jasa:",
            '',
            "- Kode Booking: #{$this->id}",
            "- Layanan: {$serviceText}",
            "- Nama Pemesan: {$this->customer_name}",
            "- No. HP/WA: {$this->customer_phone}",
            "- Tanggal: {$dateText}",
            "- Jam: {$this->formatted_time}",
            "- Catatan: {$notesText}",
            "- Estimasi Harga: {$this->formatted_total_price}",
            "- Status: {$this->status_label}",
            '',
            'Mohon konfirmasi ketersediaan jadwal. Terima kasih!',
        ]);

        return "https://wa.me/{$number}?text=" . rawurlencode($message);
    }
}
