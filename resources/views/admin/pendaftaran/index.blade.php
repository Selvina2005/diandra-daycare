@extends('layouts.admin')

@section('title', 'Data Pendaftaran')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F1D32]">Data Pendaftaran</h1>
        <p class="text-sm text-slate-500">Periksa dan tentukan status pendaftaran anak.</p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-2xl bg-white p-6 shadow-sm border-t-4 border-[#1D63C1] border-x border-b border-slate-100 space-y-5">
        <form action="{{ route('admin.pendaftaran.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari berdasarkan nama anak / orang tua"
                class="w-full sm:w-72 rounded-lg border border-slate-300 px-4 py-2 text-sm focus:outline-none focus:border-[#1D63C1]"
            >
            <button
                type="submit"
                class="rounded-lg bg-[#1D63C1] hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 transition"
            >
                Cari
            </button>
            @if($search)
                <a
                    href="{{ route('admin.pendaftaran.index') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50"
                >
                    Reset
                </a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-[#1D63C1] text-white">
                        <th class="px-4 py-3 rounded-l-xl font-semibold">Nama Anak</th>
                        <th class="px-4 py-3 font-semibold">Nama Orang Tua</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Daftar</th>
                        <th class="px-4 py-3 font-semibold text-center">Status</th>
                        <th class="px-4 py-3 rounded-r-xl font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pendaftaran as $item)
                        <tr>
                            <td class="px-4 py-3.5 font-semibold text-[#0F1D32]">{{ $item->nama_anak }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $item->nama_orangtua }}</td>
                            @php
    $tanggal = $item->tanggal_daftar ?? $item->created_at ?? null;
@endphp
<td class="px-4 py-3.5 text-slate-500">
    {{ $tanggal ? \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y') : '-' }}
</td>

                            <td class="px-4 py-3.5 text-center">
                                @php $status = $item->status_pendaftaran ?? 'Menunggu'; @endphp
                                <span class="inline-flex rounded-full px-3.5 py-1 text-xs font-semibold text-white
                                    {{ $status === 'Diterima' ? 'bg-[#16A34A]' : ($status === 'Ditolak' ? 'bg-[#C81E3A]' : 'bg-[#F59E0B]') }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <a
                                    href="{{ route('admin.pendaftaran.show', $item->id_pendaftaran) }}"
                                    class="inline-flex rounded-full bg-[#E8F1FD] hover:bg-blue-100 text-[#1D63C1] text-xs font-semibold px-4 py-1.5 transition"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                Data pendaftaran tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-2 text-xs text-slate-500">
            <div>
                Menampilkan {{ $pendaftaran->count() }} data • Halaman {{ $pendaftaran->currentPage() }}
            </div>
            <div>
                {{ $pendaftaran->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
