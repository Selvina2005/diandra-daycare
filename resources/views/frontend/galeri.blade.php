@extends('layouts.frontend')

@section('title', 'Galeri - Diandra Daycare')

@section('content')
<style>
    @keyframes kenBurnsSlow {
        0%   { transform: scale(1) translate3d(0, 0, 0); }
        50%  { transform: scale(1.08) translate3d(-1.5%, -1.5%, 0); }
        100% { transform: scale(1) translate3d(0, 0, 0); }
    }
    .foto-hover-frame:hover .ken-burns-active {
        animation: kenBurnsSlow 5s ease-in-out infinite;
    }
</style>

<div class="max-w-5xl mx-auto px-6 py-12 space-y-10">

    <!-- Header Ringkas -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
                MOMEN TUMBUH DAN BELAJAR
            </span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#182238] mt-1">
                Cerita Seru Keseharian Anak
            </h1>
        </div>
        <a href="{{ route('kontak') }}"
           class="inline-block px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition shrink-0">
            Lihat Alamat &amp; Lokasi &rarr;
        </a>
    </div>

    <!-- 1. FOTO KEGIATAN (HOVER AUTO-SLIDE + ZOOM) -->
    @php
        $fotoKegiatan = [
            [
                'judul' => 'Eksplorasi Sensorik',
                'tag'   => 'Pagi &bull; 08.30 WIB',
                'bg'    => 'bg-gradient-to-br from-[#DCEAE4] to-[#B7D3C7]',
                'imgs'  => [
                    asset('images/kegiatan1.jpeg'),
                    asset('images/kegiatan2.jpeg'),
                ],
            ],
            [
                'judul' => 'Kreasi &amp; Kolase',
                'tag'   => 'Pagi &bull; 09.30 WIB',
                'bg'    => 'bg-gradient-to-br from-[#FBE6B3] to-[#F3CE7A]',
                'imgs'  => [
                    asset('images/kegiatan2.jpeg'),
                    asset('images/kegiatan4.jpeg'),
                ],
            ],
            [
                'judul' => 'Kemandirian &amp; Bermain',
                'tag'   => 'Siang &bull; 11.30 WIB',
                'bg'    => 'bg-gradient-to-br from-[#FAD1E8] to-[#EE9EC9]',
                'imgs'  => [
                    asset('images/kegiatan3.jpeg'),
                    asset('images/kegiatan1.jpeg'),
                ],
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($fotoKegiatan as $item)
            <div class="foto-hover-frame group relative aspect-[9/14] w-full rounded-3xl overflow-hidden {{ $item['bg'] }} shadow-sm ring-1 ring-black/5 cursor-pointer"
                 data-count="{{ count($item['imgs']) }}">
                <div class="foto-track flex h-full transition-transform duration-700 ease-out">
                    @foreach ($item['imgs'] as $img)
                        <div class="w-full h-full shrink-0 relative overflow-hidden">
                            <img src="{{ $img }}"
                                 alt="{{ $item['judul'] }}"
                                 class="ken-burns-active w-full h-full object-cover"
                                 onload="this.nextElementSibling.style.display='none';"
                                 onerror="this.style.display='none';">
                            <div class="w-full h-full flex items-center justify-center px-6 text-center text-sm font-extrabold text-[#182238]/75">
                                {!! $item['judul'] !!}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#152238]/80 via-[#152238]/15 to-transparent"></div>
                <div class="pointer-events-none absolute inset-x-0 bottom-0 p-5 text-white translate-y-1 group-hover:translate-y-0 transition-transform duration-300">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/15 backdrop-blur-xs text-[10px] font-bold uppercase tracking-wider text-[#FBBF24]">
                        {!! $item['tag'] !!}
                    </span>
                    <p class="text-base font-extrabold leading-snug mt-1.5">
                        {!! $item['judul'] !!}
                    </p>
                    <p class="foto-counter text-[11px] text-white/80 mt-1">
                        Geser &amp; zoom saat diarahkan &bull; 1/{{ count($item['imgs']) }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- 2. VIDEO (THUMBNAIL FOTO KEGIATAN + KLIK LANGSUNG KE TIKTOK) -->
    @php
        $videoTikTok = [
            [
                'url'   => 'https://www.tiktok.com/@diandra.daycare/video/7560546421699579192',
                'judul' => 'Aktivitas Seru #1',
                'thumb' => asset('images/kegiatan1.jpeg'),
            ],
            [
                'url'   => 'https://www.tiktok.com/@diandra.daycare/video/7552507863780838712',
                'judul' => 'Aktivitas Seru #2',
                'thumb' => asset('images/kegiatan2.jpeg'),
            ],
            [
                'url'   => 'https://www.tiktok.com/@diandra.daycare/video/7536177393736748344',
                'judul' => 'Aktivitas Seru #3',
                'thumb' => asset('images/kegiatan4.jpeg'),
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($videoTikTok as $vid)
            <a href="{{ $vid['url'] }}"
               target="_blank"
               rel="noopener noreferrer"
               class="group relative aspect-[9/14] w-full rounded-3xl overflow-hidden bg-gradient-to-br from-[#1E2F4D] to-[#152238] shadow-sm ring-1 ring-black/5 block">

                <img src="{{ $vid['thumb'] }}"
                     alt="{{ $vid['judul'] }}"
                     class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                     onload="this.nextElementSibling.style.display='none';"
                     onerror="this.onerror=null; this.src='{{ asset('images/logodiandradaycare.png') }}';">

                <div class="w-full h-full flex items-center justify-center px-6 text-center text-sm font-extrabold text-white/75">
                    {{ $vid['judul'] }}
                </div>

                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-black/30 flex flex-col justify-between p-5 text-white">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-black/55 text-[10px] font-bold text-[#FBBF24]">
                            TikTok Video
                        </span>
                        <span class="px-3 py-1 rounded-full bg-white/20 text-[10px] font-bold">
                            Buka TikTok &nearr;
                        </span>
                    </div>

                    <div class="self-center w-14 h-14 rounded-full bg-[#E11D48] text-white flex items-center justify-center shadow-xl ring-4 ring-white/25 transition-transform duration-300 group-hover:scale-110">
                        &#9654;
                    </div>

                    <div>
                        <p class="text-sm font-extrabold">{{ $vid['judul'] }}</p>
                        <p class="text-[11px] text-white/80 mt-0.5">@diandra.daycare &bull; Klik untuk tonton</p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.foto-hover-frame').forEach(frame => {
        const track = frame.querySelector('.foto-track');
        const counter = frame.querySelector('.foto-counter');
        const count = Number(frame.dataset.count || 1);
        let idx = 0;
        let timer = null;

        const update = (next) => {
            idx = next % count;
            track.style.transform = `translateX(-${idx * 100}%)`;
            if (counter) counter.textContent = `Geser & zoom saat diarahkan • ${idx + 1}/${count}`;
        };

        frame.addEventListener('mouseenter', () => {
            if (count <= 1) return;
            clearInterval(timer);
            update(idx + 1);
            timer = setInterval(() => update(idx + 1), 1600);
        });

        frame.addEventListener('mouseleave', () => {
            clearInterval(timer);
            update(0);
        });
    });
});
</script>
@endsection