<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permintaan extends Model
{
    use HasFactory;

    public const ATASAN_APPROVAL_THRESHOLD = 49;
    public const UNIT_MONTHLY_QUOTA = 200;

    public const ATASAN_REASON_NONE = 'none';
    public const ATASAN_REASON_JUMLAH = 'jumlah';
    public const ATASAN_REASON_KUOTA = 'kuota';
    public const ATASAN_REASON_JUMLAH_DAN_KUOTA = 'jumlah_dan_kuota';

    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_READY_PICKUP = 'ready_pickup';

    protected $fillable = [
        'user_id',
        'barang_id',
        'jumlah',
        'keperluan',
        'status',
        'requires_atasan_approval',
        'atasan_approval_reason',
    ];

    protected $casts = [
        'status' => 'string',
        'requires_atasan_approval' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function fifoLogs(): HasMany
    {
        return $this->hasMany(PermintaanFifoLog::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Verifikasi',
            self::STATUS_VERIFIED => $this->needsAtasanApproval()
                ? 'Menunggu Persetujuan Pimpinan'
                : 'Menunggu Persetujuan Admin',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_READY_PICKUP => 'Siap Diambil',
            default => 'Tidak Diketahui',
        };
    }

    public function needsAtasanApproval(): bool
    {
        if ((bool) $this->requires_atasan_approval) {
            return true;
        }

        return (int) $this->jumlah > self::ATASAN_APPROVAL_THRESHOLD;
    }

    public function getAtasanApprovalReasonLabelAttribute(): string
    {
        return match ($this->atasan_approval_reason) {
            self::ATASAN_REASON_JUMLAH => 'Jumlah melebihi batas',
            self::ATASAN_REASON_KUOTA => 'Melebihi kuota bulanan unit',
            self::ATASAN_REASON_JUMLAH_DAN_KUOTA => 'Jumlah melebihi batas dan kuota bulanan unit',
            default => '-',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING, self::STATUS_VERIFIED => 'bg-warning',
            self::STATUS_APPROVED => 'bg-success',
            self::STATUS_REJECTED => 'bg-danger',
            self::STATUS_READY_PICKUP => 'bg-info',
            default => 'bg-secondary',
        };
    }
}

