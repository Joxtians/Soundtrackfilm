<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif    = session();
$sudahLogin   = ! empty($sesiAktif->get('access_token'));
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
$nomorAwal    = (($halamanAktif - 1) * (int) ($pagination['limit'] ?? 18)) + 1;

$daftarKategori = [
    ''               => 'Semua Kategori',
    'OPENING'        => 'Lagu Pembuka (Opening)',
    'ENDING'         => 'Lagu Penutup (Ending)',
    'BGM'            => 'Musik Latar (BGM)',
    'INSERT_SONG'    => 'Lagu Sisipan',
    'THEME_SONG'     => 'Lagu Tema Utama',
    'SCORE_COMPOSER' => 'Komposer Skor',
    'OST_TRACK'      => 'Trek OST',
    'OST_ALBUM'      => 'Album OST',
];

$pillCepat = [
    ['label' => 'Semua',      'url' => base_url('/'),                         'aktif' => ! $sedangMemfilter],
    ['label' => 'Anime',      'url' => base_url('/?media_type=ANIME'),        'aktif' => ($filterAktif['media_type'] ?? '') === 'ANIME'],
    ['label' => 'Film',       'url' => base_url('/?media_type=FILM'),         'aktif' => ($filterAktif['media_type'] ?? '') === 'FILM'],
    ['label' => 'BGM',        'url' => base_url('/?usage_type=BGM'),          'aktif' => ($filterAktif['usage_type'] ?? '') === 'BGM'],
    ['label' => 'Opening',    'url' => base_url('/?usage_type=OPENING'),      'aktif' => ($filterAktif['usage_type'] ?? '') === 'OPENING'],
    ['label' => 'Ending',     'url' => base_url('/?usage_type=ENDING'),       'aktif' => ($filterAktif['usage_type'] ?? '') === 'ENDING'],
    ['label' => 'Siap Putar', 'url' => base_url('/?has_audio=true'),          'aktif' => ($filterAktif['has_audio'] ?? '') === 'true'],
    ['label' => 'ANITRACK',   'url' => base_url('/?partner_source=ANITRACK'), 'aktif' => ($filterAktif['partner_source'] ?? '') === 'ANITRACK'],
    ['label' => 'BIOSKOP',    'url' => base_url('/?partner_source=BIOSKOP'),  'aktif' => ($filterAktif['partner_source'] ?? '') === 'BIOSKOP'],
];
?>

<?php if (! empty($kesalahanApi)): ?>
    <div class="px-4 sm:px-6 lg:px-10 pt-6">
        <div class="rounded-xl border border-[#E05A33]/50 bg-[#E05A33]/15 p-4 text-sm text-white">
            <p class="font-bold">Koneksi ke Backend API Bermasalah</p>
            <p class="mt-1 text-xs text-stone-300"><?= esc($kesalahanApi) ?></p>
        </div>
    </div>
<?php endif; ?>

<!-- HERO SINEMATIK STATIS FULL-BLEED (Tanpa Slider / Tanpa Pergantian Otomatis) -->
<?php if (! $sedangMemfilter && ! empty($sorotanLagu)): ?>
    <?php
    $laguUtama    = $sorotanLagu[0];
    $gambarUtama  = $laguUtama['cover_image_url'] ?: ($laguUtama['poster_url'] ?? '');
    $daftarSisa   = array_slice($sorotanLagu, 1, 5);
    $isAnimeUtama = strtoupper((string) ($laguUtama['media_type'] ?? '')) === 'ANIME';
    ?>
    <section aria-labelledby="judul-spotlight" class="relative w-full min-h-[410px] sm:min-h-[470px] flex items-end overflow-hidden bg-[#09090B]">
        <?php if ($gambarUtama !== ''): ?>
            <img
                src="<?= esc($gambarUtama) ?>"
                alt="<?= esc($laguUtama['track_title']) ?>"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-50 scale-[1.02]"
            >
        <?php endif; ?>
        <div class="pointer-events-none absolute inset-0 latar-hero-statis"></div>

        <div class="relative z-10 w-full px-4 sm:px-6 lg:px-10 pt-20 pb-8 sm:pb-12">
            <div class="max-w-2xl">
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider">
                    <span class="px-2.5 py-0.5 rounded-md bg-[#F59E0B] text-[#09090B]">Sorotan Utama</span>
                    <span class="px-2.5 py-0.5 rounded-md bg-white/10 backdrop-blur-sm <?= $isAnimeUtama ? 'text-[#2DD4BF]' : 'text-[#E05A33]' ?>">
                        <?= esc($laguUtama['media_type']) ?>
                    </span>
                    <?php if (! empty($laguUtama['partner_source'])): ?>
                        <span class="px-2.5 py-0.5 rounded-md bg-white/10 backdrop-blur-sm text-stone-200">
                            <?= esc($laguUtama['partner_source']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 id="judul-spotlight" class="mt-3.5 font-display text-3xl sm:text-5xl font-bold tracking-tight text-white leading-[1.06]">
                    <a href="<?= base_url('soundtrack/' . esc($laguUtama['slug'])) ?>" class="hover:text-[#FBBF24] transition-colors">
                        <?= esc($laguUtama['track_title']) ?>
                    </a>
                </h1>

                <div class="mt-3 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs sm:text-sm text-stone-200 tabular-nums">
                    <span class="font-semibold text-white"><?= esc($laguUtama['media_title']) ?></span>
                    <?php if (! empty($laguUtama['release_year'])): ?>
                        <span class="text-stone-500">&bull;</span>
                        <span class="text-stone-300"><?= esc((string) $laguUtama['release_year']) ?></span>
                    <?php endif; ?>
                    <span class="text-stone-500">&bull;</span>
                    <span class="text-[#FBBF24] font-semibold"><?= esc(formatDurasiMs($laguUtama['duration_ms'] ?? null)) ?></span>
                    <?php if (! empty($laguUtama['artists_credits'])): ?>
                        <span class="text-stone-500">&bull;</span>
                        <span class="text-stone-300"><?= esc($laguUtama['artists_credits']) ?></span>
                    <?php endif; ?>
                </div>

                <?php if (! empty($laguUtama['description'])): ?>
                    <p class="mt-3 text-xs sm:text-sm text-stone-300 line-clamp-2 leading-relaxed">
                        <?= esc($laguUtama['description']) ?>
                    </p>
                <?php endif; ?>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button type="button"
                        class="tombol-putar-soundtrack inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] text-xs sm:text-sm font-bold shadow-lg shadow-[#F59E0B]/15 transition-colors"
                        data-track-id="<?= esc((string) $laguUtama['track_id']) ?>"
                        data-track-slug="<?= esc($laguUtama['slug']) ?>"
                        data-track-title="<?= esc($laguUtama['track_title']) ?>"
                        data-media-title="<?= esc($laguUtama['media_title']) ?>"
                        data-cover-url="<?= esc($gambarUtama) ?>">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        <span><?= $sudahLogin ? 'Putar Sekarang' : 'Putar (Wajib Login)' ?></span>
                    </button>

                    <a href="<?= base_url('soundtrack/' . esc($laguUtama['slug'])) ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/20 bg-white/[0.06] backdrop-blur-sm text-xs sm:text-sm font-semibold text-white hover:bg-white/[0.12] hover:border-white/40 transition-colors">
                        <span>Detail &amp; Adegan</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<div class="px-4 sm:px-6 lg:px-10 pt-6 space-y-10">

    <!-- HASIL PENCARIAN GABUNGAN ANIME & FILM (LIVE API MITRA) -->
    <?php if (! empty($filterAktif['q'])): ?>
        <section
            id="hasil-pencarian-mitra-beranda"
            aria-labelledby="judul-hasil-mitra-beranda"
            data-pencarian-mitra="true"
            data-url-proxy-cari="<?= base_url('api-proxy/cari-mitra') ?>"
            data-kata-kunci="<?= esc($filterAktif['q']) ?>"
            data-tipe-media="<?= esc($filterAktif['media_type'] ?? '') ?>"
            data-tahun-rilis=""
            data-halaman="1"
            data-batas="8"
            class="space-y-4"
        >
            <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
                <div>
                    <h2 id="judul-hasil-mitra-beranda" class="font-display text-xl sm:text-2xl font-bold text-white">
                        Anime &amp; Film yang Cocok dengan &ldquo;<?= esc($filterAktif['q']) ?>&rdquo;
                    </h2>
                    <p class="text-xs text-stone-400">Diambil langsung dari API AniCine (Anime) dan NontonYuk (Film).</p>
                </div>
                <span data-hitung-mitra class="text-xs font-semibold text-[#FBBF24] tabular-nums">Memuat...</span>
            </div>

            <div data-area-status-mitra class="space-y-2"></div>
            <div data-area-grid-mitra class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4"></div>

            <div data-area-kosong-mitra class="hidden rounded-2xl border border-white/[0.06] bg-white/[0.02] p-6 text-center text-xs text-stone-400">
                Tidak ada judul anime atau film yang cocok di API mitra AniCine maupun NontonYuk.
            </div>
        </section>
    <?php endif; ?>

    <!-- RAK KURASI: 5 TREK SIAP PUTAR PILIHAN (Tanpa Pembungkus Kartu Ganda) -->
    <?php if (! $sedangMemfilter && ! empty($daftarSisa)): ?>
        <section aria-labelledby="judul-siap-putar">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <div>
                    <h2 id="judul-siap-putar" class="font-display text-lg sm:text-xl font-bold text-white">Siap Putar Pilihan</h2>
                    <p class="text-xs text-stone-400">Trek pilihan dengan audio aktif dari katalog anime dan film.</p>
                </div>
                <a href="<?= base_url('/?has_audio=true') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline whitespace-nowrap">Semua Audio &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                <?php foreach ($daftarSisa as $item): ?>
                    <?php $gambarItem = $item['cover_image_url'] ?: ($item['poster_url'] ?? ''); ?>
                    <article class="group flex items-center gap-3 rounded-xl bg-white/[0.03] hover:bg-white/[0.07] border border-white/[0.06] p-2.5 transition-colors">
                        <div class="relative w-12 h-12 rounded-lg overflow-hidden bg-[#13131A] shrink-0">
                            <?php if ($gambarItem !== ''): ?>
                                <img src="<?= esc($gambarItem) ?>" alt="<?= esc($item['track_title']) ?>" loading="lazy" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-[10px] font-bold text-stone-400">OST</div>
                            <?php endif; ?>
                            <button type="button"
                                class="tombol-putar-soundtrack absolute inset-0 bg-black/55 opacity-0 group-hover:opacity-100 focus:opacity-100 flex items-center justify-center text-[#FBBF24] transition-opacity"
                                data-track-id="<?= esc((string) $item['track_id']) ?>"
                                data-track-slug="<?= esc($item['slug']) ?>"
                                data-track-title="<?= esc($item['track_title']) ?>"
                                data-media-title="<?= esc($item['media_title']) ?>"
                                data-cover-url="<?= esc($gambarItem) ?>"
                                aria-label="Putar <?= esc($item['track_title']) ?>">
                                <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            </button>
                        </div>

                        <div class="min-w-0 flex-1">
                            <a href="<?= base_url('soundtrack/' . esc($item['slug'])) ?>" class="text-xs font-semibold text-white hover:text-[#FBBF24] block truncate">
                                <?= esc($item['track_title']) ?>
                            </a>
                            <p class="mt-0.5 text-[11px] text-stone-400 truncate tabular-nums">
                                <?= esc($item['media_title']) ?> &middot; <?= esc(formatDurasiMs($item['duration_ms'] ?? null)) ?>
                            </p>
                        </div>

                        <button type="button"
                            class="tombol-putar-soundtrack sm:hidden w-8 h-8 rounded-lg bg-[#F59E0B] text-[#09090B] flex items-center justify-center shrink-0"
                            data-track-id="<?= esc((string) $item['track_id']) ?>"
                            data-track-slug="<?= esc($item['slug']) ?>"
                            data-track-title="<?= esc($item['track_title']) ?>"
                            data-media-title="<?= esc($item['media_title']) ?>"
                            data-cover-url="<?= esc($gambarItem) ?>"
                            aria-label="Putar <?= esc($item['track_title']) ?>">
                            <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        </button>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- BAR FILTER CEPAT & PANEL FILTER LANJUTAN -->
    <section aria-label="Filter katalog soundtrack" class="border-b border-white/[0.06] pb-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 gulir-cinema">
                <?php foreach ($pillCepat as $pill): ?>
                    <a href="<?= $pill['url'] ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors <?= $pill['aktif'] ? 'bg-[#F59E0B] text-[#09090B]' : 'bg-white/[0.05] text-stone-300 hover:text-white hover:bg-white/[0.1]' ?>">
                        <?= esc($pill['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button type="button" id="tombol-toggle-filter-lanjut" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-white/10 bg-white/[0.04] hover:border-white/30 text-xs font-semibold text-stone-200 transition-colors">
                    <svg class="w-3.5 h-3.5 text-[#FBBF24]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    <span>Filter Lanjutan</span>
                </button>
                <span class="text-xs text-stone-400 tabular-nums"><?= number_format($totalData, 0, ',', '.') ?> trek</span>
            </div>
        </div>

        <form id="panel-filter-lanjut" method="get" action="<?= base_url('/') ?>" class="<?= $sedangMemfilter ? '' : 'hidden' ?> mt-4 rounded-2xl border border-white/[0.08] bg-white/[0.03] p-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-4">
                    <label for="filter-q" class="block text-[11px] font-semibold text-stone-400 mb-1">Kata Kunci</label>
                    <input id="filter-q" type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Judul lagu, karya, atau artis..." class="w-full rounded-lg border border-white/10 bg-[#09090B] px-3 py-2 text-xs text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-media" class="block text-[11px] font-semibold text-stone-400 mb-1">Tipe Media</label>
                    <select id="filter-media" name="media_type" class="w-full rounded-lg border border-white/10 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                        <option value="">Semua Media</option>
                        <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>Anime</option>
                        <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Film</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="filter-usage" class="block text-[11px] font-semibold text-stone-400 mb-1">Kategori Soundtrack</label>
                    <select id="filter-usage" name="usage_type" class="w-full rounded-lg border border-white/10 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                        <?php foreach ($daftarKategori as $kode => $label): ?>
                            <option value="<?= esc($kode) ?>" <?= ($filterAktif['usage_type'] ?? '') === $kode ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-partner" class="block text-[11px] font-semibold text-stone-400 mb-1">Sumber Mitra</label>
                    <select id="filter-partner" name="partner_source" class="w-full rounded-lg border border-white/10 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                        <option value="">Semua Sumber</option>
                        <option value="ANITRACK" <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK</option>
                        <option value="BIOSKOP" <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP</option>
                    </select>
                </div>

                <div class="lg:col-span-1 flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-[#F59E0B] px-3 py-2 text-xs font-bold text-[#09090B] hover:bg-[#FBBF24] transition-colors">
                        Cari
                    </button>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                <label class="inline-flex items-center gap-2 text-stone-300 cursor-pointer">
                    <input type="checkbox" name="has_audio" value="true" <?= ($filterAktif['has_audio'] ?? '') === 'true' ? 'checked' : '' ?> class="rounded border-white/30 bg-[#09090B] text-[#F59E0B] focus:ring-[#F59E0B]">
                    <span>Hanya trek dengan audio aktif</span>
                </label>
                <?php if ($sedangMemfilter): ?>
                    <a href="<?= base_url('/') ?>" class="text-[#FBBF24] font-semibold hover:underline">Reset semua filter</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <!-- DAFTAR KATALOG SOUNDTRACK -->
    <section aria-labelledby="judul-daftar-katalog">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 mb-4">
            <div>
                <?php if ($sedangMemfilter): ?>
                    <h1 id="judul-daftar-katalog" class="font-display text-2xl sm:text-3xl font-bold text-white">Hasil Pencarian Soundtrack</h1>
                <?php else: ?>
                    <h2 id="judul-daftar-katalog" class="font-display text-xl sm:text-2xl font-bold text-white">Arsip Katalog Soundtrack</h2>
                <?php endif; ?>
                <p class="text-xs text-stone-400 tabular-nums mt-0.5">
                    Halaman <?= $halamanAktif ?> dari <?= $totalHalaman ?> (<?= number_format($totalData, 0, ',', '.') ?> trek ditemukan)
                </p>
            </div>
        </div>

        <?php if (empty($daftarLagu)): ?>
            <div class="rounded-2xl border border-white/[0.06] bg-white/[0.02] p-10 text-center">
                <p class="font-display text-lg font-bold text-white">Tidak ada soundtrack yang cocok dengan filter Anda</p>
                <p class="mt-1 text-xs text-stone-400">Coba kata kunci lain atau hapus filter aktif.</p>
                <a href="<?= base_url('/') ?>" class="mt-4 inline-block px-5 py-2 rounded-xl bg-[#F59E0B] text-[#09090B] text-xs font-bold hover:bg-[#FBBF24]">Tampilkan Semua</a>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-white/[0.06] bg-white/[0.02] overflow-hidden">
                <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-3 border-b border-white/[0.06] text-[11px] font-bold uppercase tracking-wider text-stone-400">
                    <div class="col-span-1 text-center">Putar</div>
                    <div class="col-span-5">Judul &amp; Artis</div>
                    <div class="col-span-3">Film / Anime</div>
                    <div class="col-span-2">Kategori</div>
                    <div class="col-span-1 text-right">Durasi</div>
                </div>

                <div class="divide-y divide-white/[0.05]">
                    <?php foreach ($daftarLagu as $indeks => $lagu): ?>
                        <?php
                        $nomorBaris  = $nomorAwal + $indeks;
                        $gambarKartu = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                        $punyaAudio  = ! empty($lagu['has_full_audio']);
                        $isAnime     = strtoupper((string) ($lagu['media_type'] ?? '')) === 'ANIME';
                        ?>
                        <div class="baris-trek grid grid-cols-12 gap-3 items-center px-3 sm:px-4 py-3 hover:bg-white/[0.04] transition-colors" data-track-id="<?= esc((string) $lagu['track_id']) ?>">
                            <!-- Tombol Putar / Indikator -->
                            <div class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2">
                                <span class="hidden lg:inline-block teks-nomor-trek text-[11px] text-stone-500 tabular-nums w-5 text-right"><?= $nomorBaris ?></span>
                                <span class="gelombang-aktif hidden" aria-hidden="true"><span></span><span></span><span></span></span>

                                <?php if ($punyaAudio): ?>
                                    <button type="button"
                                        class="tombol-putar-soundtrack tombol-putar-baris w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] flex items-center justify-center shrink-0 transition-colors"
                                        data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                        data-track-slug="<?= esc($lagu['slug']) ?>"
                                        data-track-title="<?= esc($lagu['track_title']) ?>"
                                        data-media-title="<?= esc($lagu['media_title']) ?>"
                                        data-cover-url="<?= esc($gambarKartu) ?>"
                                        aria-label="Putar <?= esc($lagu['track_title']) ?>">
                                        <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                    </button>
                                <?php else: ?>
                                    <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="w-8 h-8 rounded-lg border border-white/10 bg-white/[0.03] text-stone-400 hover:text-white flex items-center justify-center shrink-0" title="Lihat metadata soundtrack">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <!-- Judul & Artis -->
                            <div class="col-span-10 sm:col-span-6 md:col-span-5 flex items-center gap-3 min-w-0">
                                <div class="w-11 h-11 rounded-lg bg-[#14141A] overflow-hidden shrink-0 border border-white/[0.08]">
                                    <?php if ($gambarKartu !== ''): ?>
                                        <img src="<?= esc($gambarKartu) ?>" alt="<?= esc($lagu['track_title']) ?>" loading="lazy" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                        <?= esc($lagu['track_title']) ?>
                                    </a>
                                    <p class="text-xs text-stone-400 truncate">
                                        <?= ! empty($lagu['artists_credits']) ? esc($lagu['artists_credits']) : 'Kredit artis belum terdata' ?>
                                    </p>
                                </div>
                            </div>

                            <!-- Film / Anime -->
                            <div class="hidden md:block md:col-span-3 min-w-0">
                                <a href="<?= tautanDetailKarya($lagu) ?>" class="text-xs font-medium text-stone-200 hover:text-[#FBBF24] block truncate">
                                    <?= esc($lagu['media_title']) ?><?= ! empty($lagu['release_year']) ? ' (' . esc((string) $lagu['release_year']) . ')' : '' ?>
                                </a>
                                <div class="mt-0.5 flex items-center gap-1.5 text-[10px] font-bold">
                                    <span class="<?= $isAnime ? 'text-[#2DD4BF]' : 'text-[#E05A33]' ?>"><?= esc($lagu['media_type']) ?></span>
                                    <?php if (! empty($lagu['partner_source'])): ?>
                                        <span class="text-stone-500">&middot;</span>
                                        <span class="text-stone-400"><?= esc($lagu['partner_source']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Kategori -->
                            <div class="hidden sm:flex sm:col-span-3 md:col-span-2 items-center gap-1.5 flex-wrap">
                                <span class="px-2 py-0.5 rounded-md bg-white/[0.07] text-[11px] font-semibold text-stone-200">
                                    <?= esc($lagu['usage_type'] ?? 'OST') ?>
                                </span>
                                <?php if ($punyaAudio): ?>
                                    <span class="px-2 py-0.5 rounded-md bg-[#F59E0B]/15 text-[11px] font-semibold text-[#FBBF24]">
                                        <?= $sudahLogin ? 'Audio' : 'Gated' ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Durasi -->
                            <div class="hidden sm:flex sm:col-span-2 md:col-span-1 items-center justify-end">
                                <span class="text-xs text-stone-400 tabular-nums"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($totalHalaman > 1): ?>
                <?php
                $queryDasar = array_filter([
                    'q'              => $filterAktif['q'] ?? '',
                    'media_type'     => $filterAktif['media_type'] ?? '',
                    'usage_type'     => $filterAktif['usage_type'] ?? '',
                    'partner_source' => $filterAktif['partner_source'] ?? '',
                    'has_audio'      => $filterAktif['has_audio'] ?? '',
                ], static fn ($v) => $v !== '');
                ?>
                <nav class="mt-6 flex items-center justify-between gap-4 pt-2" aria-label="Navigasi halaman katalog">
                    <span class="text-xs text-stone-400 tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                    <div class="flex items-center gap-2">
                        <?php if ($halamanAktif > 1): ?>
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-semibold text-white hover:border-white/40 transition-colors">
                                Sebelumnya
                            </a>
                        <?php endif; ?>
                        <?php if ($halamanAktif < $totalHalaman): ?>
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#09090B] text-xs font-bold hover:bg-[#FBBF24] transition-colors">
                                Berikutnya
                            </a>
                        <?php endif; ?>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <!-- RAK FILM & ANIME PILIHAN (Poster Frameless Sinematik) -->
    <?php if (! $sedangMemfilter && ! empty($karyaPilihan)): ?>
        <section aria-labelledby="judul-rak-karya">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <div>
                    <h2 id="judul-rak-karya" class="font-display text-xl sm:text-2xl font-bold text-white">Film &amp; Anime Pilihan</h2>
                    <p class="text-xs text-stone-400">Karya terhubung dengan arsip mitra ANITRACK dan BIOSKOP.</p>
                </div>
                <a href="<?= base_url('karya') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline whitespace-nowrap">Semua Film &amp; Anime &rarr;</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
                <?php foreach ($karyaPilihan as $karya): ?>
                    <?php $isAnimeKarya = strtoupper((string) ($karya['media_type'] ?? '')) === 'ANIME'; ?>
                    <a href="<?= tautanDetailKarya($karya) ?>" class="group flex flex-col focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F59E0B] rounded-xl">
                        <div class="relative aspect-[3/4] w-full rounded-xl overflow-hidden bg-[#14141A] border border-white/[0.06] mb-2.5">
                            <?php if (! empty($karya['poster_url'])): ?>
                                <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center p-3 text-center text-xs font-semibold text-stone-400"><?= esc($karya['title']) ?></div>
                            <?php endif; ?>
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-black/75 backdrop-blur-xs text-[10px] font-bold <?= $isAnimeKarya ? 'text-[#2DD4BF]' : 'text-[#E05A33]' ?>"><?= esc($karya['label_media'] ?? ($isAnimeKarya ? 'Anime' : 'Film')) ?></span>
                        </div>
                        <p class="text-sm font-semibold text-white truncate group-hover:text-[#FBBF24] transition-colors"><?= esc($karya['title']) ?></p>
                        <p class="mt-0.5 text-[11px] text-stone-400 truncate tabular-nums">
                            <?= esc((string) ($karya['release_year'] ?? '-')) ?> &middot; <?= (int) ($karya['total_tracks'] ?? 0) ?> OST
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- RAK KOMPOSER & PENAMPIL (Potret Bersih Tanpa Kotak Ganda) -->
    <?php if (! $sedangMemfilter && ! empty($artisPopuler)): ?>
        <section aria-labelledby="judul-rak-artis">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <div>
                    <h2 id="judul-rak-artis" class="font-display text-xl sm:text-2xl font-bold text-white">Komposer &amp; Penampil</h2>
                    <p class="text-xs text-stone-400">Profil musisi di balik soundtrack pilihan.</p>
                </div>
                <a href="<?= base_url('artis') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline whitespace-nowrap">Direktori Artis &rarr;</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
                <?php foreach ($artisPopuler as $artis): ?>
                    <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="group flex flex-col focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F59E0B] rounded-xl">
                        <div class="aspect-square w-full rounded-xl overflow-hidden bg-[#14141A] border border-white/[0.06] mb-2.5">
                            <?php if (! empty($artis['photo_url'])): ?>
                                <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-[#F59E0B]/10 text-[#FBBF24] font-display font-bold text-xl">
                                    <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm font-semibold text-white truncate group-hover:text-[#FBBF24] transition-colors"><?= esc($artis['name']) ?></p>
                        <p class="mt-0.5 text-[11px] text-stone-400 truncate tabular-nums"><?= esc($artis['country'] ?: 'Musisi') ?> &middot; <?= (int) ($artis['total_tracks'] ?? 0) ?> trek</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
