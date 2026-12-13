<?php
$sesiAktif     = session();
$penggunaLogin = $sesiAktif->get('pengguna');
$sudahLogin    = ! empty($sesiAktif->get('access_token')) && is_array($penggunaLogin);
$adalahAdmin   = $sudahLogin && strtoupper((string) ($penggunaLogin['role'] ?? '')) === 'ADMIN';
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
    <title><?= esc($judulHalaman ?? 'Katalog Soundtrack Film & Anime') ?> — BelakangLayar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Fraunces', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        cinema: {
                            dasar: '#0B0B0D',
                            kanvas: '#131317',
                            kartu: '#1B1B21',
                            sorot: '#24242C',
                            amber: '#F59E0B',
                            amberTerang: '#FBBF24',
                            terracotta: '#E05A33',
                            teal: '#2DD4BF',
                        },
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="<?= base_url('css/belakanglayar.css') ?>">
</head>
<body class="bg-[#09090B] text-stone-100 font-sans antialiased overflow-x-hidden md:h-screen md:flex md:flex-col md:overflow-hidden min-h-screen flex flex-col">

    <!-- INDIKATOR MUAT HALAMAN HALUS (PJAX) -->
    <div id="indikator-muat-halaman" class="hidden fixed top-0 inset-x-0 h-0.5 bg-[#F59E0B] z-[60] animate-pulse" aria-hidden="true"></div>

    <?php
    $queryAktifSsr     = service('request')->getGet();
    $menuAudioAktif    = ($pathSekarang === '/' && ($queryAktifSsr['has_audio'] ?? '') === 'true');
    $menuOpeningAktif  = ($pathSekarang === '/' && strtoupper((string) ($queryAktifSsr['usage_type'] ?? '')) === 'OPENING');
    $menuEndingAktif   = ($pathSekarang === '/' && strtoupper((string) ($queryAktifSsr['usage_type'] ?? '')) === 'ENDING');
    $menuBgmAktif      = ($pathSekarang === '/' && strtoupper((string) ($queryAktifSsr['usage_type'] ?? '')) === 'BGM');
    $menuAnitrackAktif = ($pathSekarang === '/' && strtoupper((string) ($queryAktifSsr['partner_source'] ?? '')) === 'ANITRACK');
    $menuBioskopAktif  = ($pathSekarang === '/' && strtoupper((string) ($queryAktifSsr['partner_source'] ?? '')) === 'BIOSKOP');
    ?>

    <!-- TOP NAVIGATION BAR SEMI-TRANSPARAN -->
    <header class="h-16 shrink-0 bg-[#09090B]/80 backdrop-blur-xl border-b border-white/[0.06] px-3 sm:px-5 flex items-center justify-between gap-3 z-40">
        <!-- Tombol Drawer Mobile + Logo Orisinal BelakangLayar -->
        <div class="flex items-center gap-3 sm:gap-5 shrink-0">
            <button type="button" id="tombol-buka-sidebar-mobile" class="xl:hidden p-2 rounded-xl text-stone-300 hover:text-white hover:bg-white/[0.06] border border-white/[0.08] transition-colors" aria-label="Buka menu navigasi samping">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="17" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>

            <a href="<?= base_url('/') ?>" class="flex items-center gap-2.5 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F59E0B] rounded-lg pr-1">
                <span class="w-9 h-9 rounded-xl bg-[#F59E0B] text-[#09090B] flex items-center justify-center shrink-0 transition-transform duration-150 group-hover:scale-105 shadow-sm shadow-[#F59E0B]/20">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2.5" />
                        <path d="M8 15V9" />
                        <path d="M12 17V7" />
                        <path d="M16 14v-4" />
                    </svg>
                </span>
                <div class="leading-none">
                    <span class="font-display font-bold text-lg tracking-tight text-white block">BelakangLayar</span>
                    <span class="text-[10px] uppercase tracking-widest text-stone-400 hidden sm:block mt-0.5">Soundtrack Film &amp; Anime</span>
                </div>
            </a>

            <!-- Navigasi Utama -->
            <nav id="nav-utama-desktop" class="hidden lg:flex items-center gap-1 text-xs font-semibold" aria-label="Navigasi utama">
                <a href="<?= base_url('/') ?>" data-awalan-rute="/" class="px-3.5 py-1.5 rounded-full transition-colors <?= $pathSekarang === '/' ? 'bg-[#F59E0B]/15 text-[#FBBF24] border border-[#F59E0B]/25' : 'text-stone-400 hover:text-white hover:bg-white/[0.06] border border-transparent' ?>">
                    Katalog
                </a>
                <a href="<?= base_url('karya') ?>" data-awalan-rute="/karya" class="px-3.5 py-1.5 rounded-full transition-colors <?= str_starts_with($pathSekarang, '/karya') ? 'bg-[#F59E0B]/15 text-[#FBBF24] border border-[#F59E0B]/25' : 'text-stone-400 hover:text-white hover:bg-white/[0.06] border border-transparent' ?>">
                    Film &amp; Anime
                </a>
                <a href="<?= base_url('artis') ?>" data-awalan-rute="/artis" class="px-3.5 py-1.5 rounded-full transition-colors <?= str_starts_with($pathSekarang, '/artis') ? 'bg-[#F59E0B]/15 text-[#FBBF24] border border-[#F59E0B]/25' : 'text-stone-400 hover:text-white hover:bg-white/[0.06] border border-transparent' ?>">
                    Artis
                </a>
            </nav>
        </div>

        <!-- Pencarian Global -->
        <form id="form-cari-global" method="get" action="<?= base_url('/') ?>" class="flex-1 max-w-md relative min-w-0">
            <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-400 pointer-events-none">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </span>
            <input
                id="input-cari-global"
                type="search"
                name="q"
                value="<?= esc($kataCariAtas) ?>"
                placeholder="Cari soundtrack, film, anime, atau artis..."
                class="w-full h-9 rounded-full bg-white/[0.06] hover:bg-white/[0.09] focus:bg-[#16161C] border border-white/[0.08] focus:border-[#F59E0B]/60 pl-9 pr-4 text-xs sm:text-sm text-white placeholder:text-stone-500 focus:outline-none transition-colors"
            >
        </form>

        <!-- Tombol Akun -->
        <div class="flex items-center gap-2 shrink-0">
            <?php if ($sudahLogin): ?>
                <?php if ($adalahAdmin): ?>
                    <a href="<?= base_url('admin') ?>" data-awalan-rute="/admin" class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-[#E05A33]/40 bg-[#E05A33]/15 hover:bg-[#E05A33]/25 px-3 py-1 text-xs font-bold text-[#FDBA74] transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#E05A33]"></span>
                        <span>Panel Admin</span>
                    </a>
                <?php endif; ?>
                <a href="<?= base_url($adalahAdmin ? 'admin/akun' : 'dashboard') ?>" class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.05] hover:bg-white/[0.1] px-2.5 py-1 text-xs font-semibold text-white transition-colors">
                    <span class="w-6 h-6 rounded-full <?= $adalahAdmin ? 'bg-[#E05A33] text-white' : 'bg-[#F59E0B] text-[#09090B]' ?> text-[11px] font-bold flex items-center justify-center">
                        <?= esc(ambilInisialNama($penggunaLogin['full_name'] ?? $penggunaLogin['username'] ?? 'U')) ?>
                    </span>
                    <span class="hidden sm:inline max-w-[110px] truncate pr-1"><?= esc($penggunaLogin['username'] ?? 'Dashboard') ?></span>
                </a>
                <button type="button" id="tombol-buka-konfirmasi-logout" class="px-3 py-1.5 rounded-full text-xs font-semibold text-stone-400 hover:text-white hover:bg-white/[0.08] transition-colors">
                    Keluar
                </button>
                <form id="form-logout-utama" method="post" action="<?= base_url('keluar') ?>" class="hidden" data-tanpa-pjax="true"></form>
            <?php else: ?>
                <a href="<?= base_url('daftar?kembali=' . urlencode($urlKembali)) ?>" data-tautan-auth="daftar" class="hidden sm:inline-block px-3.5 py-1.5 rounded-full border border-white/15 text-xs font-semibold text-stone-200 hover:border-white/40 hover:text-white transition-colors">
                    Daftar
                </a>
                <a href="<?= base_url('masuk?kembali=' . urlencode($urlKembali)) ?>" data-tautan-auth="masuk" class="px-4 py-1.5 rounded-full bg-[#F59E0B] text-[#09090B] text-xs font-bold hover:bg-[#FBBF24] transition-colors">
                    Masuk
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- OVERLAY DRAWER SIDEBAR MOBILE -->
    <div id="overlay-sidebar-mobile" class="hidden fixed inset-0 z-40 bg-black/70 backdrop-blur-xs xl:hidden" aria-hidden="true"></div>

    <!-- WORKSPACE UTAMA (SIDEBAR TERPADU + KANVAS SINEMATIK) -->
    <div class="flex-1 flex md:min-h-0">
        <!-- Sidebar Kiri (Drawer di < xl, Rel Permanen di xl) -->
        <aside id="sidebar-kiri-belakanglayar" class="transisi-drawer fixed inset-y-0 left-0 z-50 w-64 -translate-x-full xl:static xl:translate-x-0 xl:w-64 shrink-0 flex flex-col justify-between border-r border-white/[0.06] bg-[#0D0D11] px-3.5 py-5 overflow-y-auto gulir-cinema" aria-label="Menu samping BelakangLayar">
            <div class="space-y-6">
                <!-- Header Drawer Khusus Mobile/Tablet -->
                <div class="flex items-center justify-between px-2 pb-3 border-b border-white/[0.06] xl:hidden">
                    <span class="font-display font-bold text-base text-white">Navigasi</span>
                    <button type="button" id="tombol-tutup-sidebar-mobile" class="p-1.5 rounded-lg text-stone-400 hover:text-white hover:bg-white/[0.08] transition-colors" aria-label="Tutup menu samping">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Seksi Jelajahi (khusus layar < lg di dalam drawer) -->
                <div class="lg:hidden">
                    <p class="px-2.5 text-[10px] font-bold uppercase tracking-widest text-stone-500">Jelajahi</p>
                    <div class="mt-2 space-y-1 text-[13px] font-medium">
                        <a href="<?= base_url('/') ?>" data-awalan-rute="/" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= $pathSekarang === '/' ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                            <span>Katalog Utama</span>
                        </a>
                        <a href="<?= base_url('karya') ?>" data-awalan-rute="/karya" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= str_starts_with($pathSekarang, '/karya') ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 12h18"/></svg>
                            <span>Film &amp; Anime</span>
                        </a>
                        <a href="<?= base_url('artis') ?>" data-awalan-rute="/artis" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= str_starts_with($pathSekarang, '/artis') ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="9" cy="7" r="4"/><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/></svg>
                            <span>Artis &amp; Komposer</span>
                        </a>
                    </div>
                </div>

                <!-- Seksi Pustaka Suara -->
                <div>
                    <p class="px-2.5 text-[10px] font-bold uppercase tracking-widest text-stone-500">Pustaka Suara</p>
                    <div class="mt-2 space-y-1 text-[13px] font-medium">
                        <a href="<?= base_url('/?has_audio=true') ?>" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= $menuAudioAktif ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
                            <span class="truncate">Audio Siap Putar</span>
                        </a>
                        <a href="<?= base_url('/?usage_type=OPENING') ?>" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= $menuOpeningAktif ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                            <span class="truncate">Lagu Pembuka</span>
                        </a>
                        <a href="<?= base_url('/?usage_type=ENDING') ?>" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= $menuEndingAktif ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M9 9l6 3-6 3V9z"/></svg>
                            <span class="truncate">Lagu Penutup</span>
                        </a>
                        <a href="<?= base_url('/?usage_type=BGM') ?>" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= $menuBgmAktif ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 opacity-80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h2"/><path d="M9 7v10"/><path d="M14 4v16"/><path d="M19 9v6"/></svg>
                            <span class="truncate">Musik Latar</span>
                        </a>
                    </div>
                </div>

                <!-- Seksi Koneksi Mitra -->
                <div>
                    <p class="px-2.5 text-[10px] font-bold uppercase tracking-widest text-stone-500">Koneksi Mitra</p>
                    <div class="mt-2 space-y-1 text-[13px] font-medium">
                        <a href="<?= base_url('/?partner_source=ANITRACK') ?>" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= $menuAnitrackAktif ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 text-[#2DD4BF]/85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                            <span class="truncate">AniTrack Anime</span>
                        </a>
                        <a href="<?= base_url('/?partner_source=BIOSKOP') ?>" class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl transition-colors <?= $menuBioskopAktif ? 'item-sidebar-aktif' : 'text-stone-300 hover:text-white hover:bg-white/[0.05] border border-transparent' ?>">
                            <svg class="w-4 h-4 shrink-0 text-[#E05A33]/90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 3v18"/><path d="M17 3v18"/><path d="M3 12h18"/></svg>
                            <span class="truncate">Bioskop Film</span>
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Kanvas Utama -->
        <main id="kanvas-utama-belakanglayar" data-status-login="<?= $sudahLogin ? '1' : '0' ?>" class="flex-1 bg-[#09090B] md:overflow-y-auto gulir-cinema min-w-0 pb-40 md:pb-8">
            <?php if ($pesanSukses || $pesanError): ?>
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    <?php if ($pesanSukses): ?>
                        <div class="rounded-xl border border-[#2DD4BF]/40 bg-[#2DD4BF]/10 px-4 py-3 text-xs sm:text-sm text-white">
                            <?= esc($pesanSukses) ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($pesanError): ?>
                        <div class="rounded-xl border border-[#E05A33]/50 bg-[#E05A33]/15 px-4 py-3 text-xs sm:text-sm text-white">
                            <?= esc($pesanError) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('konten') ?>

            <footer class="mt-12 mx-4 sm:mx-6 lg:mx-8 pt-6 pb-8 border-t border-white/[0.08] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-stone-400">
                <div>
                    <p class="font-display font-bold text-sm text-white">BelakangLayar</p>
                    <p class="mt-0.5">Arsip soundtrack film &amp; anime terintegrasi API mitra AniCine &amp; NontonYuk.</p>
                </div>
                <div class="flex items-center gap-4">
                    <a href="<?= base_url('mitra') ?>" class="hover:text-white">Integrasi Mitra</a>
                    <span>ANITRACK &middot; BIOSKOP</span>
                </div>
            </footer>
        </main>
    </div>

    <!-- DOCKED MINI-PLAYER RESMI YOUTUBE (Terlihat saat memutar sesuai ToS YouTube, tidak terputus saat pindah halaman) -->
    <aside id="wadah-pemutar-youtube" class="hidden fixed right-3 bottom-[154px] md:bottom-[92px] z-40 w-64 max-w-[calc(100vw-1.5rem)] rounded-2xl border border-white/15 bg-[#131317]/95 backdrop-blur-lg shadow-2xl overflow-hidden" aria-label="Pemutar YouTube durasi penuh">
        <div class="px-3 py-1.5 border-b border-white/10 flex items-center justify-between gap-2 text-[11px]">
            <span class="inline-flex items-center gap-1.5 font-semibold text-[#2DD4BF] truncate">
                <span class="w-1.5 h-1.5 rounded-full bg-[#2DD4BF] shrink-0"></span>
                <span>YouTube &middot; Durasi Penuh</span>
            </span>
            <button type="button" id="tombol-ukuran-youtube" class="px-2 py-0.5 rounded bg-white/[0.06] hover:bg-white/[0.12] text-[10px] font-semibold text-stone-300 hover:text-white transition-colors shrink-0">
                <span id="label-ukuran-youtube">Kecilkan</span>
            </button>
        </div>
        <div id="kotak-video-youtube" class="aspect-video w-full bg-black">
            <div id="target-iframe-youtube" class="w-full h-full"></div>
        </div>
    </aside>

    <!-- DRAWER ANTREAN PUTAR -->
    <aside id="panel-antrean-putar" class="hidden fixed right-3 bottom-36 md:bottom-24 z-50 w-80 max-w-[calc(100vw-1.5rem)] max-h-80 rounded-2xl border border-white/15 bg-[#1B1B21]/95 backdrop-blur-lg shadow-2xl flex-col overflow-hidden" aria-label="Antrean putar">
        <div class="px-4 py-3 border-b border-white/10 flex items-center justify-between">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#FBBF24]">Antrean Putar</h2>
                <p id="ringkasan-jumlah-antrean" class="text-[11px] text-stone-400 tabular-nums">0 trek dimuat</p>
            </div>
            <button type="button" id="tombol-tutup-antrean" class="p-1.5 rounded-lg text-stone-400 hover:text-white hover:bg-white/10" aria-label="Tutup panel antrean">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="daftar-isi-antrean" class="flex-1 overflow-y-auto gulir-cinema divide-y divide-white/[0.06] p-2 text-xs">
            <p class="p-3 text-stone-400 text-center">Tekan tombol Putar pada salah satu lagu untuk memuat antrean.</p>
        </div>
    </aside>

    <!-- PERSISTENT BOTTOM CINEMA PLAYER BAR -->
    <section id="bilah-pemutar-audio" class="fixed bottom-14 md:bottom-0 inset-x-0 md:static h-auto md:h-[82px] shrink-0 bg-[#0B0B0F]/95 backdrop-blur-xl border-t border-white/[0.08] px-3 sm:px-5 py-2.5 md:py-0 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2 md:gap-4 z-40" aria-label="Pemutar audio BelakangLayar">
        <!-- Info Trek Kiri -->
        <div class="flex items-center gap-3 min-w-0 md:w-[30%]">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-lg bg-[#1B1B21] border border-white/10 overflow-hidden shrink-0 flex items-center justify-center">
                <img id="pemutar-sampul" src="" alt="Sampul trek aktif" class="w-full h-full object-cover hidden">
                <svg id="pemutar-ikon-kosong" class="w-5 h-5 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <a id="pemutar-judul" href="<?= base_url('/') ?>" class="text-xs sm:text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                    Pilih soundtrack untuk diputar
                </a>
                <div class="flex items-center gap-2 min-w-0 mt-0.5">
                    <p id="pemutar-karya" class="text-[11px] sm:text-xs text-stone-400 truncate">
                        <?= $sudahLogin ? 'Tekan Putar pada trek dengan label Audio' : 'Masuk akun untuk memutar audio' ?>
                    </p>
                    <span id="lencana-sumber-audio" class="hidden shrink-0 px-1.5 py-0.5 rounded bg-[#F59E0B]/15 text-[10px] font-semibold text-[#FBBF24] tabular-nums"></span>
                </div>
            </div>
        </div>

        <!-- Kontrol Tengah & Seek Bar -->
        <div class="flex flex-col items-center justify-center gap-1.5 md:w-[42%] max-w-xl mx-auto w-full">
            <div class="flex items-center gap-4 sm:gap-5">
                <button type="button" id="tombol-acak-antrean" class="text-stone-400 hover:text-white transition-colors" aria-label="Acak antrean" title="Acak antrean">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>
                </button>

                <button type="button" id="tombol-lagu-sebelumnya" class="text-stone-300 hover:text-white disabled:opacity-35 transition-colors" aria-label="Lagu sebelumnya" disabled>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="19 20 9 12 19 4 19 20"/><line x1="5" y1="19" x2="5" y2="5" stroke="currentColor" stroke-width="2"/></svg>
                </button>

                <button type="button" id="tombol-play-pause-utama" class="w-9 h-9 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] hover:scale-105 disabled:opacity-40 flex items-center justify-center transition-all shadow-md" aria-label="Putar atau jeda (Spasi)" title="Putar / Jeda (Spasi)" disabled>
                    <svg id="ikon-play-utama" class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                    <svg id="ikon-pause-utama" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                </button>

                <button type="button" id="tombol-lagu-berikutnya" class="text-stone-300 hover:text-white disabled:opacity-35 transition-colors" aria-label="Lagu berikutnya" disabled>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 4 15 12 5 20 5 4"/><line x1="19" y1="5" x2="19" y2="19" stroke="currentColor" stroke-width="2"/></svg>
                </button>

                <button type="button" id="tombol-ulangi-lagu" class="text-stone-400 hover:text-white transition-colors" aria-label="Ulangi trek saat ini" title="Ulangi trek">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
                </button>
            </div>

            <div class="w-full flex items-center gap-2 pembungkus-slider-cinema">
                <span id="waktu-berjalan" class="text-[11px] text-stone-400 tabular-nums w-9 text-right">0:00</span>
                <input id="slider-progres-audio" type="range" min="0" max="100" value="0" step="0.1" class="slider-cinema flex-1" aria-label="Posisi pemutaran audio" disabled>
                <span id="waktu-total" class="text-[11px] text-stone-400 tabular-nums w-9">0:00</span>
            </div>
        </div>

        <!-- Antrean & Volume Kanan -->
        <div class="hidden md:flex items-center justify-end gap-3 md:w-[28%]">
            <button type="button" id="tombol-buka-antrean" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-white/10 bg-[#1B1B21] hover:bg-[#24242C] text-[11px] font-semibold text-stone-300 hover:text-white transition-colors" aria-label="Buka antrean putar">
                <svg class="w-3.5 h-3.5 text-[#FBBF24]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/></svg>
                <span>Antrean (<span id="angka-antrean" class="tabular-nums">0</span>)</span>
            </button>

            <button type="button" id="tombol-bisu-volume" class="text-stone-400 hover:text-white transition-colors" aria-label="Bisukan atau aktifkan suara (M)" title="Bisu (M)">
                <svg id="ikon-suara-aktif" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
                <svg id="ikon-suara-bisu" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="22" y1="9" x2="16" y2="15"/><line x1="16" y1="9" x2="22" y2="15"/></svg>
            </button>

            <div class="w-24 flex items-center pembungkus-slider-cinema">
                <input id="slider-volume-audio" type="range" min="0" max="1" step="0.02" value="0.8" class="slider-cinema w-full" style="--persen-progres: 80%;" aria-label="Volume suara">
            </div>
        </div>

        <audio id="elemen-audio-utama" preload="none" class="hidden"></audio>
    </section>

    <!-- NAVIGASI BAWAH MOBILE -->
    <nav id="nav-bawah-mobile" class="md:hidden fixed bottom-0 inset-x-0 h-14 bg-[#0B0B0F]/95 backdrop-blur-xl border-t border-white/[0.08] flex items-center justify-around text-[10px] font-semibold z-40" aria-label="Navigasi mobile">
        <a href="<?= base_url('/') ?>" data-awalan-rute="/" class="flex flex-col items-center gap-1 <?= $pathSekarang === '/' ? 'text-[#FBBF24]' : 'text-stone-400' ?>">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
            <span>Katalog</span>
        </a>
        <a href="<?= base_url('karya') ?>" data-awalan-rute="/karya" class="flex flex-col items-center gap-1 <?= str_starts_with($pathSekarang, '/karya') ? 'text-[#FBBF24]' : 'text-stone-400' ?>">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 12h18"/></svg>
            <span>Film &amp; Anime</span>
        </a>
        <a href="<?= base_url('artis') ?>" data-awalan-rute="/artis" class="flex flex-col items-center gap-1 <?= str_starts_with($pathSekarang, '/artis') ? 'text-[#FBBF24]' : 'text-stone-400' ?>">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="9" cy="7" r="4"/><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/></svg>
            <span>Artis</span>
        </a>
        <a href="<?= base_url($sudahLogin ? ($adalahAdmin ? 'admin' : 'dashboard') : 'masuk') ?>" data-awalan-rute="<?= $sudahLogin ? ($adalahAdmin ? '/admin' : '/dashboard') : '/masuk' ?>" class="flex flex-col items-center gap-1 <?= str_starts_with($pathSekarang, '/profil') || str_starts_with($pathSekarang, '/dashboard') || str_starts_with($pathSekarang, '/admin') || str_starts_with($pathSekarang, '/masuk') ? 'text-[#FBBF24]' : 'text-stone-400' ?>">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/></svg>
            <span><?= $sudahLogin ? ($adalahAdmin ? 'Admin' : 'Dashboard') : 'Masuk' ?></span>
        </a>
    </nav>

    <!-- WADAH TOAST NOTIFIKASI -->
    <div id="wadah-toast" class="fixed top-20 right-4 z-50 flex flex-col gap-2 max-w-sm pointer-events-none"></div>

    <!-- MODAL WAJIB LOGIN BELAKANG LAYAR (Gated Audio Player) -->
    <div id="modal-wajib-login" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-black/80 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="judul-modal-login">
        <div class="w-full max-w-md rounded-2xl border border-white/15 bg-[#1B1B21] p-6 sm:p-7 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img id="modal-sampul-lagu" src="" alt="Sampul trek" class="w-14 h-14 rounded-xl object-cover bg-[#131317] hidden shrink-0">
                    <div id="modal-ikon-kunci" class="w-14 h-14 rounded-xl bg-[#F59E0B]/15 text-[#FBBF24] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#FBBF24]">BelakangLayar &middot; Audio Terproteksi</p>
                        <h2 id="judul-modal-login" class="mt-0.5 font-display text-lg font-bold text-white truncate">Masuk untuk Memutar</h2>
                    </div>
                </div>

                <button type="button" id="tombol-tutup-modal-login" class="p-1.5 rounded-lg text-stone-400 hover:text-white hover:bg-white/10 transition-colors" aria-label="Tutup dialog">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <p class="mt-4 text-sm text-stone-300 leading-relaxed">
                Katalog soundtrack, biografi artis, dan linimasa adegan dapat dilihat bebas oleh pengunjung. Untuk mendengarkan audio <span id="nama-lagu-terkunci" class="font-semibold text-white"></span>, silakan masuk ke akun BelakangLayar Anda.
            </p>

            <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <a id="tautan-modal-masuk" data-tautan-auth="masuk" href="<?= base_url('masuk?kembali=' . urlencode($urlKembali)) ?>" class="flex-1 text-center px-5 py-2.5 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-sm font-bold hover:bg-[#FBBF24] transition-colors">
                    Masuk ke Akun
                </a>
                <a id="tautan-modal-daftar" data-tautan-auth="daftar" href="<?= base_url('daftar?kembali=' . urlencode($urlKembali)) ?>" class="flex-1 text-center px-5 py-2.5 rounded-xl border border-white/25 text-white text-sm font-semibold hover:border-white transition-colors">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT -->
    <div id="modal-konfirmasi-logout" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-black/75 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="judul-modal-logout">
        <div class="w-full max-w-xs rounded-2xl border border-white/15 bg-[#1B1B21] p-5 shadow-2xl">
            <h2 id="judul-modal-logout" class="font-display text-base font-bold text-white">Logout sekarang?</h2>
            <p class="mt-1.5 text-xs text-stone-400">Sesi akun Anda pada perangkat ini akan diakhiri.</p>
            <div class="mt-5 flex items-center justify-end gap-2.5">
                <button type="button" id="tombol-konfirmasi-logout-tidak" class="px-4 py-2 rounded-xl border border-white/20 text-xs font-semibold text-stone-200 hover:border-white/40 hover:text-white transition-colors">
                    Tidak
                </button>
                <button type="button" id="tombol-konfirmasi-logout-ya" class="px-4 py-2 rounded-xl bg-[#E05A33] hover:bg-[#EA6B45] text-xs font-bold text-white transition-colors">
                    Ya
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL PENDAFTARAN BERHASIL -->
    <div id="modal-daftar-berhasil" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-black/80 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="judul-modal-daftar-berhasil">
        <div class="w-full max-w-sm rounded-2xl border border-white/15 bg-[#1B1B21] p-6 shadow-2xl">
            <h2 id="judul-modal-daftar-berhasil" class="font-display text-lg font-bold text-white">Pendaftaran berhasil! Silakan login.</h2>
            <div class="mt-5 flex justify-end">
                <button type="button" id="tombol-ok-daftar-berhasil" class="px-6 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-xs sm:text-sm font-bold text-[#09090B] transition-colors">
                    OK
                </button>
            </div>
        </div>
    </div>

    <script>
        // Utilitas global toggle tampilkan sandi dengan ikon mata SVG (aman untuk PJAX)
        window.toggleSandi = function (idInput, tombol) {
            const input = document.getElementById(idInput);
            if (!input) {
                return;
            }
            const tersembunyi = input.type === 'password';
            input.type = tersembunyi ? 'text' : 'password';

            const ikonBuka  = tombol.querySelector('[data-ikon-mata="buka"]');
            const ikonTutup = tombol.querySelector('[data-ikon-mata="tutup"]');
            if (ikonBuka && ikonTutup) {
                ikonBuka.classList.toggle('hidden', tersembunyi);
                ikonTutup.classList.toggle('hidden', !tersembunyi);
            }
            tombol.setAttribute('aria-label', tersembunyi ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            tombol.setAttribute('title', tersembunyi ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        };
        window.toggleSandiDaftar = window.toggleSandi;

        (function () {
            const statusSudahLogin  = <?= $sudahLogin ? 'true' : 'false' ?>;
            const urlDasarPutar     = '<?= rtrim(base_url('putar-audio'), '/') ?>';
            const urlDasarDetail    = '<?= rtrim(base_url('soundtrack'), '/') ?>';
            const urlDasarMasuk     = '<?= base_url('masuk') ?>';
            const urlDasarDaftar    = '<?= base_url('daftar') ?>';

            const elemenAudio       = document.getElementById('elemen-audio-utama');
            const pemutarJudul      = document.getElementById('pemutar-judul');
            const pemutarKarya      = document.getElementById('pemutar-karya');
            const pemutarSampul     = document.getElementById('pemutar-sampul');
            const pemutarIkonKosong = document.getElementById('pemutar-ikon-kosong');
            const lencanaSumberAudio= document.getElementById('lencana-sumber-audio');

            const kanvasUtama       = document.getElementById('kanvas-utama-belakanglayar');
            const indikatorMuat     = document.getElementById('indikator-muat-halaman');
            const inputCariGlobal   = document.getElementById('input-cari-global');
            const navDesktop        = document.getElementById('nav-utama-desktop');
            const navMobile         = document.getElementById('nav-bawah-mobile');
            const sidebarKiri       = document.getElementById('sidebar-kiri-belakanglayar');
            const overlaySidebar    = document.getElementById('overlay-sidebar-mobile');
            const tombolBukaSidebar = document.getElementById('tombol-buka-sidebar-mobile');
            const tombolTutupSidebar= document.getElementById('tombol-tutup-sidebar-mobile');

            const tombolPlayPause   = document.getElementById('tombol-play-pause-utama');
            const ikonPlayUtama     = document.getElementById('ikon-play-utama');
            const ikonPauseUtama    = document.getElementById('ikon-pause-utama');
            const tombolSebelumnya  = document.getElementById('tombol-lagu-sebelumnya');
            const tombolBerikutnya  = document.getElementById('tombol-lagu-berikutnya');
            const tombolAcak        = document.getElementById('tombol-acak-antrean');
            const tombolUlangi      = document.getElementById('tombol-ulangi-lagu');
            const sliderProgres     = document.getElementById('slider-progres-audio');
            const teksWaktuBerjalan = document.getElementById('waktu-berjalan');
            const teksWaktuTotal    = document.getElementById('waktu-total');
            const tombolBisu        = document.getElementById('tombol-bisu-volume');
            const ikonSuaraAktif    = document.getElementById('ikon-suara-aktif');
            const ikonSuaraBisu     = document.getElementById('ikon-suara-bisu');
            const sliderVolume      = document.getElementById('slider-volume-audio');

            const panelAntrean      = document.getElementById('panel-antrean-putar');
            const tombolBukaAntrean = document.getElementById('tombol-buka-antrean');
            const tombolTutupAntrean= document.getElementById('tombol-tutup-antrean');
            const daftarIsiAntrean  = document.getElementById('daftar-isi-antrean');
            const ringkasanAntrean  = document.getElementById('ringkasan-jumlah-antrean');
            const angkaAntrean      = document.getElementById('angka-antrean');

            const modalLogin        = document.getElementById('modal-wajib-login');
            const modalSampulLagu   = document.getElementById('modal-sampul-lagu');
            const modalIkonKunci      = document.getElementById('modal-ikon-kunci');
            const namaLaguTerkunci    = document.getElementById('nama-lagu-terkunci');
            const tautanModalMasuk    = document.getElementById('tautan-modal-masuk');
            const tautanModalDaftar   = document.getElementById('tautan-modal-daftar');
            const tombolTutupModal    = document.getElementById('tombol-tutup-modal-login');
            const wadahToast          = document.getElementById('wadah-toast');

            const wadahPemutarYoutube = document.getElementById('wadah-pemutar-youtube');
            const tombolUkuranYoutube = document.getElementById('tombol-ukuran-youtube');
            const labelUkuranYoutube  = document.getElementById('label-ukuran-youtube');

            let antreanLagu         = [];
            let indeksAntreanAktif  = -1;
            let trackIdSedangAktif  = null;
            let modeAcakAktif       = false;
            let modeUlangiAktif     = false;
            let dataAudioAktif      = { durationMs: 0, isPreviewAudio: false, sourceType: '', playbackProvider: '' };
            let kontrolerPjax       = null;
            let mediaSessionTerpasang = false;

            let modePemutarAktif    = 'audio';
            let pemutarYoutube      = null;
            let promisiApiYoutube   = null;
            let timerProgresYoutube = null;
            let fallbackAudioAktif  = '';
            let ytSedangBisu        = false;
            let ytUkuranRingkas     = false;
            let targetVideoBerikutnya = '';

            const volumeTersimpan   = parseFloat(localStorage.getItem('belakanglayar_volume') || '0.8');
            let volumeTerakhir      = Number.isFinite(volumeTersimpan) ? Math.max(0, Math.min(1, volumeTersimpan)) : 0.8;
            elemenAudio.volume      = volumeTerakhir;
            sliderVolume.value      = volumeTerakhir;
            aturPersenSlider(sliderVolume, volumeTerakhir * 100);

            if (tombolUkuranYoutube && wadahPemutarYoutube && labelUkuranYoutube) {
                tombolUkuranYoutube.addEventListener('click', function () {
                    ytUkuranRingkas = !ytUkuranRingkas;
                    wadahPemutarYoutube.classList.toggle('w-64', !ytUkuranRingkas);
                    wadahPemutarYoutube.classList.toggle('w-[200px]', ytUkuranRingkas);
                    labelUkuranYoutube.textContent = ytUkuranRingkas ? 'Besarkan' : 'Kecilkan';
                });
            }

            function pastikanApiYoutubeSiap() {
                if (window.YT && typeof window.YT.Player === 'function') {
                    return Promise.resolve();
                }
                if (promisiApiYoutube) {
                    return promisiApiYoutube;
                }

                promisiApiYoutube = new Promise(function (resolve, reject) {
                    const callbackLama = window.onYouTubeIframeAPIReady;
                    window.onYouTubeIframeAPIReady = function () {
                        if (typeof callbackLama === 'function') {
                            callbackLama();
                        }
                        resolve();
                    };

                    if (!document.querySelector('script[src*="youtube.com/iframe_api"]')) {
                        const skrip   = document.createElement('script');
                        skrip.src     = 'https://www.youtube.com/iframe_api';
                        skrip.async   = true;
                        skrip.onerror = function () {
                            promisiApiYoutube = null;
                            reject(new Error('Gagal memuat YouTube IFrame API.'));
                        };
                        document.head.appendChild(skrip);
                    }
                });

                return promisiApiYoutube;
            }

            function hentikanTimerYoutube() {
                if (timerProgresYoutube !== null) {
                    clearInterval(timerProgresYoutube);
                    timerProgresYoutube = null;
                }
            }

            function hentikanPemutarYoutube() {
                hentikanTimerYoutube();
                if (pemutarYoutube && typeof pemutarYoutube.pauseVideo === 'function') {
                    try {
                        pemutarYoutube.pauseVideo();
                    } catch (err) {
                        // Abaikan jika iframe belum siap
                    }
                }
                if (wadahPemutarYoutube) {
                    wadahPemutarYoutube.classList.add('hidden');
                }
            }

            function mulaiTimerProgresYoutube() {
                hentikanTimerYoutube();
                timerProgresYoutube = setInterval(function () {
                    if (modePemutarAktif !== 'youtube' || !pemutarYoutube || typeof pemutarYoutube.getDuration !== 'function') {
                        return;
                    }
                    const durasi = pemutarYoutube.getDuration();
                    const posisi = pemutarYoutube.getCurrentTime();
                    if (!Number.isFinite(durasi) || durasi <= 0) {
                        return;
                    }
                    const persen = Math.max(0, Math.min(100, (posisi / durasi) * 100));
                    sliderProgres.value = persen.toFixed(1);
                    aturPersenSlider(sliderProgres, persen);
                    teksWaktuBerjalan.textContent = formatMenitDetik(posisi);
                    teksWaktuTotal.textContent    = formatMenitDetik(durasi);
                }, 500);
            }

            function apakahSedangMain() {
                if (modePemutarAktif === 'youtube') {
                    return Boolean(
                        pemutarYoutube
                        && typeof pemutarYoutube.getPlayerState === 'function'
                        && pemutarYoutube.getPlayerState() === 1
                    );
                }
                return !elemenAudio.paused && elemenAudio.src !== '';
            }

            function putarAtauJedaAktif() {
                if (modePemutarAktif === 'youtube') {
                    if (!pemutarYoutube || typeof pemutarYoutube.getPlayerState !== 'function') {
                        return;
                    }
                    if (pemutarYoutube.getPlayerState() === 1) {
                        pemutarYoutube.pauseVideo();
                    } else {
                        pemutarYoutube.playVideo();
                    }
                    return;
                }

                if (!elemenAudio.src) {
                    return;
                }
                if (elemenAudio.paused) {
                    elemenAudio.play();
                } else {
                    elemenAudio.pause();
                }
            }

            async function muatDanPutarYoutube(videoId, urlCadangan, judulLagu) {
                elemenAudio.pause();
                modePemutarAktif      = 'youtube';
                fallbackAudioAktif    = urlCadangan || '';
                targetVideoBerikutnya = videoId;

                if (wadahPemutarYoutube) {
                    wadahPemutarYoutube.classList.remove('hidden');
                }

                await pastikanApiYoutubeSiap();

                if (pemutarYoutube && typeof pemutarYoutube.loadVideoById === 'function') {
                    pemutarYoutube.loadVideoById(videoId);
                    mulaiTimerProgresYoutube();
                    return;
                }

                pemutarYoutube = new window.YT.Player('target-iframe-youtube', {
                    width: '100%',
                    height: '100%',
                    videoId: videoId,
                    playerVars: {
                        autoplay: 1,
                        controls: 1,
                        modestbranding: 1,
                        rel: 0,
                        playsinline: 1,
                        origin: window.location.origin,
                    },
                    events: {
                        onReady: function (ev) {
                            ev.target.setVolume(Math.round(volumeTerakhir * 100));
                            if (ytSedangBisu) {
                                ev.target.mute();
                            }
                            if (targetVideoBerikutnya && targetVideoBerikutnya !== videoId && typeof ev.target.loadVideoById === 'function') {
                                ev.target.loadVideoById(targetVideoBerikutnya);
                            } else {
                                ev.target.playVideo();
                            }
                            mulaiTimerProgresYoutube();
                        },
                        onStateChange: function (ev) {
                            if (modePemutarAktif !== 'youtube') {
                                return;
                            }
                            if (ev.data === window.YT.PlayerState.PLAYING) {
                                sinkronkanIkonPlayPause(true);
                                perbaruiLencanaDurasiAudio();
                            } else if (ev.data === window.YT.PlayerState.PAUSED || ev.data === window.YT.PlayerState.BUFFERING) {
                                if (ev.data === window.YT.PlayerState.PAUSED) {
                                    sinkronkanIkonPlayPause(false);
                                }
                            } else if (ev.data === window.YT.PlayerState.ENDED) {
                                if (modeUlangiAktif) {
                                    ev.target.seekTo(0, true);
                                    ev.target.playVideo();
                                    return;
                                }
                                const selanjutnya = pilihIndeksBerikutnya();
                                if (selanjutnya >= 0) {
                                    indeksAntreanAktif = selanjutnya;
                                    putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                                } else {
                                    sinkronkanIkonPlayPause(false);
                                }
                            }
                        },
                        onError: function () {
                            if (fallbackAudioAktif !== '') {
                                hentikanPemutarYoutube();
                                modePemutarAktif = 'audio';
                                dataAudioAktif.isPreviewAudio = true;
                                dataAudioAktif.sourceType = 'ITUNES_PREVIEW_30S';
                                elemenAudio.src = fallbackAudioAktif;
                                elemenAudio.play().catch(function () {
                                    window.tampilkanToast('Video YouTube tidak tersedia dan pratinjau audio gagal dimuat.', 'error');
                                });
                                perbaruiLencanaDurasiAudio();
                                window.tampilkanToast('Mengalihkan ke pratinjau audio cadangan untuk ' + (judulLagu || 'trek ini') + '.');
                            } else {
                                window.tampilkanToast('Video YouTube tidak dapat diputar di embed.', 'error');
                                sinkronkanIkonPlayPause(false);
                            }
                        },
                    },
                });
            }

            window.tampilkanToast = function (pesan, tipe) {
                const warnaBatas = tipe === 'error' ? 'border-[#E05A33]/60' : 'border-[#F59E0B]/50';
                const kartu      = document.createElement('div');
                kartu.className  = 'toast-muncul pointer-events-auto rounded-xl border ' + warnaBatas + ' bg-[#1B1B21]/95 backdrop-blur-md px-4 py-2.5 text-xs font-medium text-white shadow-xl';
                kartu.textContent = pesan;
                wadahToast.appendChild(kartu);

                setTimeout(function () {
                    kartu.remove();
                }, 3200);
            };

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
                modalLogin.classList.add('flex');
            }

            if (tombolTutupModal) {
                tombolTutupModal.addEventListener('click', function () {
                    modalLogin.classList.add('hidden');
                    modalLogin.classList.remove('flex');
                });
            }

            if (modalLogin) {
                modalLogin.addEventListener('click', function (e) {
                    if (e.target === modalLogin) {
                        modalLogin.classList.add('hidden');
                        modalLogin.classList.remove('flex');
                    }
                });
            }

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
                angkaAntrean.textContent = String(antreanLagu.length);
                ringkasanAntrean.textContent = antreanLagu.length + ' trek dimuat dari halaman ini';
                renderDaftarAntrean();
            }

            function renderDaftarAntrean() {
                if (antreanLagu.length === 0) {
                    daftarIsiAntrean.innerHTML = '<p class="p-3 text-stone-400 text-center">Belum ada trek audio dalam antrean.</p>';
                    return;
                }

                daftarIsiAntrean.innerHTML = '';
                antreanLagu.forEach(function (item, idx) {
                    const baris = document.createElement('button');
                    baris.type = 'button';
                    const aktif = trackIdSedangAktif !== null && String(trackIdSedangAktif) === item.trackId;
                    baris.className = 'w-full text-left px-3 py-2 rounded-lg flex items-center justify-between gap-2 transition-colors ' + (aktif ? 'bg-[#F59E0B]/15 text-[#FBBF24]' : 'text-stone-200 hover:bg-white/5');

                    const info = document.createElement('div');
                    info.className = 'min-w-0 flex-1';
                    const judul = document.createElement('p');
                    judul.className = 'font-semibold truncate';
                    judul.textContent = (idx + 1) + '. ' + item.judul;
                    const karya = document.createElement('p');
                    karya.className = 'text-[11px] text-stone-400 truncate';
                    karya.textContent = item.karya;
                    info.appendChild(judul);
                    info.appendChild(karya);

                    baris.appendChild(info);
                    baris.addEventListener('click', function () {
                        indeksAntreanAktif = idx;
                        putarItemSoundtrack(item);
                    });

                    daftarIsiAntrean.appendChild(baris);
                });
            }

            function perbaruiSorotanBarisAktif(sedangMain) {
                document.querySelectorAll('.baris-trek').forEach(function (baris) {
                    const idBaris = baris.getAttribute('data-track-id');
                    const eq      = baris.querySelector('.gelombang-aktif');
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
                tombolSebelumnya.disabled = !modeAcakAktif && indeksAntreanAktif <= 0;
                tombolBerikutnya.disabled = antreanLagu.length === 0 || (!modeAcakAktif && indeksAntreanAktif >= antreanLagu.length - 1);
            }

            function sinkronkanIkonPlayPause(sedangMain) {
                ikonPlayUtama.classList.toggle('hidden', sedangMain);
                ikonPauseUtama.classList.toggle('hidden', !sedangMain);
                perbaruiSorotanBarisAktif(sedangMain);
            }

            function pilihIndeksBerikutnya() {
                if (antreanLagu.length === 0) {
                    return -1;
                }
                if (modeAcakAktif && antreanLagu.length > 1) {
                    let acak = Math.floor(Math.random() * antreanLagu.length);
                    while (acak === indeksAntreanAktif) {
                        acak = Math.floor(Math.random() * antreanLagu.length);
                    }
                    return acak;
                }
                return indeksAntreanAktif + 1 < antreanLagu.length ? indeksAntreanAktif + 1 : -1;
            }

            function perbaruiLencanaDurasiAudio() {
                if (!lencanaSumberAudio || trackIdSedangAktif === null) {
                    return;
                }

                const durasiMetadataDetik = dataAudioAktif.durationMs > 0 ? dataAudioAktif.durationMs / 1000 : 0;
                const infoStatusDetail    = document.getElementById('status-pemutaran-detail');
                const tombolAktifDetail   = infoStatusDetail
                    ? document.querySelector('.tombol-putar-soundtrack[data-track-id="' + String(trackIdSedangAktif) + '"]')
                    : null;

                if (modePemutarAktif === 'youtube') {
                    const durYt = (pemutarYoutube && typeof pemutarYoutube.getDuration === 'function')
                        ? pemutarYoutube.getDuration()
                        : durasiMetadataDetik;
                    lencanaSumberAudio.textContent = 'Audio Penuh · YouTube';
                    lencanaSumberAudio.title       = 'Memutar trek durasi penuh secara legal melalui pemutar resmi YouTube.';
                    lencanaSumberAudio.className   = 'shrink-0 px-1.5 py-0.5 rounded bg-[#2DD4BF]/15 text-[10px] font-semibold text-[#2DD4BF] tabular-nums';
                    lencanaSumberAudio.classList.remove('hidden');

                    if (infoStatusDetail && tombolAktifDetail) {
                        const labelDurasi = durYt > 0 ? formatMenitDetik(durYt) : '-';
                        infoStatusDetail.textContent = 'Sedang memutar audio penuh (' + labelDurasi + ') via pemutar resmi YouTube — tercatat ke riwayat putar akun Anda.';
                    }
                    return;
                }

                const durasiAktualDetik = Number.isFinite(elemenAudio.duration) ? elemenAudio.duration : 0;

                if (durasiAktualDetik <= 0) {
                    if (dataAudioAktif.isPreviewAudio) {
                        lencanaSumberAudio.textContent = durasiMetadataDetik > 0
                            ? 'Pratinjau iTunes · Asli ' + formatMenitDetik(durasiMetadataDetik)
                            : 'Pratinjau iTunes';
                        lencanaSumberAudio.className = 'shrink-0 px-1.5 py-0.5 rounded bg-[#F59E0B]/15 text-[10px] font-semibold text-[#FBBF24] tabular-nums';
                        lencanaSumberAudio.classList.remove('hidden');
                    }
                    return;
                }

                // Bandingkan durasi file aktual dengan durasi metadata penuh (player tidak pernah memotong durasi)
                const adalahPratinjau = dataAudioAktif.isPreviewAudio
                    || (durasiMetadataDetik > 45 && durasiAktualDetik < durasiMetadataDetik * 0.75);

                if (adalahPratinjau) {
                    const teksAsli = durasiMetadataDetik > 0 ? ' / ' + formatMenitDetik(durasiMetadataDetik) : '';
                    lencanaSumberAudio.textContent = 'Pratinjau ' + formatMenitDetik(durasiAktualDetik) + teksAsli;
                    lencanaSumberAudio.title = 'Berkas audio dari CDN iTunes berdurasi pratinjau ' + formatMenitDetik(durasiAktualDetik) + '. Pemutar otomatis memutar penuh jika sumber URL diganti audio berdurasi lengkap.';
                    lencanaSumberAudio.className = 'shrink-0 px-1.5 py-0.5 rounded bg-[#F59E0B]/15 text-[10px] font-semibold text-[#FBBF24] tabular-nums';
                    lencanaSumberAudio.classList.remove('hidden');

                    if (infoStatusDetail && tombolAktifDetail) {
                        infoStatusDetail.textContent = 'Sedang diputar (' + formatMenitDetik(durasiAktualDetik) + ' pratinjau iTunes dari durasi penuh ' + (durasiMetadataDetik > 0 ? formatMenitDetik(durasiMetadataDetik) : '-') + ') — tercatat ke riwayat putar akun Anda.';
                    }
                } else {
                    lencanaSumberAudio.textContent = 'Audio Penuh';
                    lencanaSumberAudio.title = 'Memutar berkas audio penuh sesuai durasi aslinya.';
                    lencanaSumberAudio.className = 'shrink-0 px-1.5 py-0.5 rounded bg-[#2DD4BF]/15 text-[10px] font-semibold text-[#2DD4BF] tabular-nums';
                    lencanaSumberAudio.classList.remove('hidden');

                    if (infoStatusDetail && tombolAktifDetail) {
                        infoStatusDetail.textContent = 'Sedang memutar audio penuh (' + formatMenitDetik(durasiAktualDetik) + ') — tercatat ke riwayat putar akun Anda.';
                    }
                }
            }

            function perbaruiMediaSession(item, judulFinal) {
                if (!('mediaSession' in navigator)) {
                    return;
                }

                try {
                    const daftarArtwork = item.sampul ? [{ src: item.sampul }] : [];
                    navigator.mediaSession.metadata = new MediaMetadata({
                        title: judulFinal || item.judul || 'BelakangLayar',
                        artist: 'BelakangLayar',
                        album: item.karya || 'Soundtrack Film & Anime',
                        artwork: daftarArtwork,
                    });

                    if (!mediaSessionTerpasang) {
                        mediaSessionTerpasang = true;
                        navigator.mediaSession.setActionHandler('play', function () {
                            if (!apakahSedangMain()) {
                                putarAtauJedaAktif();
                            }
                        });
                        navigator.mediaSession.setActionHandler('pause', function () {
                            if (apakahSedangMain()) {
                                putarAtauJedaAktif();
                            }
                        });
                        navigator.mediaSession.setActionHandler('previoustrack', function () {
                            if (indeksAntreanAktif > 0) {
                                indeksAntreanAktif -= 1;
                                putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                            }
                        });
                        navigator.mediaSession.setActionHandler('nexttrack', function () {
                            const selanjutnya = pilihIndeksBerikutnya();
                            if (selanjutnya >= 0) {
                                indeksAntreanAktif = selanjutnya;
                                putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                            }
                        });
                    }
                } catch (err) {
                    // Abaikan jika browser tidak mendukung metadata MediaSession tertentu
                }
            }

            async function putarItemSoundtrack(item) {
                if (!statusSudahLogin) {
                    bukaModalWajibLogin(item.judul, item.sampul);
                    return;
                }

                try {
                    const respons = await fetch(urlDasarPutar + '/' + encodeURIComponent(item.trackId), {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (respons.status === 401) {
                        bukaModalWajibLogin(item.judul, item.sampul);
                        return;
                    }

                    const hasil = await respons.json();
                    const pakaiYoutube = hasil && hasil.data && hasil.data.playback_provider === 'YOUTUBE' && hasil.data.youtube_video_id;
                    const punyaAudioDirect = hasil && hasil.data && hasil.data.audio_url;

                    if (!respons.ok || (!pakaiYoutube && !punyaAudioDirect)) {
                        window.tampilkanToast((hasil && hasil.message) || 'Audio soundtrack tidak tersedia.', 'error');
                        return;
                    }

                    trackIdSedangAktif = item.trackId;
                    dataAudioAktif = {
                        durationMs: Number(hasil.data.duration_ms || 0),
                        isPreviewAudio: Boolean(hasil.data.is_preview_audio),
                        sourceType: hasil.data.audio_source_type || '',
                        playbackProvider: hasil.data.playback_provider || '',
                    };

                    const judulFinal         = hasil.data.track_title || item.judul;
                    pemutarJudul.textContent = judulFinal;
                    pemutarJudul.href        = urlDasarDetail + '/' + encodeURIComponent(hasil.data.slug || item.slug);
                    pemutarKarya.textContent = item.karya || 'Soundtrack';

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
                    renderDaftarAntrean();
                    perbaruiMediaSession(item, judulFinal);

                    if (pakaiYoutube) {
                        await muatDanPutarYoutube(hasil.data.youtube_video_id, hasil.data.audio_url || '', judulFinal);
                        sinkronkanIkonPlayPause(true);
                        perbaruiLencanaDurasiAudio();
                    } else {
                        hentikanPemutarYoutube();
                        modePemutarAktif = 'audio';
                        perbaruiLencanaDurasiAudio();
                        elemenAudio.src = hasil.data.audio_url;
                        await elemenAudio.play();
                        sinkronkanIkonPlayPause(true);
                        perbaruiLencanaDurasiAudio();
                    }
                } catch (err) {
                    window.tampilkanToast('Gagal memutar audio. Periksa koneksi server API.', 'error');
                }
            }

            // Kontrol pemutar & antrean
            tombolPlayPause.addEventListener('click', putarAtauJedaAktif);

            tombolSebelumnya.addEventListener('click', function () {
                if (indeksAntreanAktif > 0) {
                    indeksAntreanAktif -= 1;
                    putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                }
            });

            tombolBerikutnya.addEventListener('click', function () {
                const selanjutnya = pilihIndeksBerikutnya();
                if (selanjutnya >= 0) {
                    indeksAntreanAktif = selanjutnya;
                    putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                }
            });

            tombolAcak.addEventListener('click', function () {
                modeAcakAktif = !modeAcakAktif;
                tombolAcak.classList.toggle('text-[#FBBF24]', modeAcakAktif);
                tombolAcak.classList.toggle('text-stone-400', !modeAcakAktif);
                perbaruiTombolAntrean();
                window.tampilkanToast(modeAcakAktif ? 'Mode acak antrean diaktifkan.' : 'Mode acak antrean dimatikan.');
            });

            tombolUlangi.addEventListener('click', function () {
                modeUlangiAktif = !modeUlangiAktif;
                elemenAudio.loop = modeUlangiAktif;
                tombolUlangi.classList.toggle('text-[#FBBF24]', modeUlangiAktif);
                tombolUlangi.classList.toggle('text-stone-400', !modeUlangiAktif);
                window.tampilkanToast(modeUlangiAktif ? 'Mengulang trek saat ini.' : 'Pengulangan trek dimatikan.');
            });

            if (tombolBukaAntrean && panelAntrean) {
                tombolBukaAntrean.addEventListener('click', function () {
                    if (antreanLagu.length === 0) {
                        susunAntreanDariHalaman();
                    } else {
                        renderDaftarAntrean();
                    }
                    const sedangTertutup = panelAntrean.classList.contains('hidden');
                    panelAntrean.classList.toggle('hidden', !sedangTertutup);
                    panelAntrean.classList.toggle('flex', sedangTertutup);
                });
            }

            if (tombolTutupAntrean && panelAntrean) {
                tombolTutupAntrean.addEventListener('click', function () {
                    panelAntrean.classList.add('hidden');
                    panelAntrean.classList.remove('flex');
                });
            }

            elemenAudio.addEventListener('play', function () {
                sinkronkanIkonPlayPause(true);
            });

            elemenAudio.addEventListener('pause', function () {
                sinkronkanIkonPlayPause(false);
            });

            elemenAudio.addEventListener('loadedmetadata', function () {
                teksWaktuTotal.textContent = formatMenitDetik(elemenAudio.duration);
                perbaruiLencanaDurasiAudio();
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
                if (modeUlangiAktif) {
                    return;
                }
                const selanjutnya = pilihIndeksBerikutnya();
                if (selanjutnya >= 0) {
                    indeksAntreanAktif = selanjutnya;
                    putarItemSoundtrack(antreanLagu[indeksAntreanAktif]);
                } else {
                    sinkronkanIkonPlayPause(false);
                }
            });

            sliderProgres.addEventListener('input', function () {
                const persen = parseFloat(sliderProgres.value);
                if (modePemutarAktif === 'youtube') {
                    if (pemutarYoutube && typeof pemutarYoutube.getDuration === 'function') {
                        const durasiYt = pemutarYoutube.getDuration();
                        if (Number.isFinite(durasiYt) && durasiYt > 0) {
                            pemutarYoutube.seekTo((persen / 100) * durasiYt, true);
                            aturPersenSlider(sliderProgres, persen);
                        }
                    }
                    return;
                }
                if (!Number.isFinite(elemenAudio.duration) || elemenAudio.duration <= 0) {
                    return;
                }
                elemenAudio.currentTime = (persen / 100) * elemenAudio.duration;
                aturPersenSlider(sliderProgres, persen);
            });

            sliderVolume.addEventListener('input', function () {
                const vol = parseFloat(sliderVolume.value);
                elemenAudio.volume = vol;
                elemenAudio.muted  = vol === 0;
                ytSedangBisu       = vol === 0;
                if (pemutarYoutube && typeof pemutarYoutube.setVolume === 'function') {
                    if (vol === 0) {
                        pemutarYoutube.mute();
                    } else {
                        pemutarYoutube.unMute();
                        pemutarYoutube.setVolume(Math.round(vol * 100));
                    }
                }
                if (vol > 0) {
                    volumeTerakhir = vol;
                    localStorage.setItem('belakanglayar_volume', String(vol));
                }
                aturPersenSlider(sliderVolume, vol * 100);
                ikonSuaraAktif.classList.toggle('hidden', vol === 0);
                ikonSuaraBisu.classList.toggle('hidden', vol > 0);
            });

            function toggleBisu() {
                if (elemenAudio.muted || ytSedangBisu || elemenAudio.volume === 0) {
                    elemenAudio.muted  = false;
                    ytSedangBisu       = false;
                    elemenAudio.volume = volumeTerakhir;
                    if (pemutarYoutube && typeof pemutarYoutube.unMute === 'function') {
                        pemutarYoutube.unMute();
                        pemutarYoutube.setVolume(Math.round(volumeTerakhir * 100));
                    }
                    sliderVolume.value = volumeTerakhir;
                    aturPersenSlider(sliderVolume, volumeTerakhir * 100);
                    ikonSuaraAktif.classList.remove('hidden');
                    ikonSuaraBisu.classList.add('hidden');
                } else {
                    elemenAudio.muted  = true;
                    ytSedangBisu       = true;
                    if (pemutarYoutube && typeof pemutarYoutube.mute === 'function') {
                        pemutarYoutube.mute();
                    }
                    sliderVolume.value = 0;
                    aturPersenSlider(sliderVolume, 0);
                    ikonSuaraAktif.classList.add('hidden');
                    ikonSuaraBisu.classList.remove('hidden');
                }
            }

            tombolBisu.addEventListener('click', toggleBisu);

            // Kontrol buka/tutup drawer sidebar pada layar tablet & ponsel
            function bukaSidebarMobile() {
                if (!sidebarKiri || !overlaySidebar) {
                    return;
                }
                sidebarKiri.classList.remove('-translate-x-full');
                overlaySidebar.classList.remove('hidden');
            }

            function tutupSidebarMobile() {
                if (!sidebarKiri || !overlaySidebar) {
                    return;
                }
                sidebarKiri.classList.add('-translate-x-full');
                overlaySidebar.classList.add('hidden');
            }

            if (tombolBukaSidebar) {
                tombolBukaSidebar.addEventListener('click', bukaSidebarMobile);
            }
            if (tombolTutupSidebar) {
                tombolTutupSidebar.addEventListener('click', tutupSidebarMobile);
            }
            if (overlaySidebar) {
                overlaySidebar.addEventListener('click', tutupSidebarMobile);
            }

            // Penanganan modal konfirmasi logout & popup pendaftaran berhasil
            const modalKonfirmasiLogout   = document.getElementById('modal-konfirmasi-logout');
            const tombolLogoutYa          = document.getElementById('tombol-konfirmasi-logout-ya');
            const tombolLogoutTidak       = document.getElementById('tombol-konfirmasi-logout-tidak');
            const formLogoutUtama         = document.getElementById('form-logout-utama');
            const modalDaftarBerhasil     = document.getElementById('modal-daftar-berhasil');
            const tombolOkDaftarBerhasil  = document.getElementById('tombol-ok-daftar-berhasil');
            let urlTujuanSetelahDaftar    = urlDasarMasuk;

            function bukaModalKonfirmasiLogout() {
                if (!modalKonfirmasiLogout) {
                    return;
                }
                modalKonfirmasiLogout.classList.remove('hidden');
                modalKonfirmasiLogout.classList.add('flex');
                if (tombolLogoutTidak) {
                    tombolLogoutTidak.focus();
                }
            }

            function tutupModalKonfirmasiLogout() {
                if (!modalKonfirmasiLogout) {
                    return;
                }
                modalKonfirmasiLogout.classList.add('hidden');
                modalKonfirmasiLogout.classList.remove('flex');
            }

            function bukaModalDaftarBerhasil(urlMasukTujuan) {
                urlTujuanSetelahDaftar = urlMasukTujuan || urlDasarMasuk;
                if (!modalDaftarBerhasil) {
                    window.location.href = urlTujuanSetelahDaftar;
                    return;
                }
                modalDaftarBerhasil.classList.remove('hidden');
                modalDaftarBerhasil.classList.add('flex');
                if (tombolOkDaftarBerhasil) {
                    tombolOkDaftarBerhasil.focus();
                }
            }

            if (modalKonfirmasiLogout) {
                modalKonfirmasiLogout.addEventListener('click', function (e) {
                    if (e.target === modalKonfirmasiLogout) {
                        tutupModalKonfirmasiLogout();
                    }
                });
            }

            if (tombolLogoutTidak) {
                tombolLogoutTidak.addEventListener('click', tutupModalKonfirmasiLogout);
            }

            if (tombolLogoutYa) {
                tombolLogoutYa.addEventListener('click', function () {
                    hentikanPemutarYoutube();
                    if (elemenAudio) {
                        elemenAudio.pause();
                    }
                    tutupModalKonfirmasiLogout();
                    if (formLogoutUtama) {
                        formLogoutUtama.submit();
                    }
                });
            }

            if (tombolOkDaftarBerhasil) {
                tombolOkDaftarBerhasil.addEventListener('click', function () {
                    window.location.href = urlTujuanSetelahDaftar;
                });
            }

            // Validasi ringan client-side sebelum memanggil endpoint pendaftaran
            function validasiFormDaftarSisiKlien(username, email, sandi, konfirmasiSandi) {
                if (!username) {
                    return 'Username wajib diisi.';
                }
                if (username.length < 3 || username.length > 50) {
                    return 'Username harus terdiri dari 3 sampai 50 karakter.';
                }
                if (!email) {
                    return 'Alamat email wajib diisi.';
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    return 'Format alamat email tidak valid.';
                }
                if (!sandi) {
                    return 'Kata sandi wajib diisi.';
                }
                if (sandi.length < 8) {
                    return 'Kata sandi minimal 8 karakter.';
                }
                if (sandi !== konfirmasiSandi) {
                    return 'Konfirmasi kata sandi tidak cocok dengan kata sandi.';
                }
                return null;
            }

            function tampilkanErrorFormInline(elemenNotif, pesan) {
                if (!elemenNotif) {
                    return;
                }
                elemenNotif.textContent = pesan;
                elemenNotif.classList.remove('hidden');
            }

            // Shortcut keyboard (Spasi untuk Play/Pause, M untuk Bisu, Escape untuk tutup drawer/modal)
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    tutupSidebarMobile();
                    tutupModalKonfirmasiLogout();
                }
                const tag = (e.target && e.target.tagName) ? e.target.tagName.toUpperCase() : '';
                if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (e.target && e.target.isContentEditable)) {
                    return;
                }
                if (e.code === 'Space' && trackIdSedangAktif !== null) {
                    e.preventDefault();
                    putarAtauJedaAktif();
                } else if (e.key === 'm' || e.key === 'M') {
                    toggleBisu();
                }
            });

            // Pratinjau thumbnail YouTube otomatis pada form admin soundtrack (aman PJAX)
            document.addEventListener('input', function (e) {
                const inputYt = e.target.closest('input[data-preview-yt]');
                if (!inputYt) {
                    return;
                }
                const imgId   = inputYt.getAttribute('data-preview-yt');
                const imgEl   = document.getElementById(imgId);
                const teksEl  = document.getElementById('teks-kosong-yt-admin');
                const nilaiId = inputYt.value.trim();

                if (imgEl && /^[a-zA-Z0-9_-]{11}$/.test(nilaiId)) {
                    imgEl.src = 'https://i.ytimg.com/vi/' + nilaiId + '/hqdefault.jpg';
                    imgEl.classList.remove('hidden');
                    if (teksEl) {
                        teksEl.classList.add('hidden');
                    }
                } else if (imgEl) {
                    imgEl.classList.add('hidden');
                    if (teksEl) {
                        teksEl.classList.remove('hidden');
                    }
                }
            });

            // Aksi delegasi global (aman untuk konten yang dimuat via PJAX)
            document.addEventListener('click', function (e) {
                const tombolBukaLogout = e.target.closest('#tombol-buka-konfirmasi-logout');
                if (tombolBukaLogout) {
                    e.preventDefault();
                    bukaModalKonfirmasiLogout();
                    return;
                }

                const tombolFilterRiwayat = e.target.closest('.tombol-filter-riwayat');
                if (tombolFilterRiwayat) {
                    const tipeFilter = tombolFilterRiwayat.getAttribute('data-filter-media') || 'SEMUA';
                    document.querySelectorAll('.tombol-filter-riwayat').forEach(function (el) {
                        el.classList.remove('bg-[#F59E0B]', 'text-[#09090B]');
                        el.classList.add('text-stone-300');
                    });
                    tombolFilterRiwayat.classList.add('bg-[#F59E0B]', 'text-[#09090B]');
                    tombolFilterRiwayat.classList.remove('text-stone-300');

                    document.querySelectorAll('.baris-riwayat-media').forEach(function (baris) {
                        const mediaBaris = baris.getAttribute('data-media-type');
                        baris.classList.toggle('hidden', tipeFilter !== 'SEMUA' && mediaBaris !== tipeFilter);
                    });
                    return;
                }

                const tombolToggleFilter = e.target.closest('#tombol-toggle-filter-lanjut');
                if (tombolToggleFilter) {
                    const panelFilter = document.getElementById('panel-filter-lanjut');
                    if (panelFilter) {
                        panelFilter.classList.toggle('hidden');
                    }
                    return;
                }

                const tombolSalin = e.target.closest('.tombol-salin-tautan');
                if (tombolSalin) {
                    const urlSalin = tombolSalin.getAttribute('data-url') || window.location.href;
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(urlSalin).then(function () {
                            window.tampilkanToast('Tautan berhasil disalin ke papan klip.');
                        });
                    } else {
                        window.tampilkanToast('Salin URL dari bilah alamat browser.');
                    }
                    return;
                }

                const tombolPutar = e.target.closest('.tombol-putar-soundtrack');
                if (tombolPutar) {
                    e.preventDefault();
                    susunAntreanDariHalaman();

                    const idDipilih = tombolPutar.getAttribute('data-track-id');
                    indeksAntreanAktif = antreanLagu.findIndex(function (item) {
                        return item.trackId === idDipilih;
                    });

                    const itemAktif = indeksAntreanAktif >= 0
                        ? antreanLagu[indeksAntreanAktif]
                        : {
                            trackId: idDipilih,
                            slug: tombolPutar.getAttribute('data-track-slug') || idDipilih,
                            judul: tombolPutar.getAttribute('data-track-title') || 'Soundtrack',
                            karya: tombolPutar.getAttribute('data-media-title') || '',
                            sampul: tombolPutar.getAttribute('data-cover-url') || '',
                        };

                    putarItemSoundtrack(itemAktif);
                    return;
                }

                // PJAX Soft Navigation untuk tautan internal agar musik tetap berjalan saat pindah halaman
                if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                    return;
                }

                const tautan = e.target.closest('a[href]');
                if (!tautan || !apakahBolehPjax(tautan)) {
                    return;
                }

                e.preventDefault();
                if (tautan.href === window.location.href && !tautan.hasAttribute('data-paksa-muat')) {
                    if (kanvasUtama) {
                        kanvasUtama.scrollTop = 0;
                    }
                    return;
                }

                navigasiHalus(tautan.href, true);
            });

            // Penanganan AJAX form login & daftar (tanpa reload halaman bila validasi/kredensial gagal)
            document.addEventListener('submit', async function (e) {
                const formMasuk = e.target.closest('#form-masuk-akun');
                if (formMasuk) {
                    e.preventDefault();
                    const kotakError   = document.getElementById('notifikasi-error-masuk');
                    const inputId      = document.getElementById('input-identifier');
                    const inputSandi   = document.getElementById('input-password');
                    const tombolKirim  = document.getElementById('tombol-submit-masuk');

                    if (kotakError) {
                        kotakError.classList.add('hidden');
                        kotakError.textContent = '';
                    }

                    const nilaiIdentitas = inputId ? inputId.value.trim() : '';
                    const nilaiSandi     = inputSandi ? inputSandi.value : '';
                    if (!nilaiIdentitas || !nilaiSandi) {
                        tampilkanErrorFormInline(kotakError, 'Email atau username dan password wajib diisi.');
                        if (inputSandi) {
                            inputSandi.value = '';
                            inputSandi.focus();
                        }
                        return;
                    }

                    const teksAsli = tombolKirim ? tombolKirim.textContent : 'Masuk Sekarang';
                    if (tombolKirim) {
                        tombolKirim.disabled    = true;
                        tombolKirim.textContent = 'Memproses...';
                    }

                    try {
                        const respons = await fetch(formMasuk.getAttribute('action'), {
                            method: 'POST',
                            body: new FormData(formMasuk),
                            credentials: 'same-origin',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        });
                        const hasil = await respons.json().catch(function () { return {}; });

                        if (respons.ok && hasil.redirect_url) {
                            window.location.href = hasil.redirect_url;
                            return;
                        }

                        tampilkanErrorFormInline(kotakError, hasil.message || 'Email atau password salah.');
                        if (inputSandi) {
                            inputSandi.value = '';
                            inputSandi.focus();
                        }
                    } catch (err) {
                        tampilkanErrorFormInline(kotakError, 'Gagal terhubung ke server. Silakan coba lagi.');
                        if (inputSandi) {
                            inputSandi.value = '';
                        }
                    } finally {
                        if (tombolKirim) {
                            tombolKirim.disabled    = false;
                            tombolKirim.textContent = teksAsli;
                        }
                    }
                    return;
                }

                const formDaftar = e.target.closest('#form-daftar-akun');
                if (formDaftar) {
                    e.preventDefault();
                    const kotakError        = document.getElementById('notifikasi-error-daftar');
                    const inputUsername     = document.getElementById('daftar-username');
                    const inputEmail        = document.getElementById('daftar-email');
                    const inputSandi        = document.getElementById('daftar-password');
                    const inputKonfirmasi   = document.getElementById('daftar-password-confirm');
                    const tombolKirim       = document.getElementById('tombol-submit-daftar');

                    if (kotakError) {
                        kotakError.classList.add('hidden');
                        kotakError.textContent = '';
                    }

                    const nilaiUsername   = inputUsername ? inputUsername.value.trim() : '';
                    const nilaiEmail      = inputEmail ? inputEmail.value.trim() : '';
                    const nilaiSandi      = inputSandi ? inputSandi.value : '';
                    const nilaiKonfirmasi = inputKonfirmasi ? inputKonfirmasi.value : '';

                    const pesanValidasi = validasiFormDaftarSisiKlien(nilaiUsername, nilaiEmail, nilaiSandi, nilaiKonfirmasi);
                    if (pesanValidasi) {
                        tampilkanErrorFormInline(kotakError, pesanValidasi);
                        if (inputSandi) {
                            inputSandi.value = '';
                        }
                        if (inputKonfirmasi) {
                            inputKonfirmasi.value = '';
                        }
                        return;
                    }

                    const teksAsli = tombolKirim ? tombolKirim.textContent : 'Daftar Akun';
                    if (tombolKirim) {
                        tombolKirim.disabled    = true;
                        tombolKirim.textContent = 'Mendaftarkan...';
                    }

                    try {
                        const respons = await fetch(formDaftar.getAttribute('action'), {
                            method: 'POST',
                            body: new FormData(formDaftar),
                            credentials: 'same-origin',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                            },
                        });
                        const hasil = await respons.json().catch(function () { return {}; });

                        if (respons.ok) {
                            bukaModalDaftarBerhasil(hasil.redirect_url || urlDasarMasuk);
                            return;
                        }

                        tampilkanErrorFormInline(kotakError, hasil.message || 'Pendaftaran gagal. Periksa kembali isian Anda.');
                        if (inputSandi) {
                            inputSandi.value = '';
                        }
                        if (inputKonfirmasi) {
                            inputKonfirmasi.value = '';
                        }
                    } catch (err) {
                        tampilkanErrorFormInline(kotakError, 'Gagal terhubung ke server. Silakan coba lagi.');
                        if (inputSandi) {
                            inputSandi.value = '';
                        }
                        if (inputKonfirmasi) {
                            inputKonfirmasi.value = '';
                        }
                    } finally {
                        if (tombolKirim) {
                            tombolKirim.disabled    = false;
                            tombolKirim.textContent = teksAsli;
                        }
                    }
                    return;
                }

                // PJAX untuk form pencarian & filter GET agar audio tetap bermain
                const formulir = e.target.closest('form');
                if (!formulir || formulir.method.toLowerCase() !== 'get' || formulir.hasAttribute('data-tanpa-pjax')) {
                    return;
                }

                try {
                    const urlAksi = new URL(formulir.getAttribute('action') || window.location.href, window.location.href);
                    if (urlAksi.origin !== window.location.origin) {
                        return;
                    }

                    e.preventDefault();
                    const parameter = new URLSearchParams(new FormData(formulir));
                    urlAksi.search = parameter.toString();
                    navigasiHalus(urlAksi.toString(), true);
                } catch (err) {
                    // Biarkan submit normal jika URL tidak valid
                }
            });

            function apakahBolehPjax(tautan) {
                if (tautan.hasAttribute('download') || tautan.hasAttribute('data-tanpa-pjax')) {
                    return false;
                }
                const targetTab = (tautan.getAttribute('target') || '').trim().toLowerCase();
                if (targetTab !== '' && targetTab !== '_self') {
                    return false;
                }

                let urlTujuan;
                try {
                    urlTujuan = new URL(tautan.href, window.location.href);
                } catch (err) {
                    return false;
                }

                if (urlTujuan.origin !== window.location.origin) {
                    return false;
                }
                if (urlTujuan.pathname === window.location.pathname && urlTujuan.search === window.location.search && urlTujuan.hash !== '') {
                    return false;
                }
                if (urlTujuan.pathname.indexOf('/putar-audio/') !== -1 || urlTujuan.pathname.endsWith('/keluar')) {
                    return false;
                }

                return true;
            }

            function perbaruiStatusNavigasiDanAuth(urlObj) {
                const pathTujuan = urlObj.pathname;
                const penuhTujuan = urlObj.pathname + urlObj.search;

                if (navDesktop) {
                    navDesktop.querySelectorAll('a[data-awalan-rute]').forEach(function (tautan) {
                        const awalan = tautan.getAttribute('data-awalan-rute');
                        const aktif = awalan === '/'
                            ? (pathTujuan === '/' || pathTujuan === '')
                            : pathTujuan.startsWith(awalan);

                        tautan.classList.remove(
                            'bg-[#F59E0B]/15',
                            'text-[#FBBF24]',
                            'border-[#F59E0B]/25',
                            'border-transparent',
                            'text-stone-400',
                            'hover:text-white',
                            'hover:bg-white/[0.06]'
                        );
                        if (aktif) {
                            tautan.classList.add('bg-[#F59E0B]/15', 'text-[#FBBF24]', 'border-[#F59E0B]/25');
                        } else {
                            tautan.classList.add('text-stone-400', 'hover:text-white', 'hover:bg-white/[0.06]', 'border-transparent');
                        }
                    });
                }

                if (navMobile) {
                    navMobile.querySelectorAll('a[data-awalan-rute]').forEach(function (tautan) {
                        const awalan = tautan.getAttribute('data-awalan-rute');
                        const aktif = awalan === '/'
                            ? (pathTujuan === '/' || pathTujuan === '')
                            : (awalan === '/masuk'
                                ? (pathTujuan.startsWith('/masuk') || pathTujuan.startsWith('/daftar'))
                                : pathTujuan.startsWith(awalan));

                        tautan.classList.toggle('text-[#FBBF24]', aktif);
                        tautan.classList.toggle('text-stone-400', !aktif);
                    });
                }

                if (sidebarKiri) {
                    sidebarKiri.querySelectorAll('a[href]').forEach(function (tautan) {
                        try {
                            if (tautan.hasAttribute('data-tautan-auth') || tautan.classList.contains('inline-flex')) {
                                return;
                            }

                            const urlItem = new URL(tautan.href, window.location.href);
                            const awalan  = tautan.getAttribute('data-awalan-rute');
                            let aktif     = false;

                            if (awalan) {
                                aktif = awalan === '/'
                                    ? (pathTujuan === '/' && urlObj.search === '')
                                    : pathTujuan.startsWith(awalan);
                            } else {
                                aktif = (urlItem.pathname + urlItem.search) === penuhTujuan && urlItem.search !== '';
                            }

                            tautan.classList.remove(
                                'item-sidebar-aktif',
                                'text-stone-300',
                                'hover:text-white',
                                'hover:bg-white/[0.05]',
                                'border',
                                'border-transparent'
                            );
                            if (aktif) {
                                tautan.classList.add('item-sidebar-aktif');
                            } else {
                                tautan.classList.add('text-stone-300', 'hover:text-white', 'hover:bg-white/[0.05]', 'border', 'border-transparent');
                            }
                        } catch (err) {
                            // Abaikan tautan tidak valid
                        }
                    });
                }

                // Sinkronkan input pencarian atas dan parameter kembali pada tautan Masuk/Daftar
                if (inputCariGlobal) {
                    inputCariGlobal.value = pathTujuan === '/' ? (urlObj.searchParams.get('q') || '') : '';
                }

                const nilaiKembali = pathTujuan + urlObj.search;
                if (!pathTujuan.startsWith('/masuk') && !pathTujuan.startsWith('/daftar')) {
                    document.querySelectorAll('[data-tautan-auth]').forEach(function (tautanAuth) {
                        const jenis = tautanAuth.getAttribute('data-tautan-auth');
                        const dasar = jenis === 'daftar' ? urlDasarDaftar : urlDasarMasuk;
                        tautanAuth.href = dasar + '?kembali=' + encodeURIComponent(nilaiKembali);
                    });
                }
            }

            async function navigasiHalus(urlTujuan, dorongHistori) {
                if (!kanvasUtama) {
                    window.location.href = urlTujuan;
                    return;
                }

                if (kontrolerPjax) {
                    kontrolerPjax.abort();
                }
                kontrolerPjax = new AbortController();

                if (indikatorMuat) {
                    indikatorMuat.classList.remove('hidden');
                }

                let timerLambat = null;
                if (String(urlTujuan).indexOf('/karya/film/') !== -1) {
                    timerLambat = setTimeout(function () {
                        window.tampilkanToast('Menyalakan server bioskop NontonYuk...');
                    }, 1500);
                }

                try {
                    const respons = await fetch(urlTujuan, {
                        credentials: 'same-origin',
                        signal: kontrolerPjax.signal,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html',
                        },
                    });

                    const tipeKonten = respons.headers.get('content-type') || '';
                    if (!tipeKonten.includes('text/html')) {
                        window.location.href = urlTujuan;
                        return;
                    }

                    const teksHtml    = await respons.text();
                    const parser      = new DOMParser();
                    const dokumenBaru = parser.parseFromString(teksHtml, 'text/html');
                    const kanvasBaru  = dokumenBaru.getElementById('kanvas-utama-belakanglayar');

                    if (!kanvasBaru) {
                        window.location.href = urlTujuan;
                        return;
                    }

                    // Jika status login berubah di server (misalnya sesi berakhir), lakukan reload penuh
                    const statusLoginBaru = kanvasBaru.getAttribute('data-status-login');
                    if (statusLoginBaru !== null && statusLoginBaru !== (statusSudahLogin ? '1' : '0')) {
                        window.location.href = respons.url || urlTujuan;
                        return;
                    }

                    const urlFinalString = respons.url || urlTujuan;
                    kanvasUtama.innerHTML = kanvasBaru.innerHTML;
                    document.title        = dokumenBaru.title || document.title;

                    if (dorongHistori && window.location.href !== urlFinalString) {
                        window.history.pushState({ urlPjax: urlFinalString }, '', urlFinalString);
                    }

                    kanvasUtama.scrollTop = 0;
                    window.scrollTo(0, 0);
                    tutupSidebarMobile();

                    perbaruiStatusNavigasiDanAuth(new URL(urlFinalString, window.location.href));

                    // Jika belum ada musik berjalan, perbarui antrean dari halaman baru; jika musik sedang main, jaga antrean tetap utuh
                    if (trackIdSedangAktif === null) {
                        susunAntreanDariHalaman();
                    }

                    perbaruiSorotanBarisAktif(apakahSedangMain());
                    perbaruiLencanaDurasiAudio();
                    if (typeof window.inisialisasiPencarianMitraBelakangLayar === 'function') {
                        window.inisialisasiPencarianMitraBelakangLayar();
                    }
                    bersihkanFieldAuthAwal();
                } catch (err) {
                    if (err && err.name === 'AbortError') {
                        return;
                    }
                    window.location.href = urlTujuan;
                } finally {
                    if (timerLambat) {
                        clearTimeout(timerLambat);
                    }
                    if (indikatorMuat) {
                        indikatorMuat.classList.add('hidden');
                    }
                }
            }

            window.addEventListener('popstate', function () {
                navigasiHalus(window.location.href, false);
            });

            // Muat ulang paksa halaman terproteksi saat diakses lewat tombol Back (bfcache)
            window.addEventListener('pageshow', function (ev) {
                const ruteTerproteksi = /^\/(dashboard|profil|profile|admin)(\/|$)/.test(window.location.pathname);
                if (!ruteTerproteksi) {
                    return;
                }
                const navigasiEntri = (window.performance && window.performance.getEntriesByType)
                    ? window.performance.getEntriesByType('navigation')[0]
                    : null;
                const dariBackForward = Boolean(navigasiEntri && navigasiEntri.type === 'back_forward');
                if (ev.persisted || dariBackForward) {
                    window.location.reload();
                }
            });

            // Modul pencarian & katalog gabungan API Mitra (AniCine + NontonYuk) dengan loading "Menyalakan server..." & retry
            window.inisialisasiPencarianMitraBelakangLayar = function () {
                const wadahCari = document.querySelector('[data-pencarian-mitra="true"]');
                if (wadahCari) {
                    jalankanPencarianMitra(wadahCari);
                }

                const wadahBioskopTambahan = document.querySelector('[data-panel-bioskop-tambahan="true"]');
                if (wadahBioskopTambahan) {
                    muatPanelBioskopTambahan(wadahBioskopTambahan);
                }
            };

            function buatElemenKartuMitra(item, urlDasarApp) {
                const adalahFilm = String(item.media_type || '').toUpperCase() === 'FILM';
                const pathDetail = String(item.detail_path || ('/karya/' + (item.work_id || 0))).replace(/^\/+/, '');
                const tautan     = document.createElement('a');
                tautan.href      = urlDasarApp + pathDetail;
                tautan.className = 'group rounded-2xl border border-white/[0.08] bg-white/[0.03] hover:bg-white/[0.07] p-3 transition-colors flex flex-col justify-between h-full';

                const atas = document.createElement('div');
                const bingkai = document.createElement('div');
                bingkai.className = 'relative aspect-[3/4] rounded-xl overflow-hidden bg-[#14141A] border border-white/[0.06] mb-3';

                if (item.poster_url) {
                    const img = document.createElement('img');
                    img.src = item.poster_url;
                    img.alt = item.title || 'Poster karya';
                    img.loading = 'lazy';
                    img.className = 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300';
                    bingkai.appendChild(img);
                } else {
                    const kosong = document.createElement('div');
                    kosong.className = 'w-full h-full flex items-center justify-center p-3 text-center text-xs font-semibold text-stone-400';
                    kosong.textContent = item.title || '-';
                    bingkai.appendChild(kosong);
                }

                const gradasi = document.createElement('div');
                gradasi.className = 'pointer-events-none absolute inset-0 bg-gradient-to-t from-black/85 via-transparent to-transparent';
                bingkai.appendChild(gradasi);

                const wadahBadge = document.createElement('div');
                wadahBadge.className = 'absolute top-2 left-2 flex flex-wrap gap-1.5';
                const badgeMedia = document.createElement('span');
                badgeMedia.className = 'px-2 py-0.5 rounded-md bg-black/80 text-[10px] font-bold ' + (adalahFilm ? 'text-[#E05A33]' : 'text-[#2DD4BF]');
                badgeMedia.textContent = item.label_media || (adalahFilm ? 'Film' : 'Anime');
                wadahBadge.appendChild(badgeMedia);

                if (item.age_rating || item.rating_code) {
                    const badgeRating = document.createElement('span');
                    badgeRating.className = 'px-1.5 py-0.5 rounded-md bg-black/75 text-[10px] font-semibold text-stone-200';
                    badgeRating.textContent = item.age_rating || item.rating_code;
                    wadahBadge.appendChild(badgeRating);
                }
                bingkai.appendChild(wadahBadge);

                const infoBawah = document.createElement('div');
                infoBawah.className = 'absolute bottom-2 left-2 right-2 flex items-center justify-between text-[11px] text-white/85 tabular-nums';
                const spanTahun = document.createElement('span');
                spanTahun.textContent = item.release_year ? String(item.release_year) : '-';
                const spanSkor = document.createElement('span');
                const nilaiSkor = item.score !== undefined && item.score !== null ? item.score : item.vote_average;
                spanSkor.className = 'text-[#FBBF24] font-semibold';
                spanSkor.textContent = nilaiSkor ? '★ ' + Number(nilaiSkor).toFixed(1) : '';
                infoBawah.appendChild(spanTahun);
                infoBawah.appendChild(spanSkor);
                bingkai.appendChild(infoBawah);

                atas.appendChild(bingkai);

                const judul = document.createElement('h3');
                judul.className = 'text-sm font-bold text-white line-clamp-2 group-hover:text-[#FBBF24] transition-colors';
                judul.textContent = item.title || '-';
                atas.appendChild(judul);

                const subjudul = document.createElement('p');
                subjudul.className = 'mt-1 text-[11px] text-stone-400 truncate';
                subjudul.textContent = item.format_or_genre || item.type_name || '-';
                atas.appendChild(subjudul);

                const kaki = document.createElement('p');
                kaki.className = 'mt-2.5 pt-2 border-t border-white/[0.06] text-[11px] font-semibold tabular-nums ' + (Number(item.total_tracks || 0) > 0 ? 'text-[#FBBF24]' : 'text-stone-400');
                kaki.textContent = Number(item.total_tracks || 0) > 0
                    ? (item.total_tracks + ' soundtrack')
                    : 'Lihat detail';

                tautan.appendChild(atas);
                tautan.appendChild(kaki);

                return tautan;
            }

            async function fetchDenganBatasWaktu(url, timeoutMs) {
                const pengontrol = new AbortController();
                const timer      = setTimeout(function () {
                    pengontrol.abort();
                }, timeoutMs);

                try {
                    const respons = await fetch(url, {
                        signal: pengontrol.signal,
                        headers: { 'Accept': 'application/json' },
                    });
                    const isi = await respons.json().catch(function () {
                        return {};
                    });
                    return { ok: respons.ok, status: respons.status, isi: isi };
                } finally {
                    clearTimeout(timer);
                }
            }

            function jalankanPencarianMitra(wadah) {
                const urlDasarApp = '<?= rtrim(base_url('/'), '/') ?>/';
                const urlProxy    = wadah.getAttribute('data-url-proxy-cari') || (urlDasarApp + 'api-proxy/cari-mitra');
                const kataKunci   = wadah.getAttribute('data-kata-kunci') || '';
                const tipeMedia   = (wadah.getAttribute('data-tipe-media') || '').toUpperCase();
                const tahunRilis  = wadah.getAttribute('data-tahun-rilis') || '';
                const halaman     = wadah.getAttribute('data-halaman') || '1';
                const batas       = wadah.getAttribute('data-batas') || '12';

                const areaStatus  = wadah.querySelector('[data-area-status-mitra]');
                const areaGrid    = wadah.querySelector('[data-area-grid-mitra]');
                const areaKosong  = wadah.querySelector('[data-area-kosong-mitra]');
                const areaPager   = wadah.querySelector('[data-area-pager-mitra]');
                const hitungBadge = wadah.querySelector('[data-hitung-mitra]');

                if (!areaStatus || !areaGrid) {
                    return;
                }

                const pakaiAnicine   = (tipeMedia === '' || tipeMedia === 'ANIME');
                const pakaiNontonYuk = (tipeMedia === '' || tipeMedia === 'FILM');

                const statusState = {
                    anicine: { aktif: pakaiAnicine, loading: pakaiAnicine, error: null, data: [], total: 0, totalPages: 1 },
                    nontonyuk: { aktif: pakaiNontonYuk, loading: pakaiNontonYuk, error: null, data: [], total: 0, totalPages: 1 },
                };

                function renderUlang() {
                    // Render status loading / error per sumber API
                    areaStatus.innerHTML = '';

                    if (statusState.anicine.aktif && statusState.anicine.loading) {
                        areaStatus.appendChild(buatKotakStatus('Memuat daftar Anime dari AniCine...', 'loading', null));
                    } else if (statusState.anicine.aktif && statusState.anicine.error) {
                        areaStatus.appendChild(buatKotakStatus(statusState.anicine.error, 'error', function () {
                            muatSumber('anicine');
                        }));
                    }

                    if (statusState.nontonyuk.aktif && statusState.nontonyuk.loading) {
                        areaStatus.appendChild(buatKotakStatus('Menyalakan server... (API Film Bioskop NontonYuk dapat membutuhkan waktu hingga 30 detik)', 'loading', null));
                    } else if (statusState.nontonyuk.aktif && statusState.nontonyuk.error) {
                        areaStatus.appendChild(buatKotakStatus(statusState.nontonyuk.error, 'error', function () {
                            muatSumber('nontonyuk');
                        }));
                    }

                    // Gabungkan hasil yang sudah masuk (meskipun sumber lain masih loading atau gagal)
                    const daftarGabung = [];
                    const dataA = statusState.anicine.data;
                    const dataF = statusState.nontonyuk.data;
                    const maks  = Math.max(dataA.length, dataF.length);

                    for (let i = 0; i < maks; i++) {
                        if (dataA[i]) {
                            daftarGabung.push(dataA[i]);
                        }
                        if (dataF[i]) {
                            daftarGabung.push(dataF[i]);
                        }
                    }

                    areaGrid.innerHTML = '';
                    daftarGabung.forEach(function (item) {
                        areaGrid.appendChild(buatElemenKartuMitra(item, urlDasarApp));
                    });

                    const masihLoading = statusState.anicine.loading || statusState.nontonyuk.loading;
                    const adaError     = Boolean(statusState.anicine.error || statusState.nontonyuk.error);

                    if (hitungBadge) {
                        const totalGabungan = Number(statusState.anicine.total || 0) + Number(statusState.nontonyuk.total || 0);
                        hitungBadge.textContent = totalGabungan.toLocaleString('id-ID') + ' karya';
                    }

                    if (areaKosong) {
                        const tampilKosong = !masihLoading && daftarGabung.length === 0 && !adaError;
                        areaKosong.classList.toggle('hidden', !tampilKosong);
                    }

                    if (areaPager) {
                        const maksHalaman = Math.max(statusState.anicine.totalPages || 1, statusState.nontonyuk.totalPages || 1);
                        areaPager.classList.toggle('hidden', maksHalaman <= 1);
                    }
                }

                function buatKotakStatus(pesan, tipe, aksiCobaLagi) {
                    const kotak = document.createElement('div');
                    kotak.className = tipe === 'error'
                        ? 'rounded-xl border border-[#E05A33]/45 bg-[#E05A33]/10 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-white'
                        : 'rounded-xl border border-[#F59E0B]/30 bg-[#F59E0B]/10 px-4 py-3 flex items-center gap-3 text-xs text-stone-200';

                    const kiri = document.createElement('div');
                    kiri.className = 'flex items-center gap-2.5';

                    if (tipe === 'loading') {
                        const spinner = document.createElement('span');
                        spinner.className = 'w-3.5 h-3.5 rounded-full border-2 border-[#F59E0B] border-t-transparent animate-spin shrink-0';
                        kiri.appendChild(spinner);
                    }

                    const teks = document.createElement('span');
                    teks.textContent = pesan;
                    kiri.appendChild(teks);
                    kotak.appendChild(kiri);

                    if (typeof aksiCobaLagi === 'function') {
                        const tombol = document.createElement('button');
                        tombol.type = 'button';
                        tombol.className = 'px-3.5 py-1.5 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] font-bold text-xs shrink-0 transition-colors';
                        tombol.textContent = 'Coba Lagi';
                        tombol.addEventListener('click', aksiCobaLagi);
                        kotak.appendChild(tombol);
                    }

                    return kotak;
                }

                async function muatSumber(namaSumber) {
                    const st = statusState[namaSumber];
                    if (!st || !st.aktif) {
                        return;
                    }

                    st.loading = true;
                    st.error   = null;
                    renderUlang();

                    const param = new URLSearchParams({
                        sumber: namaSumber,
                        q: kataKunci,
                        page: halaman,
                        limit: batas,
                        release_year: tahunRilis,
                    });

                    const timeoutMs = namaSumber === 'nontonyuk' ? 32000 : 16000;

                    try {
                        const res = await fetchDenganBatasWaktu(urlProxy + '?' + param.toString(), timeoutMs);
                        if (!res.ok) {
                            st.error = (res.isi && res.isi.message)
                                ? res.isi.message
                                : (namaSumber === 'nontonyuk'
                                    ? 'Server API bioskop NontonYuk gagal merespons.'
                                    : 'Server API anime AniCine gagal merespons.');
                            st.data  = [];
                        } else {
                            st.data       = Array.isArray(res.isi.data) ? res.isi.data : [];
                            st.total      = (res.isi.pagination && Number(res.isi.pagination.total)) || st.data.length;
                            st.totalPages = (res.isi.pagination && Number(res.isi.pagination.total_pages)) || 1;
                        }
                    } catch (err) {
                        st.error = namaSumber === 'nontonyuk'
                            ? 'Waktu tunggu habis (30 detik) saat menyalakan server API bioskop NontonYuk.'
                            : 'Gagal terhubung ke API anime AniCine.';
                        st.data = [];
                    } finally {
                        st.loading = false;
                        renderUlang();
                    }
                }

                if (pakaiAnicine) {
                    muatSumber('anicine');
                }
                if (pakaiNontonYuk) {
                    muatSumber('nontonyuk');
                }
            }

            async function muatPanelBioskopTambahan(wadah) {
                const urlDasarApp = '<?= rtrim(base_url('/'), '/') ?>/';
                const wadahRekom  = wadah.querySelector('[data-area-rekomendasi-bioskop]');
                const wadahStudio = wadah.querySelector('[data-area-studio-bioskop]');

                async function muatRekomendasi() {
                    if (!wadahRekom) {
                        return;
                    }
                    wadahRekom.innerHTML = '<div class="rounded-xl border border-[#F59E0B]/30 bg-[#F59E0B]/10 px-4 py-3 flex items-center gap-2.5 text-xs text-stone-200"><span class="w-3.5 h-3.5 rounded-full border-2 border-[#F59E0B] border-t-transparent animate-spin"></span><span>Menyalakan server... memuat rekomendasi film NontonYuk</span></div>';

                    try {
                        const res = await fetchDenganBatasWaktu(urlDasarApp + 'api-proxy/bioskop-rekomendasi', 32000);
                        if (!res.ok || !Array.isArray(res.isi.data)) {
                            throw new Error((res.isi && res.isi.message) || 'Gagal memuat rekomendasi film.');
                        }
                        if (res.isi.data.length === 0) {
                            wadahRekom.innerHTML = '<p class="text-xs text-stone-400">Belum ada rekomendasi film saat ini.</p>';
                            return;
                        }
                        const grid = document.createElement('div');
                        grid.className = 'grid grid-cols-2 sm:grid-cols-4 gap-4';
                        res.isi.data.forEach(function (film) {
                            grid.appendChild(buatElemenKartuMitra(film, urlDasarApp));
                        });
                        wadahRekom.innerHTML = '';
                        wadahRekom.appendChild(grid);
                    } catch (err) {
                        wadahRekom.innerHTML = '';
                        const wrap = document.createElement('div');
                        wrap.className = 'rounded-xl border border-[#E05A33]/45 bg-[#E05A33]/10 px-4 py-3 flex items-center justify-between gap-3 text-xs text-white';
                        const teks = document.createElement('span');
                        teks.textContent = err.message || 'Gagal memuat rekomendasi film.';
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'px-3 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] font-bold shrink-0';
                        btn.textContent = 'Coba Lagi';
                        btn.addEventListener('click', muatRekomendasi);
                        wrap.appendChild(teks);
                        wrap.appendChild(btn);
                        wadahRekom.appendChild(wrap);
                    }
                }

                async function muatStudio() {
                    if (!wadahStudio) {
                        return;
                    }
                    wadahStudio.innerHTML = '<div class="rounded-xl border border-[#F59E0B]/30 bg-[#F59E0B]/10 px-4 py-3 flex items-center gap-2.5 text-xs text-stone-200"><span class="w-3.5 h-3.5 rounded-full border-2 border-[#F59E0B] border-t-transparent animate-spin"></span><span>Menyalakan server... memuat daftar bioskop &amp; studio</span></div>';

                    try {
                        const res = await fetchDenganBatasWaktu(urlDasarApp + 'api-proxy/bioskop-studio', 32000);
                        const studios = res.ok && res.isi.data && Array.isArray(res.isi.data.studios) ? res.isi.data.studios : null;
                        if (!studios) {
                            throw new Error((res.isi && res.isi.message) || 'Gagal memuat daftar studio bioskop.');
                        }
                        if (studios.length === 0) {
                            wadahStudio.innerHTML = '<p class="text-xs text-stone-400">Daftar studio belum tersedia.</p>';
                            return;
                        }
                        const grid = document.createElement('div');
                        grid.className = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3';
                        studios.forEach(function (st) {
                            const kartu = document.createElement('div');
                            kartu.className = 'rounded-xl border border-white/[0.08] bg-white/[0.03] p-4 text-xs space-y-1.5';
                            const nama = document.createElement('p');
                            nama.className = 'font-bold text-white';
                            nama.textContent = st.cinema_name || '-';
                            const tipe = document.createElement('p');
                            tipe.className = 'text-[#FBBF24] font-semibold';
                            tipe.textContent = (st.studio_name || '-') + ' · ' + (st.studio_type || '-');
                            const alamat = document.createElement('p');
                            alamat.className = 'text-stone-400';
                            alamat.textContent = (st.kecamatan || '') + (st.address ? ' — ' + st.address : '');
                            kartu.appendChild(nama);
                            kartu.appendChild(tipe);
                            kartu.appendChild(alamat);
                            grid.appendChild(kartu);
                        });
                        wadahStudio.innerHTML = '';
                        wadahStudio.appendChild(grid);
                    } catch (err) {
                        wadahStudio.innerHTML = '';
                        const wrap = document.createElement('div');
                        wrap.className = 'rounded-xl border border-[#E05A33]/45 bg-[#E05A33]/10 px-4 py-3 flex items-center justify-between gap-3 text-xs text-white';
                        const teks = document.createElement('span');
                        teks.textContent = err.message || 'Gagal memuat daftar studio.';
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'px-3 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] font-bold shrink-0';
                        btn.textContent = 'Coba Lagi';
                        btn.addEventListener('click', muatStudio);
                        wrap.appendChild(teks);
                        wrap.appendChild(btn);
                        wadahStudio.appendChild(wrap);
                    }
                }

                muatRekomendasi();
                muatStudio();
            }

            // Buka atribut readonly pada input auth tepat saat pengguna menyentuh/mengetik agar bebas autofill browser
            function aktifkanInputBebasAutofill(elemen) {
                if (elemen && elemen.hasAttribute('readonly') && elemen.hasAttribute('data-cegah-autofill')) {
                    elemen.removeAttribute('readonly');
                }
            }

            document.addEventListener('pointerdown', function (e) {
                aktifkanInputBebasAutofill(e.target.closest('input[data-cegah-autofill="true"]'));
            });
            document.addEventListener('focusin', function (e) {
                aktifkanInputBebasAutofill(e.target.closest('input[data-cegah-autofill="true"]'));
            });
            document.addEventListener('keydown', function (e) {
                aktifkanInputBebasAutofill(e.target.closest('input[data-cegah-autofill="true"]'));
            });

            // Bersihkan nilai sisipan autofill browser hanya saat halaman auth pertama kali dimuat
            function bersihkanFieldAuthAwal() {
                const pathSaatIni = window.location.pathname;
                if (!pathSaatIni.startsWith('/masuk') && !pathSaatIni.startsWith('/daftar') && !pathSaatIni.startsWith('/lupa-sandi')) {
                    return;
                }
                const jalankanPembersihan = function () {
                    document.querySelectorAll('input[data-cegah-autofill="true"]').forEach(function (input) {
                        const nilaiBawaanHtml = input.getAttribute('value') || '';
                        if (nilaiBawaanHtml === '' && document.activeElement !== input) {
                            input.value = '';
                        }
                    });
                };
                jalankanPembersihan();
                setTimeout(jalankanPembersihan, 80);
            }

            // Inisialisasi jumlah antrean, pembersihan autofill awal, dan pencarian mitra pada muatan halaman awal
            susunAntreanDariHalaman();
            bersihkanFieldAuthAwal();
            window.inisialisasiPencarianMitraBelakangLayar();
        })();
    </script>
</body>
</html>
