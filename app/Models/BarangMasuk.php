<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuks';

    protected $fillable = [
        'barang_id',
        'nama_barang',
        'jumlah_barang',
        'harga_persatuan',
        'sisa_jumlah',
    ];

    protected $casts = [
        'harga_persatuan' => 'decimal:2',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function fifoLogs(): HasMany
    {
        return $this->hasMany(PermintaanFifoLog::class, 'barang_masuk_id');
    }
}

