<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';
    public $timestamps = false;

    protected $fillable = [
        'id_anak',
        'no_invoice',
        'jenis_tagihan',
        'periode_awal',
        'periode_akhir',
        'jumlah_tagihan',
        'status_tagihan',
    ];

    protected $casts = [
        'periode_awal' => 'date',
        'periode_akhir' => 'date',
        'jumlah_tagihan' => 'decimal:2',
    ];

    public static function generateNoInvoice(): string
    {
        do {
            $kode = 'INV-' . now()->format('Ym') . '-' . strtoupper(Str::random(4));
        } while (self::where('no_invoice', $kode)->exists());

        return $kode;
    }

    public static function getJenisTagihanOptions(): array
    {
        return [
            'Pendaftaran & Bulan Pertama',
            'SPP Bulanan',
            'Paket Harian',
            'Paket Mingguan',
            'Biaya Lainnya',
        ];
    }
}
