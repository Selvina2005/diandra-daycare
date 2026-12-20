@extends('layouts.orangtua')

@section('title', 'Pilih Bank - Diandra Daycare')

@section('content')
@php
    $banks = $banks ?? [
        ['code' => 'seabank', 'name' => 'SeaBank'],
        ['code' => 'bca',     'name' => 'Bank BCA'],
        ['code' => 'mandiri', 'name' => 'Bank Mandiri'],
        ['code' => 'bni',     'name' => 'Bank BNI'],
        ['code' => 'bri',     'name' => 'Bank BRI'],
        ['code' => 'lainnya', 'name' => 'Bank Lainnya'],
    ];
    $selectedBank = $selectedBank ?? 'bri';
@endphp

<div class="min-h-screen bg-[#FDF8EE] py-10 px-4 flex items-start justify-center">
    <div class="w-full max-w-md bg-white rounded-3xl border-t-4 border-[#D84F7D] shadow-md p-6">

        {{-- HEADER --}}
        <div class="flex items-center justify-between gap-3 pb-4 border-b border-dashed border-slate-200">
            <div class="flex items-center gap-3">
                <a href="{{ route('orangtua.pembayaran.rincian') }}"
                   class="text-slate-600 hover:text-[#D84F7D] transition"
                   title="Kembali">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-sm font-extrabold text-slate-800">
                        Transfer Bank ?
                    </h1>
                    <p id="sub-bank-label" class="text-[11px] text-slate-400">
                        {{ collect($banks)->firstWhere('code', $selectedBank)['name'] ?? 'Bank BRI' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="w-5 h-5 rounded bg-[#D84F7D] text-white flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <svg class="w-4 h-4 text-[#D84F7D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                </svg>
            </div>
        </div>

        {{-- FORM PILIH BANK --}}
        <form action="{{ route('orangtua.pembayaran.instruksi') }}" method="GET" class="mt-3">
            <input type="hidden" name="bank" id="bank-input" value="{{ $selectedBank }}">

            <div class="divide-y divide-slate-100">
                @foreach ($banks as $bank)
                    @php $isActive = $bank['code'] === $selectedBank; @endphp
                    <button type="button"
                            data-code="{{ $bank['code'] }}"
                            data-name="{{ $bank['name'] }}"
                            onclick="pilihBank(this)"
                            class="bank-option w-full py-3.5 px-2 flex items-center justify-between text-left text-xs transition hover:bg-[#FDF5F8] {{ $isActive ? 'font-bold text-slate-800' : 'text-slate-600' }}">
                        <span>{{ $bank['name'] }}</span>
                        <span class="bank-check text-[#D84F7D] text-sm {{ $isActive ? '' : 'hidden' }}">✓</span>
                    </button>
                @endforeach
            </div>

            <button type="submit"
                    class="mt-6 w-full bg-[#D84F7D] hover:bg-[#C43E6D] text-white text-xs font-extrabold py-3.5 rounded-xl shadow-sm transition">
                Konfirmasi
            </button>
        </form>

    </div>
</div>

<script>
    function pilihBank(el) {
        const code = el.dataset.code;
        const name = el.dataset.name;

        document.getElementById('bank-input').value = code;
        document.getElementById('sub-bank-label').textContent = name;

        document.querySelectorAll('.bank-option').forEach(btn => {
            const active = btn.dataset.code === code;
            btn.classList.toggle('font-bold', active);
            btn.classList.toggle('text-slate-800', active);
            btn.classList.toggle('text-slate-600', !active);
            btn.querySelector('.bank-check').classList.toggle('hidden', !active);
        });
    }
</script>
@endsection