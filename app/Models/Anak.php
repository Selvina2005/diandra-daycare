<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anak extends Model
{
    protected $table = 'anak';
    protected $primaryKey = 'id_anak';
    public $timestamps = false;

    protected $fillable = [
        'id_pendaftaran',
        'nama_anak',
        'tanggal_lahir',
        'jenis_kelamin',
        'kelompok_kelas',
        'paket_layanan',
        'status_anak',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'id_anak', 'id_anak');
    }
}