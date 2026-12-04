<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MakaraGrowth - Empowering Yellow Jackets from Campus to Career</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'system-ui', 'sans-serif'] },
                    colors: {
                        navy: '#10208C',
                        ink: '#0B1442',
                        jacket: '#FFC72C',
                        mist: '#EEF0F5'
                    }
                }
            }
        }
    </script>
    <style>
        .swiper-pagination-bullet-active { background: #10208C !important; }
        .swiper-pagination-bullet { background: #10208C; opacity: .3; }
        .swiper-pagination-bullet-active { opacity: 1; }
        :focus-visible { outline: 3px solid #FFC72C; outline-offset: 2px; }
    </style>
</head>
<body class="font-sans text-ink bg-white antialiased">

{{-- ============ HEADER + HERO ============ --}}
<div class="bg-mist rounded-b-[48px] md:rounded-b-[80px] pb-12">

    <header class="max-w-7xl mx-auto px-5 h-20 flex items-center justify-between">
        <a href="/" class="text-2xl font-bold tracking-tight text-ink">
            Makara<span class="text-navy">Growth</span>
        </a>

        <nav class="hidden lg:flex items-center gap-8 text-sm font-medium" aria-label="Menu utama">
            <a href="#beranda" class="text-navy border-b-2 border-navy py-1">Beranda</a>
            <a href="#tentang" class="hover:text-navy">Tentang Kami</a>
            <a href="#modul" class="hover:text-navy">Peluang</a>
            <a href="#modul" class="hover:text-navy">Mentor</a>
            <a href="#membership" class="hover:text-navy">Membership</a>
            <a href="#kontak" class="hover:text-navy">Kontak</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="/login" class="hidden sm:inline-block rounded bg-navy/80 px-5 py-2.5 text-sm font-medium text-white hover:bg-navy">Masuk</a>
            <a href="/register" class="hidden sm:inline-block rounded bg-ink px-5 py-2.5 text-sm font-medium text-white hover:bg-navy">Daftar</a>
            <button id="menuBtn" class="lg:hidden p-2" aria-label="Buka menu" aria-expanded="false">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 8h20M8 14h16M4 20h20"/></svg>
            </button>
        </div>
    </header>

    {{-- Menu mobile --}}
    <div id="mobileMenu" class="hidden lg:hidden max-w-7xl mx-auto px-5 pb-4">
        <div class="rounded-xl bg-white p-4 flex flex-col gap-3 text-sm font-medium">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#modul">Peluang</a>
            <a href="#modul">Mentor</a>
            <a href="#membership">Membership</a>
            <a href="#kontak">Kontak</a>
            <div class="flex gap-2 pt-2">
                <a href="/masuk" class="flex-1 text-center rounded bg-navy/80 py-2 text-white">Masuk</a>
                <a href="/daftar" class="flex-1 text-center rounded bg-ink py-2 text-white">Daftar</a>
            </div>
        </div>
    </div>

    {{-- Hero carousel --}}
    <section id="beranda" class="max-w-7xl mx-auto px-5 mt-4">
        <div class="swiper heroSwiper rounded-2xl">
            <div class="swiper-wrapper">

                @php
                    $slides = [
                        ['Makara Nexus', 'Satu dasbor untuk semua progres belajarmu.', 'Pantau XP, lencana, dan portofolio terverifikasi di satu tempat.', 'Buka dasbor'],
                        ['Opportunity Hub', 'Magang, lomba, dan beasiswa tidak lagi tercecer.', 'Cari peluang dari katalog terpadu dan lamar lewat jalur prioritas.', 'Lihat peluang'],
                        ['Mentor Alumni', 'Belajar langsung dari alumni UI.', 'Cocokkan dirimu dengan mentor sesuai jurusan dan tujuan kariermu.', 'Cari mentor'],
                        ['Growth+', 'Kumpulkan poin, naik level, buka kelas premium.', 'Mulai gratis sebagai Explorer, lanjut ke Pro atau Elite kapan saja.', 'Lihat paket'],
                    ];
                @endphp

                @foreach ($slides as $s)
                <div class="swiper-slide">
                    <div class="relative overflow-hidden rounded-2xl bg-navy min-h-[340px] md:min-h-[460px] flex items-center">
                        <div class="absolute inset-3 md:inset-5 rounded-xl border-2 border-dashed border-white/70 pointer-events-none"></div>

                        {{-- Bentuk dekoratif kanan (pengganti foto) --}}
                        <div class="hidden md:block absolute -right-24 top-1/2 -translate-y-1/2 h-[560px] w-[560px] rounded-full bg-jacket"></div>
                        <div class="hidden md:block absolute right-10 top-1/2 -translate-y-1/2 h-[300px] w-[300px] rounded-full bg-navy ring-8 ring-white/20 grid place-items-center text-center text-white p-8">
                            <span class="text-2xl font-semibold leading-snug">{{ $s[0] }}</span>
                        </div>

                        <div class="relative z-10 px-8 md:px-16 py-12 max-w-2xl text-white">
                            <h2 class="text-4xl md:text-6xl font-bold leading-tight">{{ $s[0] }}</h2>
                            <p class="mt-4 text-lg md:text-xl font-semibold italic">{{ $s[1] }}</p>
                            <p class="mt-1 text-base md:text-lg text-white/90">{{ $s[2] }}</p>
                            <a href="#modul" class="mt-7 inline-block rounded-full bg-jacket px-6 py-2.5 font-semibold text-ink ring-2 ring-white hover:bg-white">{{ $s[3] }}</a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
            <div class="swiper-pagination !static mt-5 text-right"></div>
        </div>
    </section>
</div>

{{-- ============ TENTANG ============ --}}
<section id="tentang" class="max-w-5xl mx-auto px-5 py-20 text-center">
    <h2 class="text-3xl md:text-4xl font-bold">Peluangmu ada di satu tempat</h2>
    <p class="mt-5 text-lg text-ink/75 max-w-3xl mx-auto leading-relaxed">
        Info magang, bootcamp, dan lomba kampus sering tercecer di grup chat, dan hubunganmu dengan mentor putus setelah acara selesai.
        MakaraGrowth menyatukan semuanya dalam ruang khusus mahasiswa dan alumni Universitas Indonesia yang terverifikasi.
    </p>
</section>

{{-- ============ MODUL ============ --}}
<section id="modul" class="bg-mist py-20">
    <div class="max-w-7xl mx-auto px-5">
        <h2 class="text-3xl md:text-4xl font-bold text-center">Empat modul, satu platform</h2>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $modules = [
                    ['Makara Nexus', 'Dasbor pembelajaran', 'Growth Score, lencana, portofolio digital, dan rekomendasi sesuai jurusan.'],
                    ['Opportunity Hub', 'Pusat peluang dan kerja', 'Katalog magang, beasiswa, lomba, serta direktori talenta untuk mitra perusahaan.'],
                    ['Community Hub', 'Komunitas dan mentorship', 'Pencocokan mentor alumni, forum tematik, dan program kontributor berbayar.'],
                    ['Growth+', 'Keanggotaan berjenjang', 'Tukar poin dengan kelas premium, dari Explorer sampai Elite.'],
                ];
            @endphp
            @foreach ($modules as $i => $m)
            <article class="rounded-2xl bg-white p-6 {{ $i === 0 ? 'border-t-4 border-jacket' : 'border-t-4 border-navy' }}">
                <h3 class="text-xl font-semibold">{{ $m[0] }}</h3>
                <p class="mt-1 text-sm font-medium text-navy">{{ $m[1] }}</p>
                <p class="mt-4 text-ink/75 leading-relaxed">{{ $m[2] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ MEMBERSHIP ============ --}}
<section id="membership" class="max-w-6xl mx-auto px-5 py-20">
    <h2 class="text-3xl md:text-4xl font-bold text-center">Mulai gratis, naik level kapan saja</h2>

    <div class="mt-12 grid gap-6 md:grid-cols-3">
        <article class="rounded-2xl border border-ink/15 p-8">
            <h3 class="text-xl font-semibold">Explorer</h3>
            <p class="mt-1 text-2xl font-bold">Gratis</p>
            <ul class="mt-5 space-y-2 text-ink/75">
                <li>Program dasar</li>
                <li>Forum komunitas</li>
                <li>Katalog peluang</li>
            </ul>
            <a href="/register" class="mt-7 block text-center rounded bg-ink py-2.5 font-medium text-white hover:bg-navy">Daftar gratis</a>
        </article>

        <article class="rounded-2xl bg-navy p-8 text-white md:-mt-4 md:pb-12">
            <h3 class="text-xl font-semibold">Pro</h3>
            <p class="mt-1 text-2xl font-bold">Berlangganan</p>
            <ul class="mt-5 space-y-2 text-white/90">
                <li>Prioritas pendaftaran</li>
                <li>Akses mentor eksklusif</li>
                <li>Diskon mitra dan paket panduan karier</li>
            </ul>
            <a href="/register" class="mt-7 block text-center rounded bg-jacket py-2.5 font-semibold text-ink hover:bg-white">Pilih Pro</a>
        </article>

        <article class="rounded-2xl border border-ink/15 p-8">
            <h3 class="text-xl font-semibold">Elite</h3>
            <p class="mt-1 text-2xl font-bold">Berlangganan</p>
            <ul class="mt-5 space-y-2 text-ink/75">
                <li>Konsultasi privat (office hours)</li>
                <li>Jejaring VIP</li>
                <li>Lingkaran alumni senior</li>
            </ul>
            <a href="/daftar" class="mt-7 block text-center rounded bg-ink py-2.5 font-medium text-white hover:bg-navy">Pilih Elite</a>
        </article>
    </div>
</section>

{{-- ============ FOOTER ============ --}}
<footer id="kontak" class="bg-ink text-white">
    <div class="max-w-7xl mx-auto px-5 py-12 grid gap-8 md:grid-cols-3">
        <div>
            <p class="text-xl font-bold">Makara<span class="text-jacket">Growth</span></p>
            <p class="mt-3 text-white/70 text-sm">Empowering Yellow Jackets from Campus to Career</p>
        </div>
        <div class="text-sm text-white/80 space-y-2">
            <p class="font-semibold text-white">Tautan</p>
            <a href="#tentang" class="block hover:text-jacket">Tentang Kami</a>
            <a href="#modul" class="block hover:text-jacket">Modul</a>
            <a href="#membership" class="block hover:text-jacket">Membership</a>
        </div>
        <div class="text-sm text-white/80 space-y-2">
            <p class="font-semibold text-white">Kontak</p>
            <p>halo@makaragrowth.test</p>
            <a href="#" class="block hover:text-jacket">Kebijakan privasi</a>
        </div>
    </div>
    <p class="border-t border-white/10 py-4 text-center text-xs text-white/50">&copy; {{ date('Y') }} MakaraGrowth</p>
</footer>

{{-- Tombol WhatsApp melayang (ganti nomor) --}}
<a href="https://wa.me/6281234567890" target="_blank" rel="noopener" aria-label="Hubungi lewat WhatsApp"
   class="fixed bottom-6 right-6 z-50 grid h-14 w-14 place-items-center rounded-full bg-[#25D366] shadow-lg hover:scale-105 transition">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm5.2 14c-.2.6-1.3 1.1-1.8 1.2-.5.1-1 .1-3-.7-2.5-1-4.1-3.6-4.2-3.8-.1-.2-1-1.3-1-2.5s.6-1.800.9-2c.2-.2.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 1.900c.1.200.1.400 0 .6l-.4.600c-.2.2-.3.400-.1.700.2.300.8 1.300 1.700 2.100 1.200 1 2.100 1.300 2.400 1.500.3.100.5.100.7-.1l.9-1.100c.2-.3.400-.2.700-.1l1.800.9c.3.100.5.200.5.400.1.200.1.800-.1 1.400z"/></svg>
</a>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    new Swiper('.heroSwiper', {
        loop: true,
        autoplay: { delay: 5000, disableOnInteraction: false },
        pagination: { el: '.swiper-pagination', clickable: true }
    });

    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    btn.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open);
    });
</script>
</body>
</html>