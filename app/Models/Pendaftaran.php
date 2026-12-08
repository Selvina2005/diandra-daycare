<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = [
        'id_user',
        'no_registrasi',
        'nama_orangtua',
        'no_telpon',
        'alamat',
        'nama_anak',
        'tanggal_lahir',
        'jenis_kelamin',
        'kelompok_kelas',
        'paket_layanan',
        'berkas_kk',
        'berkas_akta',
        'tanggal_daftar',
        'status_pendaftaran',
    ];

    public static function getLayanan(): array
    {
        return [
            'kelompok_kelas' => [
                'Baby (3–24 bulan)',
                'Toddler (2–4 tahun)',
                'Pre-School (4–6 tahun)',
            ],
            'paket_layanan' => [
                'Paket Harian (Full Day)',
                'Paket Mingguan',
                'Paket Bulanan Regular',
                'Paket Bulanan Full Care',
            ],
        ];
    }

    public static function generateNoRegistrasi(): string
    {
        return 'REG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
    }

    public static function simpanPendaftaran(array $data): self
    {
        return self::create($data);
    }
}