@extends('layouts.frontend')

@section('title', 'Kontak - Diandra Daycare')

@section('content')
@php
    $faqs = [
        [
            'tanya' => 'Berapa rentang usia anak yang dapat dititipkan di Diandra Daycare?',
            'jawab' => 'Kami menerima anak usia bayi (6–18 bulan), toddler (2–3 tahun), hingga pra-TK sesuai ketersediaan kuota kelompok.',
        ],
        [
            'tanya' => 'Bagaimana jam operasional dan pilihan paket layanan yang tersedia?',
            'jawab' => 'Layanan beroperasi Senin–Jumat pukul 07.00–17.00 WIB dengan pilihan paket Bulanan Full Day, Half Day, maupun Harian.',
        ],
        [
            'tanya' => 'Apa saja dokumen yang perlu disiapkan saat pendaftaran?',
            'jawab' => 'Siapkan fotokopi/scan Akta Kelahiran anak, Kartu Keluarga (KK), KTP orang tua/wali, serta catatan imunisasi/KIA.',
        ],
        [
            'tanya' => 'Apa saja paket layanan penitipan yang tersedia?',
            'jawab' => 'Tersedia pilihan paket Bulanan Full Day, Half Day, maupun Harian yang dapat disesuaikan dengan kebutuhan keluarga.',
        ],
    ];
@endphp

<div class="max-w-5xl mx-auto px-6 py-12 space-y-12">

    <!-- 1. KARTU KONTAK & PETA LOKASI -->
    <section class="grid md:grid-cols-2 gap-6 items-stretch">

        <!-- Kiri: Info Kontak -->
        <div class="bg-white rounded-2xl p-7 md:p-8 shadow-sm border border-[#E2B466] flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <h1 class="text-xl font-extrabold text-[#182238]">Kontak</h1>

                <div>
                    <span class="block text-[10px] font-extrabold tracking-wider uppercase text-[#1D63DC]">
                        ALAMAT LENGKAP
                    </span>
                    <p class="text-xs font-bold text-[#182238] mt-1 leading-relaxed">
                        Mejing Wetan, Ambarketawang Kec. Gamping, Kab. Sleman, DI Yogyakarta
                    </p>
                </div>

                <div>
                    <span class="block text-[10px] font-extrabold tracking-wider uppercase text-[#1D63DC]">
                        JAM OPERASIONAL
                    </span>
                    <p class="text-xs font-bold text-[#182238] mt-1 leading-relaxed">
                        Senin – Jumat: 07.00 – 17.00 WIB (Sabtu & Minggu/Libur Nasional: Tutup)
                    </p>
                </div>

                <div>
                    <span class="block text-[10px] font-extrabold tracking-wider uppercase text-[#1D63DC]">
                        TELEPON / WHATSAPP ADMIN
                    </span>
                    <a href="https://wa.me/628122743466" target="_blank"
                       class="inline-block text-xs font-bold text-[#182238] hover:text-[#E11D48] mt-1 transition">
                        +62 812-2743-466
                    </a>
                </div>
            </div>

            <div>
                <a href="{{ route('parent.login') }}"
                   class="inline-block px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition">
                    Daftar Sekarang
                </a>
            </div>
        </div>

        <!-- Kanan: Peta Lokasi -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-[#E2B466] flex flex-col items-center justify-between">
            <div class="w-full h-56 rounded-xl overflow-hidden border border-slate-200">
                <iframe
                    src="https://www.google.com/maps?q=Mejing+Wetan+No.+309,+Ambarketawang,+Gamping,+Sleman,+DIY&output=embed"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Peta Lokasi Diandra Daycare">
                </iframe>
            </div>

            <a href="https://maps.google.com/?q=Mejing+Wetan+No.+309,+Ambarketawang,+Gamping,+Sleman,+DIY"
               target="_blank"
               class="mt-3.5 inline-block px-5 py-2 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition">
                Detail Lokasi Diandra Daycare
            </a>
        </div>

    </section>

    <!-- 2. FAQ / TANYA JAWAB -->
    <section class="space-y-6">
        <div>
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#E6EFEA] text-[#4E6B5C] text-[11px] font-bold">
                FAQ / Tanya Jawab
            </span>
            <h2 class="text-2xl font-extrabold text-[#182238] mt-2.5">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Informasi seputar layanan, jam operasional, pendaftaran, dan pembayaran di Diandra Daycare.
            </p>
        </div>

        <div class="space-y-3">
            @foreach ($faqs as $index => $faq)
                <div class="bg-white rounded-2xl border border-slate-200/80 px-6 py-4 shadow-2xs">
                    <button type="button"
                            onclick="toggleFaq({{ $index }})"
                            class="w-full flex items-center justify-between gap-4 text-left focus:outline-none">
                        <span class="text-xs md:text-sm font-extrabold text-[#182238]">
                            {{ $faq['tanya'] }}
                        </span>
                        <span id="faq-icon-{{ $index }}"
                              class="w-6 h-6 rounded-full bg-[#E6EFEA] text-[#4E6B5C] text-xs font-extrabold flex items-center justify-center shrink-0">
                            {{ $index === 0 ? '−' : '+' }}
                        </span>
                    </button>

                    <div id="faq-answer-{{ $index }}" class="{{ $index === 0 ? '' : 'hidden' }} mt-2.5 pt-2.5 border-t border-slate-100">
                        <p class="text-xs text-slate-500 leading-relaxed">
                            {{ $faq['jawab'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>

<script>
    function toggleFaq(index) {
        const answer = document.getElementById('faq-answer-' + index);
        const icon = document.getElementById('faq-icon-' + index);
        const isHidden = answer.classList.contains('hidden');

        answer.classList.toggle('hidden');
        icon.textContent = isHidden ? '−' : '+';
    }
</script>
@endsection