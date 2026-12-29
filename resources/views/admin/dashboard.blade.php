@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $totalPendaftaran = \App\Models\Pendaftaran::count();
    $terbaru = \App\Models\Pendaftaran::orderByDesc('id_pendaftaran')
        ->take(5)
        ->get();
    $totalAnak = \Illuminate\Support\Facades\Schema::hasTable('anak')
        ? \Illuminate\Support\Facades\DB::table('anak')->count()
        : 0;
    $tagihanBelumLunas = \Illuminate\Support\Facades\Schema::hasTable('tagihan')
        ? \Illuminate\Support\Facades\DB::table('tagihan')->where('status_tagihan', '!=', 'Lunas')->count()
        : 0;

    $grafikLabels = [];
    $grafikLunas = [];
    $grafikMenunggu = [];
    $grafikBelumLunas = [];

    $ringkasanLunas = 0.0;
    $ringkasanMenunggu = 0.0;
    $ringkasanBelumLunas = 0.0;

    $hasTagihan = \Illuminate\Support\Facades\Schema::hasTable('tagihan');
    $hasPembayaran = \Illuminate\Support\Facades\Schema::hasTable('pembayaran');
    $hasWaktuBayar = $hasPembayaran && \Illuminate\Support\Facades\Schema::hasColumn('pembayaran', 'waktu_transaksi');
    $hasNominalBayar = $hasPembayaran && \Illuminate\Support\Facades\Schema::hasColumn('pembayaran', 'nominal_pembayaran');
    $hasJumlahTagihan = $hasTagihan && \Illuminate\Support\Facades\Schema::hasColumn('tagihan', 'jumlah_tagihan');

    if ($hasTagihan || $hasPembayaran) {
        for ($i = 5; $i >= 0; $i--) {
            $bulan = \Illuminate\Support\Carbon::now()->subMonths($i);
            $grafikLabels[] = $bulan->copy()->locale('id')->translatedFormat('M Y');

            $lunasBulan = 0.0;
            $menungguBulan = 0.0;
            $belumLunasBulan = 0.0;
            $tagihanAdaLunas = [];
            $tagihanAdaMenunggu = [];

            if ($hasPembayaran) {
                $selectCols = [
                    'pembayaran.id_tagihan',
                    'pembayaran.status_pembayaran',
                ];
                $selectCols[] = $hasNominalBayar
                    ? 'pembayaran.nominal_pembayaran'
                    : \Illuminate\Support\Facades\DB::raw('0 as nominal_pembayaran');
                $selectCols[] = $hasJumlahTagihan
                    ? 'tagihan.jumlah_tagihan'
                    : \Illuminate\Support\Facades\DB::raw('0 as jumlah_tagihan');

                $bayarQuery = \Illuminate\Support\Facades\DB::table('pembayaran')
                    ->leftJoin('tagihan', 'pembayaran.id_tagihan', '=', 'tagihan.id_tagihan');

                if ($hasWaktuBayar) {
                    $bayarQuery->where(function ($q) use ($bulan) {
                        $q->where(function ($q1) use ($bulan) {
                            $q1->whereNotNull('pembayaran.waktu_transaksi')
                                ->whereYear('pembayaran.waktu_transaksi', $bulan->year)
                                ->whereMonth('pembayaran.waktu_transaksi', $bulan->month);
                        })->orWhere(function ($q2) use ($bulan) {
                            $q2->whereNull('pembayaran.waktu_transaksi')
                                ->whereYear('tagihan.periode_awal', $bulan->year)
                                ->whereMonth('tagihan.periode_awal', $bulan->month);
                        });
                    });
                } elseif ($hasTagihan) {
                    $bayarQuery->whereYear('tagihan.periode_awal', $bulan->year)
                        ->whereMonth('tagihan.periode_awal', $bulan->month);
                }

                $rowsBayar = $bayarQuery->select($selectCols)->get();

                foreach ($rowsBayar as $row) {
                    $st = strtolower(trim((string) ($row->status_pembayaran ?? '')));
                    $nom = (float) ($row->nominal_pembayaran ?? 0);
                    if ($nom <= 0) {
                        $nom = (float) ($row->jumlah_tagihan ?? 0);
                    }

                    if (in_array($st, ['lunas', 'diterima', 'settlement', 'capture'], true)) {
                        $lunasBulan += $nom;
                        if (! empty($row->id_tagihan)) {
                            $tagihanAdaLunas[(int) $row->id_tagihan] = true;
                        }
                    } elseif (in_array($st, ['menunggu konfirmasi', 'menunggu_konfirmasi', 'menunggu', 'menunggu verifikasi', 'pending'], true)) {
                        if (empty($row->id_tagihan) || ! isset($tagihanAdaLunas[(int) $row->id_tagihan])) {
                            $menungguBulan += $nom;
                            if (! empty($row->id_tagihan)) {
                                $tagihanAdaMenunggu[(int) $row->id_tagihan] = true;
                            }
                        }
                    }
                }
            }

            if ($hasTagihan && $hasJumlahTagihan) {
                $rowsTagihan = \Illuminate\Support\Facades\DB::table('tagihan')
                    ->whereYear('periode_awal', $bulan->year)
                    ->whereMonth('periode_awal', $bulan->month)
                    ->select('id_tagihan', 'status_tagihan', 'jumlah_tagihan')
                    ->get();

                foreach ($rowsTagihan as $t) {
                    $idT = (int) $t->id_tagihan;
                    if (isset($tagihanAdaLunas[$idT])) {
                        continue;
                    }

                    $stT = strtolower(trim((string) ($t->status_tagihan ?? '')));
                    $nomT = (float) ($t->jumlah_tagihan ?? 0);

                    if ($stT === 'lunas') {
                        $lunasBulan += $nomT;
                        $tagihanAdaLunas[$idT] = true;
                    } elseif ($stT === 'menunggu verifikasi') {
                        if (! isset($tagihanAdaMenunggu[$idT])) {
                            $menungguBulan += $nomT;
                            $tagihanAdaMenunggu[$idT] = true;
                        }
                    } else {
                        $belumLunasBulan += $nomT;
                    }
                }
            }

            $grafikLunas[] = $lunasBulan;
            $grafikMenunggu[] = $menungguBulan;
            $grafikBelumLunas[] = $belumLunasBulan;

            $ringkasanLunas += $lunasBulan;
            $ringkasanMenunggu += $menungguBulan;
            $ringkasanBelumLunas += $belumLunasBulan;
        }
    }

    $totalSemua = $ringkasanLunas + $ringkasanMenunggu + $ringkasanBelumLunas;
    $persenLunas = $totalSemua > 0 ? round(($ringkasanLunas / $totalSemua) * 100) : 0;
@endphp


<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F1D32]">Dashboard</h1>
        <p class="text-sm text-slate-500">Ringkasan aktivitas pengelolaan daycare.</p>
    </div>

    {{-- 3 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-2xl bg-white p-5 shadow-sm border-t-4 border-[#EC4899] border-x border-b border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold">
                P
            </div>
            <div>
                <div class="text-xs text-slate-500">Pendaftaran masuk</div>
                <div class="text-2xl font-bold text-[#0F1D32]">{{ $totalPendaftaran }}</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border-t-4 border-[#1D63C1] border-x border-b border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 text-[#1D63C1] flex items-center justify-center font-bold">
                A
            </div>
            <div>
                <div class="text-xs text-slate-500">Anak terdaftar</div>
                <div class="text-2xl font-bold text-[#0F1D32]">{{ $totalAnak }}</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border-t-4 border-[#F59E0B] border-x border-b border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                T
            </div>
            <div>
                <div class="text-xs text-slate-500">Tagihan belum lunas</div>
                <div class="text-2xl font-bold text-[#0F1D32]">{{ $tagihanBelumLunas }}</div>
            </div>
        </div>
    </div>

    {{-- Grid Bawah: Pendaftaran Terbaru & Rekap Pembayaran --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <section class="xl:col-span-7 rounded-2xl bg-white p-6 shadow-sm border-t-4 border-[#1D63C1] border-x border-b border-slate-100">
            <div class="text-[11px] font-bold tracking-wider uppercase text-[#1D63C1]">Aktivitas Masuk</div>
            <h2 class="text-lg font-bold text-[#0F1D32] mb-4">Pendaftaran terbaru</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-[#1D63C1] text-white">
                            <th class="px-4 py-2.5 rounded-l-xl font-semibold">Nama anak</th>
                            <th class="px-4 py-2.5 font-semibold">Tanggal</th>
                            <th class="px-4 py-2.5 rounded-r-xl font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($terbaru as $item)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-[#0F1D32]">{{ $item->nama_anak }}</td>
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $item->tanggal_daftar ? \Illuminate\Support\Carbon::parse($item->tanggal_daftar)->translatedFormat('d F Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php $status = $item->status_pendaftaran ?? 'Menunggu'; @endphp
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold text-white
                                        {{ $status === 'Diterima' ? 'bg-[#16A34A]' : ($status === 'Ditolak' ? 'bg-[#C81E3A]' : 'bg-[#F59E0B]') }}">
                                        {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-slate-500">
                                    Belum ada data pendaftaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="xl:col-span-5 rounded-2xl bg-white p-6 shadow-sm border-t-4 border-[#15803D] border-x border-b border-slate-100 flex flex-col justify-between gap-4">
            <div class="space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="text-[11px] font-bold tracking-wider uppercase text-[#E11D48]">Grafik Keuangan</div>
                        <h2 class="text-lg font-bold text-[#0F1D32]">Rekap Pembayaran</h2>
                    </div>

                    <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-[11px] font-semibold">
                        <button type="button" id="btnModeBar"
                            class="rounded-md bg-white px-2.5 py-1 text-[#0F1D32] shadow-sm transition">
                            Batang
                        </button>
                        <button type="button" id="btnModeDoughnut"
                            class="rounded-md px-2.5 py-1 text-slate-500 hover:text-[#0F1D32] transition">
                            Donat
                        </button>
                    </div>
                </div>

                {{-- Ringkasan cepat --}}
                <div class="grid grid-cols-3 gap-2">
                    <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/70 px-3 py-2">
                        <div class="flex items-center justify-between text-[11px] font-medium text-emerald-700">
                            <span>Lunas</span>
                            <span>{{ $persenLunas }}%</span>
                        </div>
                        <div class="mt-0.5 text-xs font-bold text-emerald-950">
                            Rp {{ number_format($ringkasanLunas, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="rounded-xl border border-blue-200/80 bg-blue-50/70 px-3 py-2">
                        <div class="text-[11px] font-medium text-[#1D63C1]">Proses</div>
                        <div class="mt-0.5 text-xs font-bold text-slate-900">
                            Rp {{ number_format($ringkasanMenunggu, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="rounded-xl border border-amber-200/80 bg-amber-50/70 px-3 py-2">
                        <div class="text-[11px] font-medium text-amber-700">Belum Lunas</div>
                        <div class="mt-0.5 text-xs font-bold text-amber-950">
                            Rp {{ number_format($ringkasanBelumLunas, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            @if ($totalSemua > 0)
                <div class="relative h-64 w-full">
                    <canvas id="grafikKeuanganChart"></canvas>
                </div>
            @else
                <div class="flex h-64 w-full items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50/60 text-xs text-slate-500">
                    Belum ada transaksi pembayaran pada 6 bulan terakhir.
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
@if ($totalSemua > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('grafikKeuanganChart');
    if (!el || typeof Chart === 'undefined') return;

    const labels = @json($grafikLabels);
    const dataLunas = @json($grafikLunas);
    const dataMenunggu = @json($grafikMenunggu);
    const dataBelum = @json($grafikBelumLunas);

    const totalLunas = {{ $ringkasanLunas }};
    const totalMenunggu = {{ $ringkasanMenunggu }};
    const totalBelum = {{ $ringkasanBelumLunas }};

    const formatSingkat = (val) => {
        const n = Number(val || 0);
        if (n === 0) return 'Rp 0';
        if (n >= 1000000) return 'Rp ' + (n / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
        if (n >= 1000) return 'Rp ' + Math.round(n / 1000).toLocaleString('id-ID') + ' rb';
        return 'Rp ' + n.toLocaleString('id-ID');
    };

    const formatPenuh = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

    const labelAtasPlugin = {
        id: 'labelAtasPlugin',
        afterDatasetsDraw(chart) {
            if (chart.config.type !== 'bar') return;
            const { ctx, scales: { x, y } } = chart;
            ctx.save();
            ctx.font = '600 10px system-ui, -apple-system, sans-serif';
            ctx.fillStyle = '#334155';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'bottom';

            labels.forEach((_, idx) => {
                const sum = Number(dataLunas[idx] || 0) + Number(dataMenunggu[idx] || 0) + Number(dataBelum[idx] || 0);
                if (sum <= 0) return;
                const xPos = x.getPixelForValue(idx);
                const yPos = y.getPixelForValue(sum) - 4;
                ctx.fillText(formatSingkat(sum), xPos, yPos);
            });
            ctx.restore();
        }
    };

    let chartInstance = null;

    const buildConfig = (mode) => {
        if (mode === 'doughnut') {
            return {
                type: 'doughnut',
                data: {
                    labels: ['Lunas', 'Menunggu Verifikasi', 'Belum Lunas'],
                    datasets: [{
                        data: [totalLunas, totalMenunggu, totalBelum],
                        backgroundColor: ['#16A34A', '#1D63C1', '#F59E0B'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF',
                        hoverOffset: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, pointStyle: 'circle', padding: 14, font: { size: 11 } },
                        },
                        tooltip: {
                            backgroundColor: '#0F1D32',
                            padding: 10,
                            callbacks: {
                                label: (ctx) => ` ${ctx.label}: ${formatPenuh(ctx.raw)}`,
                            },
                        },
                    },
                },
            };
        }

        return {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Lunas',
                        data: dataLunas,
                        backgroundColor: '#16A34A',
                        borderRadius: 6,
                        maxBarThickness: 38,
                    },
                    {
                        label: 'Menunggu Verifikasi',
                        data: dataMenunggu,
                        backgroundColor: '#1D63C1',
                        borderRadius: 6,
                        maxBarThickness: 38,
                    },
                    {
                        label: 'Belum Lunas',
                        data: dataBelum,
                        backgroundColor: '#F59E0B',
                        borderRadius: 6,
                        maxBarThickness: 38,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 20 } },
                interaction: { mode: 'index', intersect: false },
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false },
                        ticks: { color: '#475569', font: { size: 11 } },
                    },
                    y: {
                        stacked: true,
                        border: { display: false },
                        grid: { color: '#F1F5F9' },
                        ticks: { color: '#64748B', font: { size: 11 }, callback: formatSingkat },
                    },
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', padding: 14, font: { size: 11 } },
                    },
                    tooltip: {
                        backgroundColor: '#0F1D32',
                        padding: 10,
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: ${formatPenuh(ctx.raw)}`,
                            footer: (items) => {
                                const total = items.reduce((sum, item) => sum + Number(item.raw || 0), 0);
                                return `Total: ${formatPenuh(total)}`;
                            },
                        },
                    },
                },
            },
            plugins: [labelAtasPlugin],
        };
    };

    const renderChart = (mode) => {
        if (chartInstance) chartInstance.destroy();
        const cfg = buildConfig(mode);
        chartInstance = new Chart(el, cfg);
    };

    renderChart('bar');

    const btnBar = document.getElementById('btnModeBar');
    const btnDoughnut = document.getElementById('btnModeDoughnut');

    btnBar?.addEventListener('click', () => {
        renderChart('bar');
        btnBar.className = 'rounded-md bg-white px-2.5 py-1 text-[#0F1D32] shadow-sm transition';
        btnDoughnut.className = 'rounded-md px-2.5 py-1 text-slate-500 hover:text-[#0F1D32] transition';
    });

    btnDoughnut?.addEventListener('click', () => {
        renderChart('doughnut');
        btnDoughnut.className = 'rounded-md bg-white px-2.5 py-1 text-[#0F1D32] shadow-sm transition';
        btnBar.className = 'rounded-md px-2.5 py-1 text-slate-500 hover:text-[#0F1D32] transition';
    });
});
</script>
@endif
@endpush