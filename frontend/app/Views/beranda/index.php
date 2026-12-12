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

<div class="px-4 sm:px-6 lg:px-8 pt-6 space-y-10">
    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-[#E05A33]/50 bg-[#E05A33]/15 p-4 text-sm text-white">
            <p class="font-bold">Koneksi ke Backend API Bermasalah</p>
            <p class="mt-1 text-xs text-stone-300"><?= esc($kesalahanApi) ?></p>
        </div>
    <?php endif; ?>

    <!-- FEATURED CINEMA SPOTLIGHT (Tampilan Awal Tanpa Filter) -->
    <?php if (! $sedangMemfilter && ! empty($sorotanLagu)): ?>
        <?php
        $laguUtama   = $sorotanLagu[0];
        $gambarUtama = $laguUtama['cover_image_url'] ?: ($laguUtama['poster_url'] ?? '');
        $daftarSisa  = array_slice($sorotanLagu, 1, 5);
        $isAnimeUtama = strtoupper((string) ($laguUtama['media_type'] ?? '')) === 'ANIME';
        ?>
        <section aria-labelledby="judul-spotlight" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Kartu Spotlight Kiri (7 kolom) -->
            <article class="lg:col-span-7 relative rounded-2xl overflow-hidden border border-white/10 bg-[#1B1B21] min-h-[340px] flex flex-col justify-end group">
                <?php if ($gambarUtama !== ''): ?>
                    <img src="<?= esc($gambarUtama) ?>" alt="<?= esc($laguUtama['track_title']) ?>" class="absolute inset-0 w-full h-full object-cover opacity-55 transition-transform duration-700 ease-out group-hover:scale-105">
                <?php endif; ?>
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B0B0D] via-[#0B0B0D]/75 to-transparent"></div>

                <div class="relative z-10 p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider">
                        <span class="px-2.5 py-1 rounded-md bg-[#F59E0B] text-[#0B0B0D]">Sorotan BelakangLayar</span>
                        <span class="px-2.5 py-1 rounded-md bg-black/60 border border-white/15 <?= $isAnimeUtama ? 'text-[#2DD4BF]' : 'text-[#E05A33]' ?>">
                            <?= esc($laguUtama['media_type']) ?>
                        </span>
                        <?php if (! empty($laguUtama['partner_source'])): ?>
                            <span class="px-2.5 py-1 rounded-md bg-black/60 border border-white/15 text-stone-200">
                                <?= esc($laguUtama['partner_source']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 id="judul-spotlight" class="mt-3 font-display text-2xl sm:text-4xl font-bold tracking-tight text-white leading-[1.12]">
                        <a href="<?= base_url('soundtrack/' . esc($laguUtama['slug'])) ?>" class="hover:text-[#FBBF24] transition-colors">
                            <?= esc($laguUtama['track_title']) ?>
                        </a>
                    </h1>

                    <p class="mt-2 text-xs sm:text-sm text-stone-300">
                        <?= esc($laguUtama['media_title']) ?><?= ! empty($laguUtama['release_year']) ? ' (' . esc((string) $laguUtama['release_year']) . ')' : '' ?>
                        <?php if (! empty($laguUtama['artists_credits'])): ?>
                            &middot; <?= esc($laguUtama['artists_credits']) ?>
                        <?php endif; ?>
                    </p>

                    <?php if (! empty($laguUtama['description'])): ?>
                        <p class="mt-3 text-xs sm:text-sm text-stone-400 line-clamp-2 max-w-2xl leading-relaxed">
                            <?= esc($laguUtama['description']) ?>
                        </p>
                    <?php endif; ?>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <button type="button"
                            class="tombol-putar-soundtrack inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] text-xs sm:text-sm font-bold transition-colors"
                            data-track-id="<?= esc((string) $laguUtama['track_id']) ?>"
                            data-track-slug="<?= esc($laguUtama['slug']) ?>"
                            data-track-title="<?= esc($laguUtama['track_title']) ?>"
                            data-media-title="<?= esc($laguUtama['media_title']) ?>"
                            data-cover-url="<?= esc($gambarUtama) ?>">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            <span><?= $sudahLogin ? 'Putar Sekarang' : 'Putar (Wajib Login)' ?></span>
                        </button>

                        <a href="<?= base_url('soundtrack/' . esc($laguUtama['slug'])) ?>" class="px-4 py-2.5 rounded-xl border border-white/20 bg-black/40 text-xs sm:text-sm font-semibold text-white hover:border-white/50 transition-colors">
                            Lihat Detail &amp; Adegan
                        </a>
                    </div>
                </div>
            </article>

            <!-- Panel Kanan: 5 Trek Siap Putar Pilihan (5 kolom) -->
            <div class="lg:col-span-5 rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 flex flex-col justify-between">
                <div class="flex items-baseline justify-between gap-2 pb-3 border-b border-white/[0.08]">
                    <div>
                        <h2 class="font-display text-lg font-bold text-white">Siap Putar Pilihan</h2>
                        <p class="text-[11px] text-stone-400">Trek ber-audio pratinjau dari film &amp; anime</p>
                    </div>
                    <a href="<?= base_url('/?has_audio=true') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline whitespace-nowrap">Semua Audio</a>
                </div>

                <div class="divide-y divide-white/[0.06] my-2 flex-1">
                    <?php foreach ($daftarSisa as $item): ?>
                        <?php $gambarItem = $item['cover_image_url'] ?: ($item['poster_url'] ?? ''); ?>
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <?php if ($gambarItem !== ''): ?>
                                    <img src="<?= esc($gambarItem) ?>" alt="<?= esc($item['track_title']) ?>" class="w-11 h-11 rounded-lg object-cover bg-[#131317] shrink-0">
                                <?php else: ?>
                                    <div class="w-11 h-11 rounded-lg bg-[#131317] text-stone-400 flex items-center justify-center shrink-0 text-[10px] font-bold">OST</div>
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <a href="<?= base_url('soundtrack/' . esc($item['slug'])) ?>" class="text-xs sm:text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                        <?= esc($item['track_title']) ?>
                                    </a>
                                    <p class="text-[11px] text-stone-400 truncate">
                                        <?= esc($item['media_title']) ?> &middot; <span class="tabular-nums"><?= esc(formatDurasiMs($item['duration_ms'] ?? null)) ?></span>
                                    </p>
                                </div>
                            </div>

                            <button type="button"
                                class="tombol-putar-soundtrack w-9 h-9 rounded-lg border border-white/10 bg-[#24242C] hover:bg-[#F59E0B] text-white hover:text-[#0B0B0D] flex items-center justify-center shrink-0 transition-colors"
                                data-track-id="<?= esc((string) $item['track_id']) ?>"
                                data-track-slug="<?= esc($item['slug']) ?>"
                                data-track-title="<?= esc($item['track_title']) ?>"
                                data-media-title="<?= esc($item['media_title']) ?>"
                                data-cover-url="<?= esc($gambarItem) ?>"
                                aria-label="Putar <?= esc($item['track_title']) ?>">
                                <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- BAR FILTER CEPAT & PANEL FILTER LANJUTAN -->
    <section aria-label="Filter katalog soundtrack" class="rounded-2xl border border-white/[0.08] bg-[#1B1B21]/70 p-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 gulir-cinema">
                <?php foreach ($pillCepat as $pill): ?>
                    <a href="<?= $pill['url'] ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors <?= $pill['aktif'] ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white hover:bg-white/10' ?>">
                        <?= esc($pill['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button type="button" id="tombol-toggle-filter-lanjut" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-white/15 bg-[#131317] hover:border-white/35 text-xs font-semibold text-stone-200 transition-colors">
                    <svg class="w-3.5 h-3.5 text-[#FBBF24]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    <span>Filter Lanjutan</span>
                </button>
                <span class="text-xs text-stone-400 tabular-nums"><?= number_format($totalData, 0, ',', '.') ?> trek</span>
            </div>
        </div>

        <form id="panel-filter-lanjut" method="get" action="<?= base_url('/') ?>" class="<?= $sedangMemfilter ? '' : 'hidden' ?> mt-4 pt-4 border-t border-white/[0.08]">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-4">
                    <label for="filter-q" class="block text-[11px] font-semibold text-stone-400 mb-1">Kata Kunci</label>
                    <input id="filter-q" type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Judul lagu, karya, atau artis..." class="w-full rounded-lg border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-media" class="block text-[11px] font-semibold text-stone-400 mb-1">Tipe Media</label>
                    <select id="filter-media" name="media_type" class="w-full rounded-lg border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                        <option value="">Semua Media</option>
                        <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>Anime</option>
                        <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Film</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="filter-usage" class="block text-[11px] font-semibold text-stone-400 mb-1">Kategori Soundtrack</label>
                    <select id="filter-usage" name="usage_type" class="w-full rounded-lg border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                        <?php foreach ($daftarKategori as $kode => $label): ?>
                            <option value="<?= esc($kode) ?>" <?= ($filterAktif['usage_type'] ?? '') === $kode ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-partner" class="block text-[11px] font-semibold text-stone-400 mb-1">Sumber Mitra</label>
                    <select id="filter-partner" name="partner_source" class="w-full rounded-lg border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                        <option value="">Semua Sumber</option>
                        <option value="ANITRACK" <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK</option>
                        <option value="BIOSKOP" <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP</option>
                    </select>
                </div>

                <div class="lg:col-span-1 flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-[#F59E0B] px-3 py-2 text-xs font-bold text-[#0B0B0D] hover:bg-[#FBBF24] transition-colors">
                        Cari
                    </button>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                <label class="inline-flex items-center gap-2 text-stone-300 cursor-pointer">
                    <input type="checkbox" name="has_audio" value="true" <?= ($filterAktif['has_audio'] ?? '') === 'true' ? 'checked' : '' ?> class="rounded border-white/30 bg-[#131317] text-[#F59E0B] focus:ring-[#F59E0B]">
                    <span>Hanya trek dengan audio pratinjau</span>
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
                <p class="text-xs text-stone-400 tabular-nums">
                    Halaman <?= $halamanAktif ?> dari <?= $totalHalaman ?> (<?= number_format($totalData, 0, ',', '.') ?> trek ditemukan)
                </p>
            </div>
        </div>

        <?php if (empty($daftarLagu)): ?>
            <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-10 text-center">
                <p class="font-display text-lg font-bold text-white">Tidak ada soundtrack yang cocok dengan filter Anda</p>
                <p class="mt-1 text-xs text-stone-400">Coba kata kunci lain atau hapus filter aktif.</p>
                <a href="<?= base_url('/') ?>" class="mt-4 inline-block px-5 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">Tampilkan Semua</a>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21]/60 overflow-hidden">
                <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-3 border-b border-white/[0.08] text-[11px] font-bold uppercase tracking-wider text-stone-400">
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
                        <div class="baris-trek grid grid-cols-12 gap-3 items-center px-3 sm:px-4 py-3 hover:bg-[#24242C] transition-colors" data-track-id="<?= esc((string) $lagu['track_id']) ?>">
                            <!-- Tombol Putar / Indikator -->
                            <div class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2">
                                <span class="hidden lg:inline-block teks-nomor-trek text-[11px] text-stone-500 tabular-nums w-5 text-right"><?= $nomorBaris ?></span>
                                <span class="gelombang-aktif hidden" aria-hidden="true"><span></span><span></span><span></span></span>

                                <?php if ($punyaAudio): ?>
                                    <button type="button"
                                        class="tombol-putar-soundtrack tombol-putar-baris w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] flex items-center justify-center shrink-0 transition-colors"
                                        data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                        data-track-slug="<?= esc($lagu['slug']) ?>"
                                        data-track-title="<?= esc($lagu['track_title']) ?>"
                                        data-media-title="<?= esc($lagu['media_title']) ?>"
                                        data-cover-url="<?= esc($gambarKartu) ?>"
                                        aria-label="Putar <?= esc($lagu['track_title']) ?>">
                                        <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                    </button>
                                <?php else: ?>
                                    <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="w-8 h-8 rounded-lg border border-white/10 bg-[#131317] text-stone-400 hover:text-white flex items-center justify-center shrink-0" title="Lihat metadata soundtrack">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <!-- Judul & Artis -->
                            <div class="col-span-10 sm:col-span-6 md:col-span-5 flex items-center gap-3 min-w-0">
                                <div class="w-11 h-11 rounded-lg bg-[#131317] overflow-hidden shrink-0 border border-white/10">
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
                                <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="text-xs font-medium text-stone-200 hover:text-[#FBBF24] block truncate">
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
                                <span class="px-2 py-0.5 rounded-md bg-white/10 text-[11px] font-semibold text-stone-200">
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
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-semibold text-white hover:border-white/40">
                                Sebelumnya
                            </a>
                        <?php endif; ?>
                        <?php if ($halamanAktif < $totalHalaman): ?>
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">
                                Berikutnya
                            </a>
                        <?php endif; ?>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <!-- RAK ARTIS & KOMPOSER (Kartu Potret Editorial, Bukan Lingkaran) -->
    <?php if (! $sedangMemfilter && ! empty($artisPopuler)): ?>
        <section aria-labelledby="judul-rak-artis">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <div>
                    <h2 id="judul-rak-artis" class="font-display text-xl sm:text-2xl font-bold text-white">Komposer &amp; Penampil</h2>
                    <p class="text-xs text-stone-400">Profil musisi di balik soundtrack pilihan.</p>
                </div>
                <a href="<?= base_url('artis') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline whitespace-nowrap">Direktori Artis &rarr;</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php foreach ($artisPopuler as $artis): ?>
                    <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="group rounded-2xl border border-white/[0.08] bg-[#1B1B21] hover:bg-[#24242C] p-3 transition-colors flex flex-col">
                        <div class="aspect-square w-full rounded-xl overflow-hidden bg-[#131317] mb-3">
                            <?php if (! empty($artis['photo_url'])): ?>
                                <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-[#F59E0B]/15 text-[#FBBF24] font-display font-bold text-xl">
                                    <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm font-bold text-white truncate group-hover:text-[#FBBF24]"><?= esc($artis['name']) ?></p>
                        <p class="mt-0.5 text-[11px] text-stone-400 truncate tabular-nums"><?= esc($artis['country'] ?: 'Musisi') ?> &middot; <?= (int) ($artis['total_tracks'] ?? 0) ?> trek</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- RAK FILM & ANIME PILIHAN -->
    <?php if (! $sedangMemfilter && ! empty($karyaPilihan)): ?>
        <section aria-labelledby="judul-rak-karya">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <div>
                    <h2 id="judul-rak-karya" class="font-display text-xl sm:text-2xl font-bold text-white">Film &amp; Anime Pilihan</h2>
                    <p class="text-xs text-stone-400">Karya terhubung dengan arsip mitra ANITRACK dan BIOSKOP.</p>
                </div>
                <a href="<?= base_url('karya') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline whitespace-nowrap">Semua Film &amp; Anime &rarr;</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php foreach ($karyaPilihan as $karya): ?>
                    <?php $isAnimeKarya = strtoupper((string) ($karya['media_type'] ?? '')) === 'ANIME'; ?>
                    <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="group rounded-2xl border border-white/[0.08] bg-[#1B1B21] hover:bg-[#24242C] p-3 transition-colors flex flex-col">
                        <div class="relative aspect-[3/4] w-full rounded-xl overflow-hidden bg-[#131317] mb-3">
                            <?php if (! empty($karya['poster_url'])): ?>
                                <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center p-3 text-center text-xs font-semibold text-stone-400"><?= esc($karya['title']) ?></div>
                            <?php endif; ?>
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-black/75 text-[10px] font-bold <?= $isAnimeKarya ? 'text-[#2DD4BF]' : 'text-[#E05A33]' ?>"><?= esc($karya['media_type']) ?></span>
                        </div>
                        <p class="text-sm font-bold text-white truncate group-hover:text-[#FBBF24]"><?= esc($karya['title']) ?></p>
                        <p class="mt-0.5 text-[11px] text-stone-400 truncate tabular-nums">
                            <?= esc((string) ($karya['release_year'] ?? '-')) ?> &middot; <?= (int) ($karya['total_tracks'] ?? 0) ?> OST
                        </p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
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
