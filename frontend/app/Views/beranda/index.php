<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif     = session();
$sudahLogin    = ! empty($sesiAktif->get('access_token'));
$halamanAktif  = (int) ($pagination['page'] ?? 1);
$totalHalaman  = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData     = (int) ($pagination['total'] ?? 0);
$nomorAwal     = (($halamanAktif - 1) * (int) ($pagination['limit'] ?? 18)) + 1;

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
    ['label' => 'Semua',      'url' => base_url('/'),                           'aktif' => ! $sedangMemfilter],
    ['label' => 'Anime',      'url' => base_url('/?media_type=ANIME'),          'aktif' => ($filterAktif['media_type'] ?? '') === 'ANIME'],
    ['label' => 'Film',       'url' => base_url('/?media_type=FILM'),           'aktif' => ($filterAktif['media_type'] ?? '') === 'FILM'],
    ['label' => 'BGM',        'url' => base_url('/?usage_type=BGM'),            'aktif' => ($filterAktif['usage_type'] ?? '') === 'BGM'],
    ['label' => 'Opening',    'url' => base_url('/?usage_type=OPENING'),        'aktif' => ($filterAktif['usage_type'] ?? '') === 'OPENING'],
    ['label' => 'Ending',     'url' => base_url('/?usage_type=ENDING'),         'aktif' => ($filterAktif['usage_type'] ?? '') === 'ENDING'],
    ['label' => 'Siap Putar', 'url' => base_url('/?has_audio=true'),            'aktif' => ($filterAktif['has_audio'] ?? '') === 'true'],
    ['label' => 'ANITRACK',   'url' => base_url('/?partner_source=ANITRACK'),   'aktif' => ($filterAktif['partner_source'] ?? '') === 'ANITRACK'],
    ['label' => 'BIOSKOP',    'url' => base_url('/?partner_source=BIOSKOP'),    'aktif' => ($filterAktif['partner_source'] ?? '') === 'BIOSKOP'],
];
?>

<!-- Ambient Gradient Header & Bar Pill Kategori -->
<div class="bg-gradient-to-b from-[#1F4B35]/55 via-[#162820]/30 to-[#121212] px-4 sm:px-6 pt-5 pb-4">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 gulir-gelap">
            <?php foreach ($pillCepat as $pill): ?>
                <a href="<?= $pill['url'] ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors <?= $pill['aktif'] ? 'bg-white text-black' : 'bg-white/10 text-white hover:bg-white/20' ?>">
                    <?= esc($pill['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <button type="button" id="tombol-toggle-filter-lanjut" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition-colors">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                <span>Filter Lanjutan</span>
            </button>
            <span class="text-xs text-[#B3B3B3] tabular-nums"><?= number_format($totalData, 0, ',', '.') ?> trek</span>
        </div>
    </div>

    <!-- Panel Filter Lanjutan -->
    <form id="panel-filter-lanjut" method="get" action="<?= base_url('/') ?>" class="<?= $sedangMemfilter ? '' : 'hidden' ?> mt-4 rounded-xl border border-white/10 bg-[#181818]/90 p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-4">
                <label for="filter-q" class="block text-[11px] font-semibold text-[#B3B3B3] mb-1">Kata Kunci</label>
                <input id="filter-q" type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Judul lagu, karya, atau artis..." class="w-full rounded-md border border-white/15 bg-[#242424] px-3 py-2 text-xs text-white placeholder:text-[#A7A7A7] focus:outline-none focus:border-white/50">
            </div>

            <div class="lg:col-span-2">
                <label for="filter-media" class="block text-[11px] font-semibold text-[#B3B3B3] mb-1">Tipe Media</label>
                <select id="filter-media" name="media_type" class="w-full rounded-md border border-white/15 bg-[#242424] px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
                    <option value="">Semua Media</option>
                    <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>Anime</option>
                    <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Film</option>
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="filter-usage" class="block text-[11px] font-semibold text-[#B3B3B3] mb-1">Kategori Soundtrack</label>
                <select id="filter-usage" name="usage_type" class="w-full rounded-md border border-white/15 bg-[#242424] px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
                    <?php foreach ($daftarKategori as $kode => $label): ?>
                        <option value="<?= esc($kode) ?>" <?= ($filterAktif['usage_type'] ?? '') === $kode ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="filter-partner" class="block text-[11px] font-semibold text-[#B3B3B3] mb-1">Partner</label>
                <select id="filter-partner" name="partner_source" class="w-full rounded-md border border-white/15 bg-[#242424] px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
                    <option value="">Semua Sumber</option>
                    <option value="ANITRACK" <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK</option>
                    <option value="BIOSKOP" <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP</option>
                </select>
            </div>

            <div class="lg:col-span-1 flex items-end">
                <button type="submit" class="w-full rounded-md bg-[#1DB954] px-3 py-2 text-xs font-bold text-black hover:bg-[#1ED760] transition-colors">
                    Terapkan
                </button>
            </div>
        </div>

        <div class="mt-3 pt-2.5 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs">
            <label class="inline-flex items-center gap-2 text-[#E5E5E5] cursor-pointer">
                <input type="checkbox" name="has_audio" value="true" <?= ($filterAktif['has_audio'] ?? '') === 'true' ? 'checked' : '' ?> class="rounded border-white/30 bg-[#242424] text-[#1DB954] focus:ring-[#1DB954]">
                <span>Hanya trek dengan audio pratinjau</span>
            </label>
            <?php if ($sedangMemfilter): ?>
                <a href="<?= base_url('/') ?>" class="text-[#1DB954] font-semibold hover:underline">Reset filter</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="px-4 sm:px-6 space-y-9">
    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-[#E87A3E]/50 bg-[#E87A3E]/15 p-4 text-sm text-white">
            <p class="font-bold">Koneksi ke Backend API Bermasalah</p>
            <p class="mt-1 text-xs text-[#E5E5E5]"><?= esc($kesalahanApi) ?></p>
        </div>
    <?php endif; ?>

    <?php if (! $sedangMemfilter && ! empty($sorotanLagu)): ?>
        <!-- SEKSI 1: PILIHAN CEPAT SIAP PUTAR (6 Ubin Kompak ala Spotify Home) -->
        <section aria-labelledby="judul-pilihan-cepat">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <h1 id="judul-pilihan-cepat" class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Pilihan Cepat Siap Putar</h1>
                <a href="<?= base_url('/?has_audio=true') ?>" class="text-xs font-bold text-[#B3B3B3] hover:text-white hover:underline whitespace-nowrap">Tampilkan semua</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <?php foreach ($sorotanLagu as $item): ?>
                    <?php $gambarItem = $item['cover_image_url'] ?: ($item['poster_url'] ?? ''); ?>
                    <div class="kartu-spotify group relative flex items-center gap-3 rounded-md overflow-hidden bg-white/[0.07] hover:bg-white/[0.16] transition-colors h-16 pr-3">
                        <a href="<?= base_url('soundtrack/' . esc($item['slug'])) ?>" class="flex items-center gap-3 min-w-0 flex-1 h-full">
                            <?php if ($gambarItem !== ''): ?>
                                <img src="<?= esc($gambarItem) ?>" alt="<?= esc($item['track_title']) ?>" class="w-16 h-16 object-cover shrink-0 bg-[#242424]">
                            <?php else: ?>
                                <div class="w-16 h-16 bg-[#242424] text-[#B3B3B3] flex items-center justify-center shrink-0 text-xs font-bold">OST</div>
                            <?php endif; ?>
                            <div class="min-w-0 pr-10">
                                <p class="text-xs sm:text-sm font-bold text-white truncate"><?= esc($item['track_title']) ?></p>
                                <p class="text-[11px] text-[#B3B3B3] truncate"><?= esc($item['media_title']) ?> &middot; <?= esc(labelKategoriLagu($item['usage_type'] ?? '')) ?></p>
                            </div>
                        </a>

                        <button type="button"
                            class="tombol-putar-soundtrack tombol-play-melayang absolute right-3 w-10 h-10 rounded-full bg-[#1DB954] hover:bg-[#1ED760] hover:scale-105 text-black shadow-lg flex items-center justify-center shrink-0"
                            data-track-id="<?= esc((string) $item['track_id']) ?>"
                            data-track-slug="<?= esc($item['slug']) ?>"
                            data-track-title="<?= esc($item['track_title']) ?>"
                            data-media-title="<?= esc($item['media_title']) ?>"
                            data-cover-url="<?= esc($gambarItem) ?>"
                            aria-label="Putar <?= esc($item['track_title']) ?>">
                            <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (! $sedangMemfilter && ! empty($artisPopuler)): ?>
        <!-- SEKSI 2: RAK ARTIS & KOMPOSER POPULER (Kartu Foto Bulat Khas Spotify) -->
        <section aria-labelledby="judul-rak-artis">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <h2 id="judul-rak-artis" class="text-lg sm:text-xl font-bold tracking-tight text-white">Artis &amp; Komposer Populer</h2>
                <a href="<?= base_url('artis') ?>" class="text-xs font-bold text-[#B3B3B3] hover:text-white hover:underline whitespace-nowrap">Lihat semua</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php foreach ($artisPopuler as $artis): ?>
                    <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="group rounded-lg bg-[#181818] hover:bg-[#282828] p-3.5 transition-colors flex flex-col">
                        <div class="aspect-square w-full rounded-full overflow-hidden bg-[#242424] shadow-lg mb-3">
                            <?php if (! empty($artis['photo_url'])): ?>
                                <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-[#1DB954]/20 text-[#1DB954] font-bold text-xl">
                                    <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm font-bold text-white truncate"><?= esc($artis['name']) ?></p>
                        <p class="mt-0.5 text-xs text-[#B3B3B3] truncate tabular-nums">Artis &middot; <?= (int) ($artis['total_tracks'] ?? 0) ?> trek</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (! $sedangMemfilter && ! empty($karyaPilihan)): ?>
        <!-- SEKSI 3: RAK FILM & ANIME PILIHAN -->
        <section aria-labelledby="judul-rak-karya">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <h2 id="judul-rak-karya" class="text-lg sm:text-xl font-bold tracking-tight text-white">Film &amp; Anime Pilihan</h2>
                <a href="<?= base_url('karya') ?>" class="text-xs font-bold text-[#B3B3B3] hover:text-white hover:underline whitespace-nowrap">Lihat semua</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php foreach ($karyaPilihan as $karya): ?>
                    <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="group rounded-lg bg-[#181818] hover:bg-[#282828] p-3.5 transition-colors flex flex-col">
                        <div class="relative aspect-[3/4] w-full rounded-md overflow-hidden bg-[#242424] shadow-md mb-3">
                            <?php if (! empty($karya['poster_url'])): ?>
                                <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center p-3 text-center text-xs font-semibold text-[#B3B3B3]"><?= esc($karya['title']) ?></div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-black/75 text-[10px] font-bold text-white"><?= esc($karya['media_type']) ?></span>
                        </div>
                        <p class="text-sm font-bold text-white truncate"><?= esc($karya['title']) ?></p>
                        <p class="mt-0.5 text-xs text-[#B3B3B3] truncate tabular-nums">
                            <?= esc((string) ($karya['release_year'] ?? '-')) ?> &middot; <?= (int) ($karya['total_tracks'] ?? 0) ?> OST
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- SEKSI 4: SPOTIFY TRACKLIST TABLE (KATALOG SOUNDTRACK) -->
    <section aria-labelledby="judul-daftar-katalog">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 mb-4">
            <div>
                <h2 id="judul-daftar-katalog" class="text-lg sm:text-xl font-bold tracking-tight text-white">
                    <?= $sedangMemfilter ? 'Hasil Pencarian Soundtrack' : 'Katalog Lengkap Soundtrack' ?>
                </h2>
                <p class="text-xs text-[#B3B3B3] tabular-nums">
                    Halaman <?= $halamanAktif ?> dari <?= $totalHalaman ?> (<?= number_format($totalData, 0, ',', '.') ?> trek tersedia)
                </p>
            </div>
        </div>

        <?php if (empty($daftarLagu)): ?>
            <div class="rounded-xl border border-white/10 bg-[#181818] p-10 text-center">
                <p class="text-base font-bold text-white">Tidak ada soundtrack yang cocok dengan filter Anda</p>
                <p class="mt-1 text-xs text-[#B3B3B3]">Coba kata kunci lain atau hapus filter aktif.</p>
                <a href="<?= base_url('/') ?>" class="mt-4 inline-block px-5 py-2 rounded-full bg-[#1DB954] text-black text-xs font-bold hover:bg-[#1ED760]">Tampilkan Semua</a>
            </div>
        <?php else: ?>
            <!-- Header Tabel Tracklist -->
            <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-2 border-b border-white/10 text-[11px] font-semibold uppercase tracking-wider text-[#B3B3B3]">
                <div class="col-span-1 text-center">#</div>
                <div class="col-span-5">Judul &amp; Artis</div>
                <div class="col-span-3">Film / Anime</div>
                <div class="col-span-2">Kategori</div>
                <div class="col-span-1 text-right">Durasi</div>
            </div>

            <div class="divide-y divide-white/[0.04] mt-1">
                <?php foreach ($daftarLagu as $indeks => $lagu): ?>
                    <?php
                    $nomorBaris  = $nomorAwal + $indeks;
                    $gambarKartu = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                    $punyaAudio  = ! empty($lagu['has_full_audio']);
                    ?>
                    <div class="baris-trek group grid grid-cols-12 gap-3 items-center px-3 sm:px-4 py-2.5 rounded-md hover:bg-white/[0.08] transition-colors" data-track-id="<?= esc((string) $lagu['track_id']) ?>">
                        <!-- Kolom # / Tombol Play -->
                        <div class="col-span-2 sm:col-span-1 flex items-center justify-center">
                            <span class="nomor-urut-baris flex items-center justify-center">
                                <span class="teks-nomor-trek text-xs text-[#B3B3B3] tabular-nums"><?= $nomorBaris ?></span>
                                <span class="equalizer-mini hidden" aria-hidden="true"><span></span><span></span><span></span></span>
                            </span>

                            <?php if ($punyaAudio): ?>
                                <button type="button"
                                    class="tombol-putar-soundtrack ikon-putar-baris w-8 h-8 rounded-full bg-[#1DB954] text-black items-center justify-center hover:scale-105 transition-transform"
                                    data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                    data-track-slug="<?= esc($lagu['slug']) ?>"
                                    data-track-title="<?= esc($lagu['track_title']) ?>"
                                    data-media-title="<?= esc($lagu['media_title']) ?>"
                                    data-cover-url="<?= esc($gambarKartu) ?>"
                                    aria-label="Putar <?= esc($lagu['track_title']) ?>">
                                    <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                </button>
                            <?php else: ?>
                                <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="ikon-putar-baris w-8 h-8 rounded-full bg-white/10 text-[#B3B3B3] hover:text-white items-center justify-center" title="Lihat detail metadata">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Kolom Judul & Artis -->
                        <div class="col-span-10 sm:col-span-6 md:col-span-5 flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded bg-[#242424] overflow-hidden shrink-0">
                                <?php if ($gambarKartu !== ''): ?>
                                    <img src="<?= esc($gambarKartu) ?>" alt="<?= esc($lagu['track_title']) ?>" loading="lazy" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:underline block truncate">
                                    <?= esc($lagu['track_title']) ?>
                                </a>
                                <p class="text-xs text-[#B3B3B3] truncate">
                                    <?= ! empty($lagu['artists_credits']) ? esc($lagu['artists_credits']) : 'Kredit artis belum terdata' ?>
                                </p>
                            </div>
                        </div>

                        <!-- Kolom Film / Anime -->
                        <div class="hidden md:block md:col-span-3 min-w-0">
                            <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="text-xs text-[#B3B3B3] hover:text-white hover:underline block truncate">
                                <?= esc($lagu['media_title']) ?><?= ! empty($lagu['release_year']) ? ' (' . esc((string) $lagu['release_year']) . ')' : '' ?>
                            </a>
                            <p class="text-[11px] text-[#78716C] truncate">
                                <?= esc($lagu['media_type']) ?><?= ! empty($lagu['partner_source']) ? ' &middot; ' . esc($lagu['partner_source']) : '' ?>
                            </p>
                        </div>

                        <!-- Kolom Kategori & Status Audio -->
                        <div class="hidden sm:flex sm:col-span-3 md:col-span-2 items-center gap-1.5 flex-wrap">
                            <span class="px-2 py-0.5 rounded bg-white/10 text-[11px] font-semibold text-[#E5E5E5]">
                                <?= esc($lagu['usage_type'] ?? 'OST') ?>
                            </span>
                            <?php if ($punyaAudio): ?>
                                <span class="px-2 py-0.5 rounded bg-[#1DB954]/15 text-[11px] font-semibold text-[#1DB954]">
                                    <?= $sudahLogin ? 'Audio' : 'Gated' ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Kolom Durasi -->
                        <div class="hidden sm:flex sm:col-span-2 md:col-span-1 items-center justify-end gap-2">
                            <span class="text-xs text-[#B3B3B3] tabular-nums"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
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
                <nav class="mt-6 flex items-center justify-between gap-4 border-t border-white/10 pt-5" aria-label="Navigasi halaman katalog">
                    <span class="text-xs text-[#B3B3B3] tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                    <div class="flex items-center gap-2">
                        <?php if ($halamanAktif > 1): ?>
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-1.5 rounded-full border border-white/20 text-xs font-bold text-white hover:border-white">
                                Sebelumnya
                            </a>
                        <?php endif; ?>
                        <?php if ($halamanAktif < $totalHalaman): ?>
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-1.5 rounded-full bg-[#1DB954] text-black text-xs font-bold hover:bg-[#1ED760]">
                                Berikutnya
                            </a>
                        <?php endif; ?>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<script>
    (function () {
        const tombolToggle = document.getElementById('tombol-toggle-filter-lanjut');
        const panelFilter  = document.getElementById('panel-filter-lanjut');
        if (tombolToggle && panelFilter) {
            tombolToggle.addEventListener('click', function () {
                panelFilter.classList.toggle('hidden');
            });
        }
    })();
</script>
<?= $this->endSection() ?>
