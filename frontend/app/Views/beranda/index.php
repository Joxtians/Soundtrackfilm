<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif     = session();
$sudahLogin    = ! empty($sesiAktif->get('access_token'));
$halamanAktif  = (int) ($pagination['page'] ?? 1);
$totalHalaman  = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData     = (int) ($pagination['total'] ?? 0);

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
?>

<!-- Hero Editorial & Bilah Pencarian Interaktif -->
<section class="border-b border-stone-200/80 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-7">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#C2410C]">Database Musik Layar &amp; Animasi</p>
                <h1 class="mt-2 font-display text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight leading-[1.1] text-stone-900">
                    Telusuri Soundtrack Film, Anime &amp; Kredit Komposer
                </h1>
                <p class="mt-3 text-base text-stone-600 max-w-2xl leading-relaxed">
                    Jelajahi katalog soundtrack terintegrasi dari arsip <span class="font-medium text-stone-800">ANITRACK</span> dan <span class="font-medium text-stone-800">BIOSKOP</span> lengkap dengan profil artis, kategori musik latar (BGM), dan linimasa kemunculan adegan.
                </p>
            </div>

            <div class="lg:col-span-5 flex flex-wrap sm:flex-nowrap gap-4 lg:justify-end">
                <div class="rounded-xl border border-stone-200/90 bg-[#FAF8F5] px-4 py-3 min-w-[140px]">
                    <p class="text-xs text-stone-500">Total Hasil</p>
                    <p class="mt-0.5 text-2xl font-semibold text-stone-900 tabular-nums"><?= number_format($totalData, 0, ',', '.') ?></p>
                </div>
                <div class="rounded-xl border border-stone-200/90 bg-[#FAF8F5] px-4 py-3 min-w-[160px]">
                    <p class="text-xs text-stone-500">Status Pemutar Audio</p>
                    <p class="mt-1 text-sm font-semibold <?= $sudahLogin ? 'text-[#1B4332]' : 'text-[#C2410C]' ?>">
                        <?= $sudahLogin ? 'Aktif (Sudah Masuk)' : 'Terkunci (Guest)' ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Pencarian & Filter Katalog -->
        <form method="get" action="<?= base_url('/') ?>" class="mt-8 rounded-2xl border border-stone-200 bg-[#FAF8F5] p-4 sm:p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                <div class="lg:col-span-4">
                    <label for="filter-q" class="block text-xs font-medium text-stone-600 mb-1">Judul Lagu, Film, Anime, atau Artis</label>
                    <input id="filter-q" type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Cari misal: Guren no Yumiya, Sawano..." class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-media" class="block text-xs font-medium text-stone-600 mb-1">Tipe Media</label>
                    <select id="filter-media" name="media_type" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                        <option value="">Semua Media</option>
                        <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>Anime</option>
                        <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Film</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="filter-usage" class="block text-xs font-medium text-stone-600 mb-1">Kategori Soundtrack</label>
                    <select id="filter-usage" name="usage_type" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                        <?php foreach ($daftarKategori as $kode => $label): ?>
                            <option value="<?= esc($kode) ?>" <?= ($filterAktif['usage_type'] ?? '') === $kode ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-partner" class="block text-xs font-medium text-stone-600 mb-1">Sumber Partner</label>
                    <select id="filter-partner" name="partner_source" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                        <option value="">Semua Sumber</option>
                        <option value="ANITRACK" <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK</option>
                        <option value="BIOSKOP" <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP</option>
                    </select>
                </div>

                <div class="lg:col-span-1 flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-[#1B4332] px-4 py-2 text-sm font-medium text-white hover:bg-[#122D21] transition-colors">
                        Cari
                    </button>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-stone-200/80 text-xs">
                <label class="inline-flex items-center gap-2 text-stone-700 cursor-pointer select-none">
                    <input type="checkbox" name="has_audio" value="true" <?= ($filterAktif['has_audio'] ?? '') === 'true' ? 'checked' : '' ?> class="rounded border-stone-300 text-[#1B4332] focus:ring-[#1B4332]">
                    <span>Hanya tampilkan lagu yang memiliki audio pratinjau</span>
                </label>

                <?php if ($sedangMemfilter): ?>
                    <a href="<?= base_url('/') ?>" class="font-medium text-[#C2410C] hover:underline">Reset semua filter</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-900">
            <p class="font-semibold">Koneksi ke Backend API Bermasalah</p>
            <p class="mt-1"><?= esc($kesalahanApi) ?></p>
        </div>
    <?php endif; ?>

    <!-- Sorotan Bento (Hanya tampil pada halaman utama awal tanpa filter) -->
    <?php if (! $sedangMemfilter && ! empty($sorotanLagu)): ?>
        <?php
        $laguUtama   = $sorotanLagu[0];
        $gambarUtama = $laguUtama['cover_image_url'] ?: ($laguUtama['poster_url'] ?? '');
        $daftarSisa  = array_slice($sorotanLagu, 1, 4);
        ?>
        <section aria-labelledby="judul-sorotan">
            <div class="flex items-baseline justify-between gap-4 mb-4">
                <div>
                    <h2 id="judul-sorotan" class="font-display text-2xl font-semibold text-stone-900">Sorotan Audio Tersedia</h2>
                    <p class="text-sm text-stone-500">Trek pilihan dengan rekaman audio pratinjau siap putar untuk akun terdaftar.</p>
                </div>
                <a href="<?= base_url('/?has_audio=true') ?>" class="text-sm font-medium text-[#1B4332] hover:underline whitespace-nowrap">Lihat semua audio</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Kartu Unggulan Besar -->
                <article class="lg:col-span-6 relative rounded-2xl overflow-hidden border border-stone-200/80 bg-stone-900 min-h-[320px] flex flex-col justify-end group">
                    <?php if ($gambarUtama !== ''): ?>
                        <img src="<?= esc($gambarUtama) ?>" alt="<?= esc($laguUtama['track_title']) ?>" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/45 to-black/15"></div>

                    <div class="relative z-10 p-6 text-white">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
                            <span class="px-2.5 py-1 rounded-md bg-[#C2410C] text-white"><?= esc(labelKategoriLagu($laguUtama['usage_type'] ?? '')) ?></span>
                            <span class="px-2.5 py-1 rounded-md bg-black/50 backdrop-blur-xs border border-white/20"><?= esc($laguUtama['media_type']) ?></span>
                            <?php if (! empty($laguUtama['partner_source'])): ?>
                                <span class="px-2.5 py-1 rounded-md bg-black/50 backdrop-blur-xs border border-white/20"><?= esc($laguUtama['partner_source']) ?></span>
                            <?php endif; ?>
                        </div>

                        <h3 class="mt-3 font-display text-2xl sm:text-3xl font-semibold leading-tight">
                            <a href="<?= base_url('soundtrack/' . esc($laguUtama['slug'])) ?>" class="hover:underline">
                                <?= esc($laguUtama['track_title']) ?>
                            </a>
                        </h3>
                        <p class="mt-1 text-sm text-stone-200">
                            <?= esc($laguUtama['media_title']) ?><?= ! empty($laguUtama['release_year']) ? ' (' . esc((string) $laguUtama['release_year']) . ')' : '' ?>
                            <?php if (! empty($laguUtama['artists_credits'])): ?>
                                &middot; <?= esc($laguUtama['artists_credits']) ?>
                            <?php endif; ?>
                        </p>

                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <a href="<?= base_url('soundtrack/' . esc($laguUtama['slug'])) ?>" class="px-4 py-2 rounded-lg bg-white text-stone-900 text-sm font-medium hover:bg-stone-100 transition-colors">
                                Lihat Detail
                            </a>
                            <button type="button"
                                class="tombol-putar-soundtrack inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21] transition-colors"
                                data-track-id="<?= esc((string) $laguUtama['track_id']) ?>"
                                data-track-title="<?= esc($laguUtama['track_title']) ?>"
                                data-media-title="<?= esc($laguUtama['media_title']) ?>"
                                data-cover-url="<?= esc($gambarUtama) ?>">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4" /></svg>
                                <span><?= $sudahLogin ? 'Putar Audio' : 'Putar (Login)' ?></span>
                            </button>
                        </div>
                    </div>
                </article>

                <!-- 4 Kartu Sorotan Sekunder -->
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($daftarSisa as $item): ?>
                        <?php $gambarItem = $item['cover_image_url'] ?: ($item['poster_url'] ?? ''); ?>
                        <article class="rounded-2xl border border-stone-200/80 bg-white p-4 flex flex-col justify-between h-full hover:border-stone-300 transition-colors">
                            <div class="flex items-start gap-3.5">
                                <?php if ($gambarItem !== ''): ?>
                                    <img src="<?= esc($gambarItem) ?>" alt="<?= esc($item['track_title']) ?>" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-stone-100">
                                <?php else: ?>
                                    <div class="w-16 h-16 rounded-xl bg-stone-200 text-stone-500 flex items-center justify-center shrink-0 font-display font-semibold">OST</div>
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wide text-[#C2410C]">
                                        <?= esc(labelKategoriLagu($item['usage_type'] ?? '')) ?>
                                    </span>
                                    <h3 class="mt-0.5 text-sm font-semibold text-stone-900 line-clamp-2">
                                        <a href="<?= base_url('soundtrack/' . esc($item['slug'])) ?>" class="hover:text-[#1B4332] hover:underline">
                                            <?= esc($item['track_title']) ?>
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-xs text-stone-500 truncate"><?= esc($item['media_title']) ?></p>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between gap-2 text-xs">
                                <span class="text-stone-500 tabular-nums"><?= esc(formatDurasiMs($item['duration_ms'] ?? null)) ?></span>
                                <button type="button"
                                    class="tombol-putar-soundtrack inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-300 bg-white text-stone-800 font-medium hover:bg-stone-100 transition-colors"
                                    data-track-id="<?= esc((string) $item['track_id']) ?>"
                                    data-track-title="<?= esc($item['track_title']) ?>"
                                    data-media-title="<?= esc($item['media_title']) ?>"
                                    data-cover-url="<?= esc($gambarItem) ?>">
                                    <svg class="w-3.5 h-3.5 text-[#1B4332]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4" /></svg>
                                    <span><?= $sudahLogin ? 'Putar' : 'Terkunci' ?></span>
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Grid Katalog Utama -->
    <section aria-labelledby="judul-daftar-katalog">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 mb-5">
            <div>
                <h2 id="judul-daftar-katalog" class="font-display text-2xl font-semibold text-stone-900">Katalog Soundtrack</h2>
                <p class="text-sm text-stone-500 tabular-nums">
                    Menampilkan halaman <?= $halamanAktif ?> dari <?= $totalHalaman ?> (<?= number_format($totalData, 0, ',', '.') ?> trek ditemukan)
                </p>
            </div>
        </div>

        <?php if (empty($daftarLagu)): ?>
            <div class="rounded-2xl border border-stone-200 bg-white p-10 text-center">
                <p class="font-display text-lg font-semibold text-stone-900">Tidak ada soundtrack yang cocok dengan filter Anda</p>
                <p class="mt-1 text-sm text-stone-600">Coba ubah kata kunci pencarian atau hapus salah satu filter kategori.</p>
                <a href="<?= base_url('/') ?>" class="mt-4 inline-block px-4 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21]">Tampilkan Semua</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($daftarLagu as $lagu): ?>
                    <?php
                    $gambarKartu = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                    $punyaAudio  = ! empty($lagu['has_full_audio']);
                    ?>
                    <article class="rounded-2xl border border-stone-200/80 bg-white overflow-hidden flex flex-col justify-between h-full group hover:border-stone-300 transition-colors">
                        <div>
                            <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="block relative aspect-[16/10] bg-stone-200 overflow-hidden">
                                <?php if ($gambarKartu !== ''): ?>
                                    <img src="<?= esc($gambarKartu) ?>" alt="<?= esc($lagu['track_title']) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center bg-stone-200 text-stone-500 font-display text-lg">Sampul Tidak Tersedia</div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>

                                <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                    <span class="px-2.5 py-1 rounded-md bg-[#1B4332]/90 text-white text-[11px] font-semibold tracking-wide">
                                        <?= esc(labelKategoriLagu($lagu['usage_type'] ?? '')) ?>
                                    </span>
                                    <?php if (! empty($lagu['partner_source'])): ?>
                                        <span class="px-2 py-1 rounded-md bg-black/60 text-stone-100 text-[11px] font-medium">
                                            <?= esc($lagu['partner_source']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2 text-xs text-white">
                                    <span class="font-medium truncate">
                                        <?= esc($lagu['media_type']) ?> &middot; <?= esc($lagu['media_title']) ?><?= ! empty($lagu['release_year']) ? ' (' . esc((string) $lagu['release_year']) . ')' : '' ?>
                                    </span>
                                    <span class="tabular-nums shrink-0 font-medium bg-black/50 px-2 py-0.5 rounded">
                                        <?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?>
                                    </span>
                                </div>
                            </a>

                            <div class="p-5">
                                <h3 class="font-display text-lg font-semibold text-stone-900 leading-snug line-clamp-2">
                                    <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="hover:text-[#1B4332] hover:underline">
                                        <?= esc($lagu['track_title']) ?>
                                    </a>
                                </h3>

                                <p class="mt-1.5 text-xs font-medium text-stone-600 line-clamp-1">
                                    <?= ! empty($lagu['artists_credits']) ? esc($lagu['artists_credits']) : 'Kredit artis belum terdata' ?>
                                </p>

                                <?php if (! empty($lagu['description'])): ?>
                                    <p class="mt-2.5 text-sm text-stone-600 line-clamp-2 leading-relaxed">
                                        <?= esc($lagu['description']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 border-t border-stone-100 bg-stone-50/60 flex items-center justify-between gap-3">
                            <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="text-xs font-semibold text-[#1B4332] hover:underline">
                                Detail &amp; Adegan
                            </a>

                            <?php if ($punyaAudio): ?>
                                <button type="button"
                                    class="tombol-putar-soundtrack inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#1B4332] text-white text-xs font-medium hover:bg-[#122D21] transition-colors"
                                    data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                    data-track-title="<?= esc($lagu['track_title']) ?>"
                                    data-media-title="<?= esc($lagu['media_title']) ?>"
                                    data-cover-url="<?= esc($gambarKartu) ?>">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4" /></svg>
                                    <span><?= $sudahLogin ? 'Putar Audio' : 'Putar (Login)' ?></span>
                                </button>
                            <?php else: ?>
                                <span class="text-[11px] font-medium text-stone-500">Hanya Metadata</span>
                            <?php endif; ?>
                        </div>
                    </article>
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
                <nav class="mt-8 flex items-center justify-between gap-4 border-t border-stone-200 pt-6" aria-label="Navigasi halaman katalog">
                    <div class="text-xs text-stone-500 tabular-nums">
                        Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if ($halamanAktif > 1): ?>
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm font-medium text-stone-800 hover:bg-stone-100">
                                Sebelumnya
                            </a>
                        <?php endif; ?>
                        <?php if ($halamanAktif < $totalHalaman): ?>
                            <a href="<?= base_url('/?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-3.5 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21]">
                                Berikutnya
                            </a>
                        <?php endif; ?>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>
