<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_orangtua'  => ['required', 'string', 'regex:/^[a-zA-Z\s\.\']+$/', 'max:100'],
            'no_telpon'      => ['required', 'numeric', 'digits_between:10,13'],
            'alamat'         => ['required', 'string', 'max:500'],

            'nama_anak'      => ['required', 'string', 'regex:/^[a-zA-Z\s\.\']+$/', 'max:100'],
            'tanggal_lahir'  => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin'  => ['nullable', 'in:Laki-laki,Perempuan'],
            'kelompok_kelas' => ['required', 'string'],
            'paket_layanan'  => ['required', 'string'],

            'berkas_kk'      => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'berkas_akta'    => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'                      => 'Kolom :attribute wajib diisi.',
            'nama_orangtua.regex'           => 'Nama orang tua/wali hanya boleh berisi huruf.',
            'nama_anak.regex'               => 'Nama lengkap anak hanya boleh berisi huruf.',
            'no_telpon.numeric'             => 'Nomor telepon/WhatsApp harus berupa angka.',
            'no_telpon.digits_between'      => 'Nomor telepon/WhatsApp harus terdiri dari 10 hingga 13 digit angka.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir anak tidak boleh melebihi tanggal hari ini.',
            'mimes'                         => 'Format berkas :attribute harus berupa .pdf, .jpg, atau .png.',
            'max'                           => 'Ukuran maksimal :attribute adalah 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_orangtua'  => 'Nama Lengkap Orang Tua / Wali',
            'no_telpon'      => 'Nomor Telepon / WhatsApp Aktif',
            'alamat'         => 'Alamat Lengkap Domisili',
            'nama_anak'      => 'Nama Lengkap Anak',
            'tanggal_lahir'  => 'Tanggal Lahir Anak',
            'jenis_kelamin'  => 'Jenis Kelamin',
            'kelompok_kelas' => 'Kelompok Kelas',
            'paket_layanan'  => 'Paket Layanan',
            'berkas_kk'      => 'Kartu Keluarga (KK)',
            'berkas_akta'    => 'Akta Kelahiran Anak',
        ];
    }
}