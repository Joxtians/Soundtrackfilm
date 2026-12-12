<?php
$sesiAktif     = session();
$penggunaLogin = $sesiAktif->get('pengguna');
$sudahLogin    = ! empty($sesiAktif->get('access_token')) && is_array($penggunaLogin);
$pathSekarang  = '/' . ltrim((string) uri_string(), '/');
$queryString   = $_SERVER['QUERY_STRING'] ?? '';
$urlKembali    = $pathSekarang . ($queryString !== '' ? '?' . $queryString : '');
$pesanSukses   = $sesiAktif->getFlashdata('sukses');
$pesanError    = $sesiAktif->getFlashdata('kesalahan');
$kataCariAtas  = trim((string) (service('request')->getGet('q') ?? ''));
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($judulHalaman ?? 'Katalog Soundtrack') ?> — Arsip Nada Layar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        spotify: {
                            hitam: '#000000',
                            kanvas: '#121212',
                            kartu: '#181818',
                            sorot: '#282828',
                            hijau: '#1DB954',
                            hijauTerang: '#1ED760',
                            amber: '#E87A3E',
                            redup: '#B3B3B3',
                        },
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="<?= base_url('css/spotify-theme.css') ?>">
</head>
<body class="bg-black text-white font-sans antialiased overflow-x-hidden md:h-screen md:flex md:flex-col md:overflow-hidden min-h-screen flex flex-col">

    <!-- ZONA 1: TOP BAR (56px) -->
    <header class="h-14 shrink-0 bg-black px-3 sm:px-4 flex items-center justify-between gap-3 z-40">
        <!-- Kiri: Logo & Navigasi Histori -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <a href="<?= base_url('/') ?>" class="flex items-center gap-2.5 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1DB954] rounded-full pr-2">
                <span class="w-9 h-9 rounded-full bg-[#1DB954] text-black flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <circle cx="12" cy="12" r="2.2" />
                        <path d="M12 3v3" />
                    </svg>
                </span>
                <span class="font-bold text-sm sm:text-base tracking-tight text-white hidden sm:inline">Arsip Nada</span>
            </a>

            <div class="hidden lg:flex items-center gap-1.5 ml-1">
                <button type="button" onclick="window.history.back()" class="w-8 h-8 rounded-full bg-[#121212] text-[#B3B3B3] hover:text-white hover:bg-[#242424] flex items-center justify-center transition-colors" aria-label="Halaman sebelumnya">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button type="button" onclick="window.history.forward()" class="w-8 h-8 rounded-full bg-[#121212] text-[#B3B3B3] hover:text-white hover:bg-[#242424] flex items-center justify-center transition-colors" aria-label="Halaman berikutnya">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>

        <!-- Tengah: Global Search Pill -->
        <div class="flex-1 max-w-xl flex items-center gap-2 min-w-0">
            <a href="<?= base_url('/') ?>" class="hidden sm:flex w-10 h-10 rounded-full bg-[#1F1F1F] hover:bg-[#2A2A2A] items-center justify-center shrink-0 transition-colors <?= $pathSekarang === '/' ? 'text-white' : 'text-[#B3B3B3] hover:text-white' ?>" aria-label="Beranda">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </a>

            <form method="get" action="<?= base_url('/') ?>" class="flex-1 relative min-w-0">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-[#B3B3B3] pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </span>
                <input
                    type="search"
                    name="q"
                    value="<?= esc($kataCariAtas) ?>"
                    placeholder="Apa soundtrack atau artis yang ingin diputar?"
                    class="w-full h-10 rounded-full bg-[#1F1F1F] hover:bg-[#2A2A2A] focus:bg-[#242424] border border-transparent focus:border-white/40 pl-10 pr-4 text-xs sm:text-sm text-white placeholder:text-[#A7A7A7] focus:outline-none transition-colors"
                >
            </form>
        </div>

        <!-- Kanan: Tombol Autentikasi / Profil -->
        <div class="flex items-center gap-2 shrink-0">
            <?php if ($sudahLogin): ?>
                <a href="<?= base_url('profil') ?>" class="inline-flex items-center gap-2 rounded-full bg-[#1F1F1F] hover:bg-[#2A2A2A] p-1 pr-3 text-xs sm:text-sm font-semibold text-white transition-colors">
                    <span class="w-7 h-7 rounded-full bg-[#1DB954] text-black text-xs font-bold flex items-center justify-center">
                        <?= esc(ambilInisialNama($penggunaLogin['full_name'] ?? $penggunaLogin['username'] ?? 'U')) ?>
                    </span>
                    <span class="hidden sm:inline max-w-[110px] truncate"><?= esc($penggunaLogin['username'] ?? 'Profil') ?></span>
                </a>
                <form method="post" action="<?= base_url('keluar') ?>" class="inline">
                    <button type="submit" class="px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold text-[#B3B3B3] hover:text-white hover:bg-[#1F1F1F] transition-colors">
                        Keluar
                    </button>
                </form>
            <?php else: ?>
                <a href="<?= base_url('daftar?kembali=' . urlencode($urlKembali)) ?>" class="hidden sm:inline-block px-4 py-2 rounded-full text-sm font-bold text-[#B3B3B3] hover:text-white hover:scale-105 transition-all">
                    Daftar
                </a>
                <a href="<?= base_url('masuk?kembali=' . urlencode($urlKembali)) ?>" class="px-4 sm:px-6 py-2 rounded-full bg-white text-black text-xs sm:text-sm font-bold hover:bg-[#E5E5E5] hover:scale-105 transition-all">
                    Masuk
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- ZONA 2: WORKSPACE UTAMA (SIDEBAR KIRI + KANVAS TENGAH) -->
    <div class="flex-1 flex gap-2 px-2 pb-2 md:min-h-0">
        <!-- Sidebar Kiri (Desktop) -->
        <aside class="hidden md:flex md:w-64 lg:w-72 shrink-0 flex-col gap-2 min-h-0">
            <!-- Navigasi Utama -->
            <nav class="rounded-lg bg-[#121212] p-3 space-y-1" aria-label="Navigasi utama">
                <a href="<?= base_url('/') ?>" class="flex items-center gap-3.5 px-3 py-2.5 rounded-md text-sm font-bold transition-colors <?= $pathSekarang === '/' ? 'text-white bg-white/10' : 'text-[#B3B3B3] hover:text-white hover:bg-white/5' ?>">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="<?= base_url('karya') ?>" class="flex items-center gap-3.5 px-3 py-2.5 rounded-md text-sm font-bold transition-colors <?= str_starts_with($pathSekarang, '/karya') ? 'text-white bg-white/10' : 'text-[#B3B3B3] hover:text-white hover:bg-white/5' ?>">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 3v18"/><path d="M17 3v18"/><path d="M3 7.5h4"/><path d="M3 12h18"/><path d="M3 16.5h4"/><path d="M17 7.5h4"/><path d="M17 16.5h4"/></svg>
                    <span>Film &amp; Anime</span>
                </a>
                <a href="<?= base_url('artis') ?>" class="flex items-center gap-3.5 px-3 py-2.5 rounded-md text-sm font-bold transition-colors <?= str_starts_with($pathSekarang, '/artis') ? 'text-white bg-white/10' : 'text-[#B3B3B3] hover:text-white hover:bg-white/5' ?>">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Artis &amp; Komposer</span>
                </a>
            </nav>

            <!-- Koleksi & Pintasan Filter -->
            <div class="flex-1 rounded-lg bg-[#121212] p-3 flex flex-col min-h-0">
                <div class="px-2 py-1.5 flex items-center justify-between text-[#B3B3B3]">
                    <div class="flex items-center gap-2.5 text-sm font-bold">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                        <span>Koleksi &amp; Pintasan</span>
                    </div>
                </div>

                <div class="mt-2 flex-1 overflow-y-auto gulir-gelap space-y-1 pr-1 text-xs">
                    <a href="<?= base_url('/?has_audio=true') ?>" class="flex items-center gap-3 p-2 rounded-md hover:bg-white/10 transition-colors group">
                        <span class="w-10 h-10 rounded bg-[#1DB954]/20 text-[#1DB954] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="font-semibold text-white truncate group-hover:text-[#1DB954]">Audio Siap Putar</p>
                            <p class="text-[11px] text-[#B3B3B3] truncate">387 trek pratinjau penuh</p>
                        </div>
                    </a>

                    <a href="<?= base_url('/?usage_type=OPENING') ?>" class="flex items-center gap-3 p-2 rounded-md hover:bg-white/10 transition-colors">
                        <span class="w-10 h-10 rounded bg-white/10 text-white font-bold flex items-center justify-center shrink-0">OP</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-white truncate">Anime Opening</p>
                            <p class="text-[11px] text-[#B3B3B3] truncate">Kategori OPENING</p>
                        </div>
                    </a>

                    <a href="<?= base_url('/?usage_type=ENDING') ?>" class="flex items-center gap-3 p-2 rounded-md hover:bg-white/10 transition-colors">
                        <span class="w-10 h-10 rounded bg-white/10 text-white font-bold flex items-center justify-center shrink-0">ED</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-white truncate">Anime Ending</p>
                            <p class="text-[11px] text-[#B3B3B3] truncate">Kategori ENDING</p>
                        </div>
                    </a>

                    <a href="<?= base_url('/?usage_type=BGM') ?>" class="flex items-center gap-3 p-2 rounded-md hover:bg-white/10 transition-colors">
                        <span class="w-10 h-10 rounded bg-[#E87A3E]/20 text-[#E87A3E] font-bold flex items-center justify-center shrink-0">BGM</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-white truncate">Musik Latar (BGM)</p>
                            <p class="text-[11px] text-[#B3B3B3] truncate">Skor adegan film &amp; anime</p>
                        </div>
                    </a>

                    <a href="<?= base_url('/?partner_source=ANITRACK') ?>" class="flex items-center gap-3 p-2 rounded-md hover:bg-white/10 transition-colors">
                        <span class="w-10 h-10 rounded bg-white/10 text-[#1DB954] font-bold flex items-center justify-center shrink-0">AT</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-white truncate">Partner ANITRACK</p>
                            <p class="text-[11px] text-[#B3B3B3] truncate">Terhubung MAL ID</p>
                        </div>
                    </a>

                    <a href="<?= base_url('/?partner_source=BIOSKOP') ?>" class="flex items-center gap-3 p-2 rounded-md hover:bg-white/10 transition-colors">
                        <span class="w-10 h-10 rounded bg-white/10 text-[#E87A3E] font-bold flex items-center justify-center shrink-0">BK</span>
                        <div class="min-w-0">
                            <p class="font-semibold text-white truncate">Partner BIOSKOP</p>
                            <p class="text-[11px] text-[#B3B3B3] truncate">Terhubung TMDB ID</p>
                        </div>
                    </a>
                </div>

                <!-- Kartu Status Akun di Bawah Sidebar -->
                <div class="mt-3 rounded-lg bg-[#1F1F1F] p-3.5 text-xs">
                    <?php if ($sudahLogin): ?>
                        <p class="font-bold text-white">Pemutar Audio Aktif</p>
                        <p class="mt-1 text-[#B3B3B3] leading-relaxed">Masuk sebagai <span class="text-white font-semibold"><?= esc($penggunaLogin['username'] ?? '-') ?></span>. Pemutaran tercatat ke akun Anda.</p>
                        <a href="<?= base_url('profil') ?>" class="mt-2.5 inline-block px-3.5 py-1.5 rounded-full bg-white text-black font-bold hover:bg-[#E5E5E5] transition-colors">
                            Lihat Riwayat Putar
                        </a>
                    <?php else: ?>
                        <p class="font-bold text-white">Buka Pemutar Audio Penuh</p>
                        <p class="mt-1 text-[#B3B3B3] leading-relaxed">Guest bebas melihat katalog &amp; adegan. Masuk untuk memutar trek audio.</p>
                        <a href="<?= base_url('masuk?kembali=' . urlencode($urlKembali)) ?>" class="mt-2.5 inline-block px-3.5 py-1.5 rounded-full bg-white text-black font-bold hover:bg-[#E5E5E5] transition-colors">
                            Masuk Gratis
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </aside>

        <!-- Kanvas Konten Utama (Scrollable) -->
        <main class="flex-1 rounded-lg bg-[#121212] md:overflow-y-auto gulir-gelap min-w-0 pb-36 md:pb-8">
            <?php if ($pesanSukses || $pesanError): ?>
                <div class="px-4 sm:px-6 pt-4">
                    <?php if ($pesanSukses): ?>
                        <div class="rounded-lg border border-[#1DB954]/40 bg-[#1DB954]/15 px-4 py-3 text-xs sm:text-sm text-white">
                            <?= esc($pesanSukses) ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($pesanError): ?>
                        <div class="rounded-lg border border-[#E87A3E]/50 bg-[#E87A3E]/15 px-4 py-3 text-xs sm:text-sm text-white">
                            <?= esc($pesanError) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('konten') ?>

            <footer class="mt-12 mx-4 sm:mx-6 pt-6 pb-8 border-t border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-[#B3B3B3]">
                <div>
                    <p class="font-bold text-white">Arsip Nada Layar</p>
                    <p class="mt-0.5">Katalog soundtrack film &amp; anime berbasis CodeIgniter 4 dan PostgreSQL (<code class="text-white/80">db_soundtrack</code>).</p>
                </div>
                <p class="tabular-nums">Partner Terintegrasi: ANITRACK &amp; BIOSKOP</p>
            </footer>
        </main>
    </div>

    <!-- ZONA 3: PERSISTENT BOTTOM NOW-PLAYING BAR (Spotify Player) -->
    <section id="bilah-pemutar-audio" class="fixed bottom-14 md:bottom-0 inset-x-0 md:static h-auto md:h-[84px] shrink-0 bg-black border-t border-white/10 px-3 sm:px-4 py-2.5 md:py-0 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2 md:gap-4 z-40" aria-label="Pemutar audio soundtrack">
        <!-- Info Lagu Kiri -->
        <div class="flex items-center gap-3 min-w-0 md:w-[30%]">
            <div id="wadah-sampul-pemutar" class="w-12 h-12 sm:w-14 sm:h-14 rounded bg-[#242424] overflow-hidden shrink-0 flex items-center justify-center">
                <img id="pemutar-sampul" src="" alt="Sampul lagu aktif" class="w-full h-full object-cover hidden">
                <svg id="pemutar-ikon-kosong" class="w-5 h-5 text-[#B3B3B3]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <a id="pemutar-judul" href="<?= base_url('/') ?>" class="text-xs sm:text-sm font-semibold text-white hover:underline block truncate">
                    Pilih lagu untuk diputar
                </a>
                <p id="pemutar-karya" class="text-[11px] sm:text-xs text-[#B3B3B3] truncate">
                    <?= $sudahLogin ? 'Klik tombol putar pada trek ber-audio' : 'Masuk akun untuk membuka audio' ?>
                </p>
            </div>
        </div>

        <!-- Kontrol Tengah & Seek Bar -->
        <div class="flex flex-col items-center justify-center gap-1.5 md:w-[40%] max-w-xl mx-auto w-full">
            <div class="flex items-center gap-5">
                <button type="button" id="tombol-lagu-sebelumnya" class="text-[#B3B3B3] hover:text-white disabled:opacity-40 transition-colors" aria-label="Lagu sebelumnya" disabled>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="19 20 9 12 19 4 19 20"/><line x1="5" y1="19" x2="5" y2="5" stroke="currentColor" stroke-width="2"/></svg>
                </button>

                <button type="button" id="tombol-play-pause-utama" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white text-black hover:scale-105 disabled:opacity-40 flex items-center justify-center transition-transform" aria-label="Putar atau jeda" disabled>
                    <svg id="ikon-play-utama" class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                    <svg id="ikon-pause-utama" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                </button>

                <button type="button" id="tombol-lagu-berikutnya" class="text-[#B3B3B3] hover:text-white disabled:opacity-40 transition-colors" aria-label="Lagu berikutnya" disabled>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 4 15 12 5 20 5 4"/><line x1="19" y1="5" x2="19" y2="19" stroke="currentColor" stroke-width="2"/></svg>
                </button>
            </div>

            <div class="w-full flex items-center gap-2 pembungkus-slider">
                <span id="waktu-berjalan" class="text-[11px] text-[#A7A7A7] tabular-nums w-9 text-right">0:00</span>
                <input id="slider-progres-audio" type="range" min="0" max="100" value="0" step="0.1" class="slider-spotify flex-1" aria-label="Posisi pemutaran audio" disabled>
                <span id="waktu-total" class="text-[11px] text-[#A7A7A7] tabular-nums w-9">0:00</span>
            </div>
        </div>

        <!-- Status & Volume Kanan (Desktop) -->
        <div class="hidden md:flex items-center justify-end gap-3 md:w-[30%]">
            <span id="status-pemutar-kanan" class="text-[11px] text-[#B3B3B3] truncate max-w-[160px]">
                <?= $sudahLogin ? 'Siap Memutar' : 'Audio Terkunci' ?>
            </span>

            <button type="button" id="tombol-bisu-volume" class="text-[#B3B3B3] hover:text-white transition-colors" aria-label="Bisukan atau aktifkan suara">
                <svg id="ikon-suara-aktif" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
                <svg id="ikon-suara-bisu" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="22" y1="9" x2="16" y2="15"/><line x1="16" y1="9" x2="22" y2="15"/></svg>
            </button>

            <div class="w-24 flex items-center pembungkus-slider">
                <input id="slider-volume-audio" type="range" min="0" max="1" step="0.02" value="0.8" class="slider-spotify w-full" style="--persen-progres: 80%;" aria-label="Volume suara">
            </div>
        </div>

        <audio id="elemen-audio-utama" preload="none" class="hidden"></audio>
    </section>

    <!-- Navigasi Bawah Khusus Mobile -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 h-14 bg-[#000000]/95 border-t border-white/10 flex items-center justify-around text-[11px] font-semibold z-40" aria-label="Navigasi mobile">
        <a href="<?= base_url('/') ?>" class="flex flex-col items-center gap-1 <?= $pathSekarang === '/' ? 'text-white' : 'text-[#B3B3B3]' ?>">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>Beranda</span>
        </a>
        <a href="<?= base_url('karya') ?>" class="flex flex-col items-center gap-1 <?= str_starts_with($pathSekarang, '/karya') ? 'text-white' : 'text-[#B3B3B3]' ?>">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 12h18"/></svg>
            <span>Film &amp; Anime</span>
        </a>
        <a href="<?= base_url('artis') ?>" class="flex flex-col items-center gap-1 <?= str_starts_with($pathSekarang, '/artis') ? 'text-white' : 'text-[#B3B3B3]' ?>">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="9" cy="7" r="4"/><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/></svg>
            <span>Artis</span>
        </a>
        <a href="<?= base_url($sudahLogin ? 'profil' : 'masuk') ?>" class="flex flex-col items-center gap-1 <?= str_starts_with($pathSekarang, '/profil') || str_starts_with($pathSekarang, '/masuk') ? 'text-[#1DB954]' : 'text-[#B3B3B3]' ?>">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/></svg>
            <span><?= $sudahLogin ? 'Profil' : 'Masuk' ?></span>
        </a>
    </nav>

    <!-- MODAL WAJIB LOGIN BERGAYA SPOTIFY (Gated Audio Player) -->
    <div id="modal-wajib-login" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="judul-modal-login">
        <div class="w-full max-w-md rounded-2xl border border-white/10 bg-[#242424] p-6 sm:p-7 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img id="modal-sampul-lagu" src="" alt="Sampul trek" class="w-14 h-14 rounded-lg object-cover bg-[#181818] hidden shrink-0">
                    <div id="modal-ikon-kunci" class="w-14 h-14 rounded-lg bg-[#1DB954]/15 text-[#1DB954] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#1DB954]">Akses Audio Terproteksi</p>
                        <h2 id="judul-modal-login" class="mt-0.5 text-lg font-extrabold text-white truncate">Masuk untuk Memutar</h2>
                    </div>
                </div>

                <button type="button" id="tombol-tutup-modal-login" class="p-1.5 rounded-full text-[#B3B3B3] hover:text-white hover:bg-white/10 transition-colors" aria-label="Tutup dialog">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <p class="mt-4 text-sm text-[#E5E5E5] leading-relaxed">
                Anda dapat menelusuri katalog, profil artis, dan adegan tanpa login. Untuk memutar audio <span id="nama-lagu-terkunci" class="font-bold text-white"></span>, silakan masuk ke akun Anda.
            </p>

            <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <a id="tautan-modal-masuk" href="<?= base_url('masuk?kembali=' . urlencode($urlKembali)) ?>" class="flex-1 text-center px-5 py-2.5 rounded-full bg-[#1DB954] text-black text-sm font-bold hover:bg-[#1ED760] hover:scale-[1.02] transition-all">
                    Masuk ke Akun
                </a>
                <a id="tautan-modal-daftar" href="<?= base_url('daftar?kembali=' . urlencode($urlKembali)) ?>" class="flex-1 text-center px-5 py-2.5 rounded-full border border-white/30 text-white text-sm font-bold hover:border-white transition-colors">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const statusSudahLogin   = <?= $sudahLogin ? 'true' : 'false' ?>;
            const urlDasarPutar      = '<?= rtrim(base_url('putar-audio'), '/') ?>';
            const urlDasarDetail     = '<?= rtrim(base_url('soundtrack'), '/') ?>';
            const urlDasarMasuk      = '<?= base_url('masuk') ?>';
            const urlDasarDaftar     = '<?= base_url('daftar') ?>';

            const elemenAudio        = document.getElementById('elemen-audio-utama');
            const pemutarJudul       = document.getElementById('pemutar-judul');
            const pemutarKarya       = document.getElementById('pemutar-karya');
            const pemutarSampul      = document.getElementById('pemutar-sampul');
            const pemutarIkonKosong  = document.getElementById('pemutar-ikon-kosong');
            const statusPemutarKanan = document.getElementById('status-pemutar-kanan');

            const tombolPlayPause    = document.getElementById('tombol-play-pause-utama');
            const ikonPlayUtama      = document.getElementById('ikon-play-utama');
            const ikonPauseUtama     = document.getElementById('ikon-pause-utama');
            const tombolSebelumnya   = document.getElementById('tombol-lagu-sebelumnya');
            const tombolBerikutnya   = document.getElementById('tombol-lagu-berikutnya');
            const sliderProgres      = document.getElementById('slider-progres-audio');
            const teksWaktuBerjalan  = document.getElementById('waktu-berjalan');
            const teksWaktuTotal     = document.getElementById('waktu-total');
            const tombolBisu         = document.getElementById('tombol-bisu-volume');
            const ikonSuaraAktif     = document.getElementById('ikon-suara-aktif');
            const ikonSuaraBisu      = document.getElementById('ikon-suara-bisu');
            const sliderVolume       = document.getElementById('slider-volume-audio');

            const modalLogin         = document.getElementById('modal-wajib-login');
            const modalSampulLagu    = document.getElementById('modal-sampul-lagu');
            const modalIkonKunci     = document.getElementById('modal-ikon-kunci');
            const namaLaguTerkunci   = document.getElementById('nama-lagu-terkunci');
            const tautanModalMasuk   = document.getElementById('tautan-modal-masuk');
            const tautanModalDaftar  = document.getElementById('tautan-modal-daftar');
            const tombolTutupModal   = document.getElementById('tombol-tutup-modal-login');

            let antreanLagu          = [];
            let indeksAntreanAktif   = -1;
            let trackIdSedangAktif   = null;
            let volumeTerakhir       = 0.8;

            elemenAudio.volume = volumeTerakhir;

            function formatMenitDetik(detik) {
                if (!Number.isFinite(detik) || detik < 0) {
                    return '0:00';
                }
                const m = Math.floor(detik / 60);
                const s = Math.floor(detik % 60);
                return m + ':' + (s < 10 ? '0' : '') + s;
            }

            function aturPersenSlider(elemen, persen) {
                const nilaiAman = Math.max(0, Math.min(100, persen));
                elemen.style.setProperty('--persen-progres', nilaiAman.toFixed(1) + '%');
            }

            function bukaModalWajibLogin(judulLagu, urlSampul) {
                const pathSaatIni = window.location.pathname + window.location.search;
                namaLaguTerkunci.textContent = judulLagu || 'trek ini';
                tautanModalMasuk.href  = urlDasarMasuk + '?kembali=' + encodeURIComponent(pathSaatIni);
                tautanModalDaftar.href = urlDasarDaftar + '?kembali=' + encodeURIComponent(pathSaatIni);

                if (urlSampul) {
                    modalSampulLagu.src = urlSampul;
                    modalSampulLagu.classList.remove('hidden');
                    modalIkonKunci.classList.add('hidden');
                } else {
                    modalSampulLagu.classList.add('hidden');
                    modalIkonKunci.classList.remove('hidden');
                }

                modalLogin.classList.remove('hidden');
            }

            if (tombolTutupModal) {
                tombolTutupModal.addEventListener('click', function () {
                    modalLogin.classList.add('hidden');
                });
            }

            if (modalLogin) {
                modalLogin.addEventListener('click', function (e) {
                    if (e.target === modalLogin) {
                        modalLogin.classList.add('hidden');
                    }
                });
            }

            // Kumpulkan seluruh tombol putar unik pada halaman sebagai antrean pemutaran
            function susunAntreanDariHalaman() {
                const daftar = [];
                const petaId = new Set();

                document.querySelectorAll('.tombol-putar-soundtrack').forEach(function (tombol) {
                    const id = tombol.getAttribute('data-track-id');
                    if (id && !petaId.has(id)) {
                        petaId.add(id);
                        daftar.push({
                            trackId: id,
                            slug: tombol.getAttribute('data-track-slug') || id,
                            judul: tombol.getAttribute('data-track-title') || 'Soundtrack',
                            karya: tombol.getAttribute('data-media-title') || '',
                            sampul: tombol.getAttribute('data-cover-url') || '',
                        });
                    }
                });

                antreanLagu = daftar;
            }

            function perbaruiSorotanBarisAktif(sedangMain) {
                document.querySelectorAll('.baris-trek').forEach(function (baris) {
                    const idBaris = baris.getAttribute('data-track-id');
                    const eq      = baris.querySelector('.equalizer-mini');
                    const nomor   = baris.querySelector('.teks-nomor-trek');

                    if (trackIdSedangAktif !== null && idBaris === String(trackIdSedangAktif)) {
                        baris.classList.add('trek-sedang-aktif');
                        if (eq) {
                            eq.classList.remove('hidden');
                            eq.classList.toggle('jeda', !sedangMain);
                        }
                        if (nomor) {
                            nomor.classList.add('hidden');
                        }
                    } else {
                        baris.classList.remove('trek-sedang-aktif');
                        if (eq) {
                            eq.classList.add('hidden');
                        }
                        if (nomor) {
                            nomor.classList.remove('hidden');
                        }
                    }
                });
            }

            function perbaruiTombolAntrean() {
                tombolSebelumnya.disabled = indeksAntreanAktif <= 0;
                tombolBerikutnya.disabled = indeksAntreanAktif < 0 || indeksAntreanAktif >= antreanLagu.length - 1;
            }

            function sinkronkanIkonPlayPause(sedangMain) {
                if (sedangMain) {
                    ikonPlayUtama.classList.add('hidden');
                    ikonPauseUtama.classList.remove('hidden');
                } else {
                    ikonPlayUtama.classList.remove('hidden');
                    ikonPauseUtama.classList.add('hidden');
                }
                perbaruiSorotanBarisAktif(sedangMain);
            }

            async function putarItemSoundtrack(item) {
                if (!statusSudahLogin) {
                    bukaModalWajibLogin(item.judul, item.sampul);
                    return;
                }

                statusPemutarKanan.textContent = 'Memuat audio...';

                try {
                    const respons = await fetch(urlDasarPutar + '/' + encodeURIComponent(item.trackId), {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (respons.status === 401) {
                        statusPemutarKanan.textContent = 'Wajib Login';
                        bukaModalWajibLogin(item.judul, item.sampul);
                        return;
                    }

                    const hasil = await respons.json();
                    if (!respons.ok || !hasil.data || !hasil.data.audio_url) {
                        statusPemutarKanan.textContent = 'Audio Tidak Tersedia';
                        alert(hasil.message || 'Audio soundtrack tidak tersedia.');
                        return;
                    }

                    trackIdSedangAktif            = item.trackId;
                    pemutarJudul.textContent       = hasil.data.track_title || item.judul;
                    pemutarJudul.href              = urlDasarDetail + '/' + encodeURIComponent(hasil.data.slug || item.slug);
                    pemutarKarya.textContent       = item.karya || 'Soundtrack';
                    statusPemutarKanan.textContent = 'Tercatat ke riwayat putar';

                    if (item.sampul !== '') {
                        pemutarSampul.src = item.sampul;
                        pemutarSampul.classList.remove('hidden');
                        pemutarIkonKosong.classList.add('hidden');
                    } else {
                        pemutarSampul.classList.add('hidden');
                        pemutarIkonKosong.classList.remove('hidden');
                    }

                    tombolPlayPause.disabled = false;
                    sliderProgres.disabled   = false;
                    perbaruiTombolAntrean();

                    elemenAudio.src = hasil.data.audio_url;
                    await elemenAudio.play();
                    sinkronkanIkonPlayPause(true);

                    const infoStatusDetail = document.getElementById('status-pemutaran-detail');
                    if (infoStatusDetail) {
                        infoStatusDetail.textContent = 'Sedang diputar — tercatat ke riwayat putar akun Anda.';
                    }
                } catch (err) {
                    statusPemutarKanan.textContent = 'Gagal memutar';
                    alert('Gagal memutar audio. Periksa koneksi server API.');
                }
            }

            // Event kontrol pemutar
            tombolPlayPause.addEventListener('click', function () {
                if (!elemenAudio.src) {
                    return;
                }
                if (elemenAudio.paused) {
                    elemenAudio.play();
                } else {
                    elemenAudio.pause();
                }
            });

            tombolSebelumnya.addEventListener('click', function () {
                if (indeksAntreanAktif > 0) {
                    indeksAntreanAktif -= 1;
                    putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                }
            });

            tombolBerikutnya.addEventListener('click', function () {
                if (indeksAntreanAktif >= 0 && indeksAntreanAktif < antreanLagu.length - 1) {
                    indeksAntreanAktif += 1;
                    putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                }
            });

            elemenAudio.addEventListener('play', function () {
                sinkronkanIkonPlayPause(true);
            });

            elemenAudio.addEventListener('pause', function () {
                sinkronkanIkonPlayPause(false);
            });

            elemenAudio.addEventListener('loadedmetadata', function () {
                teksWaktuTotal.textContent = formatMenitDetik(elemenAudio.duration);
            });

            elemenAudio.addEventListener('timeupdate', function () {
                if (!Number.isFinite(elemenAudio.duration) || elemenAudio.duration <= 0) {
                    return;
                }
                const persen = (elemenAudio.currentTime / elemenAudio.duration) * 100;
                sliderProgres.value = persen.toFixed(1);
                aturPersenSlider(sliderProgres, persen);
                teksWaktuBerjalan.textContent = formatMenitDetik(elemenAudio.currentTime);
                teksWaktuTotal.textContent    = formatMenitDetik(elemenAudio.duration);
            });

            elemenAudio.addEventListener('ended', function () {
                if (indeksAntreanAktif >= 0 && indeksAntreanAktif < antreanLagu.length - 1) {
                    indeksAntreanAktif += 1;
                    putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                } else {
                    sinkronkanIkonPlayPause(false);
                }
            });

            sliderProgres.addEventListener('input', function () {
                if (!Number.isFinite(elemenAudio.duration) || elemenAudio.duration <= 0) {
                    return;
                }
                const persen = parseFloat(sliderProgres.value);
                elemenAudio.currentTime = (persen / 100) * elemenAudio.duration;
                aturPersenSlider(sliderProgres, persen);
            });

            sliderVolume.addEventListener('input', function () {
                const vol = parseFloat(sliderVolume.value);
                elemenAudio.volume = vol;
                elemenAudio.muted  = vol === 0;
                volumeTerakhir     = vol > 0 ? vol : volumeTerakhir;
                aturPersenSlider(sliderVolume, vol * 100);
                ikonSuaraAktif.classList.toggle('hidden', vol === 0);
                ikonSuaraBisu.classList.toggle('hidden', vol > 0);
            });

            tombolBisu.addEventListener('click', function () {
                if (elemenAudio.muted || elemenAudio.volume === 0) {
                    elemenAudio.muted  = false;
                    elemenAudio.volume = volumeTerakhir;
                    sliderVolume.value = volumeTerakhir;
                    aturPersenSlider(sliderVolume, volumeTerakhir * 100);
                    ikonSuaraAktif.classList.remove('hidden');
                    ikonSuaraBisu.classList.add('hidden');
                } else {
                    elemenAudio.muted  = true;
                    sliderVolume.value = 0;
                    aturPersenSlider(sliderVolume, 0);
                    ikonSuaraAktif.classList.add('hidden');
                    ikonSuaraBisu.classList.remove('hidden');
                }
            });

            document.addEventListener('click', function (e) {
                const tombol = e.target.closest('.tombol-putar-soundtrack');
                if (!tombol) {
                    return;
                }
                e.preventDefault();
                susunAntreanDariHalaman();

                const idDipilih = tombol.getAttribute('data-track-id');
                indeksAntreanAktif = antreanLagu.findIndex(function (item) {
                    return item.trackId === idDipilih;
                });

                const itemAktif = indeksAntreanAktif >= 0
                    ? antreanLagu[indeksAntreanAktif]
                    : {
                        trackId: idDipilih,
                        slug: tombol.getAttribute('data-track-slug') || idDipilih,
                        judul: tombol.getAttribute('data-track-title') || 'Soundtrack',
                        karya: tombol.getAttribute('data-media-title') || '',
                        sampul: tombol.getAttribute('data-cover-url') || '',
                    };

                putarItemSoundtrack(itemAktif);
            });
        })();
    </script>
</body>
</html>
