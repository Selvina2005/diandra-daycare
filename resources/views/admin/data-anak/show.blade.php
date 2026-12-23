@extends('layouts.admin')

@section('title', 'Detail Data Anak')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-[#0F1D32]">Detail Data Anak</h1>
                <p class="text-sm text-slate-500 mt-0.5">Informasi lengkap anak terdaftar.</p>
            </div>
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('admin.anak.index') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Kembali
                </a>
                <a
                    href="{{ route('admin.anak.edit', $anak->id_anak) }}"
                    class="rounded-xl bg-[#F59E0B] hover:bg-amber-600 px-4 py-2 text-sm font-semibold text-white"
                >
                    Ubah Data
                </a>
                <button
                    type="button"
                    id="btn-open-delete"
                    class="rounded-xl bg-[#EF4444] hover:bg-red-600 px-4 py-2 text-sm font-semibold text-white"
                >
                    Hapus
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-3xl border-2 border-[#1D63C1] bg-white p-6 sm:p-8 shadow-sm">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div>
                    <dt class="text-slate-500">Nama Anak</dt>
                    <dd class="font-semibold text-[#0F1D32] mt-1">{{ $anak->nama_anak }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Tanggal Lahir</dt>
                    <dd class="font-semibold text-[#0F1D32] mt-1">
                        {{ $anak->tanggal_lahir ? \Illuminate\Support\Carbon::parse($anak->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-slate-500">Jenis Kelamin</dt>
                    <dd class="font-semibold text-[#0F1D32] mt-1">{{ $anak->jenis_kelamin ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status Anak</dt>
                    <dd class="font-semibold text-[#0F1D32] mt-1">{{ $anak->status_anak ?? 'Aktif' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Kelompok Kelas</dt>
                    <dd class="font-semibold text-[#0F1D32] mt-1">{{ $anak->kelompok_kelas ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Paket Layanan</dt>
                    <dd class="font-semibold text-[#0F1D32] mt-1">{{ $anak->paket_layanan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">ID Pendaftaran</dt>
                    <dd class="font-semibold text-[#0F1D32] mt-1">{{ $anak->id_pendaftaran ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div id="delete-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-lg space-y-4">
                <h2 class="text-lg font-bold text-[#0F1D32]">Konfirmasi Hapus Data</h2>
                <p class="text-sm text-slate-600">
                    Apakah Anda yakin ingin menghapus data anak <span class="font-semibold">{{ $anak->nama_anak }}</span>?
                </p>
                <div class="flex justify-end gap-2 pt-2">
                    <button
                        type="button"
                        id="btn-cancel-delete"
                        class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Batal
                    </button>
                    <form action="{{ route('admin.anak.destroy', $anak->id_anak) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="rounded-xl bg-[#EF4444] hover:bg-red-600 px-4 py-2 text-sm font-semibold text-white"
                        >
                            Konfirmasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const deleteModal = document.getElementById('delete-modal');
        document.getElementById('btn-open-delete')?.addEventListener('click', () => deleteModal?.classList.remove('hidden'));
        document.getElementById('btn-cancel-delete')?.addEventListener('click', () => deleteModal?.classList.add('hidden'));
    </script>
@endsection