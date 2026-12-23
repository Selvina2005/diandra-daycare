@extends('layouts.admin')

@section('title', 'Data Anak')

@section('content')
    <div class="space-y-5">
        <div>
            <h1 class="text-2xl font-bold text-[#0F1D32]">Data Anak</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola informasi anak yang telah terdaftar.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-3xl border-2 border-[#1D63C1] bg-white p-6 sm:p-8 shadow-sm space-y-6">
            <form action="{{ route('admin.anak.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari berdasarkan nama anak"
                    class="w-full sm:w-72 rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-[#0F1D32] placeholder:text-slate-400 focus:border-[#1D63C1] focus:outline-none"
                >
                <button
                    type="submit"
                    class="rounded-xl bg-[#1D63C1] hover:bg-[#164E9B] text-white text-sm font-semibold px-5 py-2.5 transition"
                >
                    Cari
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('admin.anak.index') }}"
                        class="rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-medium px-4 py-2.5 transition"
                    >
                        Reset
                    </a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#1D63C1] text-white">
                            <th class="py-3.5 px-5 font-semibold rounded-l-xl">Nama Anak</th>
                            <th class="py-3.5 px-5 font-semibold">Tanggal Lahir</th>
                            <th class="py-3.5 px-5 font-semibold">Jenis Kelamin</th>
                            <th class="py-3.5 px-5 font-semibold text-center">Status</th>
                            <th class="py-3.5 px-5 font-semibold text-center rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($anakList as $anak)
                            @php
                                $badgeClass = match ($anak->status_anak) {
                                    'Aktif'    => 'bg-[#1D63C1] text-white',
                                    'Nonaktif' => 'bg-[#F59E0B] text-white',
                                    'Lulus'    => 'bg-[#EF4444] text-white',
                                    default    => 'bg-slate-500 text-white',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-4 px-5 font-semibold text-[#0F1D32]">{{ $anak->nama_anak }}</td>
                                <td class="py-4 px-5 text-slate-600">
                                    {{ $anak->tanggal_lahir ? \Illuminate\Support\Carbon::parse($anak->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                                </td>
                                <td class="py-4 px-5 text-slate-600">{{ $anak->jenis_kelamin ?? '-' }}</td>
                                <td class="py-4 px-5 text-center">
                                    <span class="inline-block rounded-full px-4 py-1 text-xs font-semibold {{ $badgeClass }}">
                                        {{ $anak->status_anak ?? 'Aktif' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <a
                                        href="{{ route('admin.anak.show', $anak->id_anak) }}"
                                        class="inline-block rounded-lg bg-[#E8F1FD] hover:bg-[#D5E6FC] text-[#1D63C1] text-xs font-semibold px-4 py-1.5 transition"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 px-5 text-center text-slate-500">
                                    Data anak tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500 pt-1">
                <div>
                    Menampilkan {{ $anakList->total() }} data &bull; Halaman {{ $anakList->currentPage() }}
                </div>
                <div>
                    {{ $anakList->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection