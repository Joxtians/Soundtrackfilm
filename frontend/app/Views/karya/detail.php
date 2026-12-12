<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif     = session();
$sudahLogin    = ! empty($sesiAktif->get('access_token'));
$daftarLagu    = $karya['soundtracks'] ?? [];
$laguPutarAwal = null;
foreach ($daftarLagu as $kandidat) {
    if (! empty($kandidat['has_full_audio'])) {
        $laguPutarAwal = $kandidat;
        break;
    }
}
$isFilm      = strtoupper((string) ($karya['media_type'] ?? '')) === 'FILM';
$gradienHero = $isFilm
    ? 'from-[#4A251B] via-[#261916] to-[#121212]'
    : 'from-[#204A35] via-[#172820] to-[#121212]';
?>

<!-- HEADER BERGAYA HALAMAN ALBUM SPOTIFY -->
<section class="bg-gradient-to-b <?= $gradienHero ?> px-4 sm:px-8 pt-6 pb-8">
    <nav class="text-xs text-white/70 mb-6 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('karya') ?>" class="hover:text-white hover:underline">Film &amp; Anime</a>
        <span>/</span>
        <span class="text-white font-semibold"><?= esc($karya['title']) ?></span>
    </nav>

    <div class="flex flex-col md:flex-row gap-6 md:items-end">
        <?php if (! empty($karya['poster_url'])): ?>
            <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" class="w-40 sm:w-48 aspect-[3/4] rounded-lg object-cover shadow-2xl shrink-0 bg-[#242424]">
        <?php else: ?>
            <div class="w-40 sm:w-48 aspect-[3/4] rounded-lg bg-[#242424] text-[#B3B3B3] flex items-center justify-center font-bold text-center p-4 shrink-0">
                <?= esc($karya['title']) ?>
            </div>
        <?php endif; ?>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider">
                <span class="text-[#1DB954]"><?= esc($karya['media_type']) ?></span>
                <?php if (! empty($karya['partner_source'])): ?>
                    <span class="px-2 py-0.5 rounded bg-black/40 text-[#E87A3E] border border-white/10 tabular-nums">
                        <?= esc($karya['partner_source']) ?> #<?= esc((string) $karya['partner_media_id']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="mt-2 text-3xl sm:text-5xl font-extrabold tracking-tight text-white"><?= esc($karya['title']) ?></h1>
            <?php if (! empty($karya['original_title']) && $karya['original_title'] !== $karya['title']): ?>
                <p class="mt-1.5 text-sm text-white/75"><?= esc($karya['original_title']) ?></p>
            <?php endif; ?>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-[#E5E5E5] tabular-nums">
                <span class="font-semibold text-white"><?= esc($karya['studio_or_prod'] ?: $karya['country'] ?: '-') ?></span>
                <span class="text-white/40">&bull;</span>
                <span><?= esc((string) ($karya['release_year'] ?? '-')) ?></span>
                <span class="text-white/40">&bull;</span>
                <span><?= count($daftarLagu) ?> trek soundtrack</span>
                <?php if (! empty($karya['format_or_genre'])): ?>
                    <span class="text-white/40">&bull;</span>
                    <span class="text-[#B3B3B3]"><?= esc($karya['format_or_genre']) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ACTION BAR -->
<div class="px-4 sm:px-8 py-4 flex items-center gap-4 border-b border-white/10">
    <?php if ($laguPutarAwal): ?>
        <?php $gambarAwal = $laguPutarAwal['cover_image_url'] ?: ($laguPutarAwal['poster_url'] ?? ''); ?>
        <button type="button"
            class="tombol-putar-soundtrack w-14 h-14 rounded-full bg-[#1DB954] hover:bg-[#1ED760] hover:scale-105 text-black shadow-xl flex items-center justify-center transition-all"
            data-track-id="<?= esc((string) $laguPutarAwal['track_id']) ?>"
            data-track-slug="<?= esc($laguPutarAwal['slug']) ?>"
            data-track-title="<?= esc($laguPutarAwal['track_title']) ?>"
            data-media-title="<?= esc($karya['title']) ?>"
            data-cover-url="<?= esc($gambarAwal) ?>"
            aria-label="Putar soundtrack <?= esc($karya['title']) ?>">
            <svg class="w-6 h-6 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
        </button>
        <span class="text-xs font-semibold text-[#B3B3B3]">Putar antrean soundtrack ber-audio dari karya ini</span>
    <?php else: ?>
        <span class="text-xs font-semibold text-[#B3B3B3]">Seluruh trek pada karya ini hanya berisi metadata.</span>
    <?php endif; ?>
</div>

<!-- TRACKLIST SOUNDTRACK KARYA -->
<section class="px-4 sm:px-8 py-6">
    <h2 class="text-lg sm:text-xl font-bold text-white mb-4">Daftar Trek (<?= count($daftarLagu) ?>)</h2>

    <?php if (empty($daftarLagu)): ?>
        <p class="text-sm text-[#B3B3B3]">Belum ada soundtrack tercatat untuk karya ini.</p>
    <?php else: ?>
        <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-2 border-b border-white/10 text-[11px] font-semibold uppercase tracking-wider text-[#B3B3B3]">
            <div class="col-span-1 text-center">#</div>
            <div class="col-span-6">Judul &amp; Artis</div>
            <div class="col-span-2">Konteks</div>
            <div class="col-span-2">Kategori</div>
            <div class="col-span-1 text-right">Durasi</div>
        </div>

        <div class="divide-y divide-white/[0.04] mt-1">
            <?php foreach ($daftarLagu as $indeks => $lagu): ?>
                <?php
                $gambarLagu = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                $punyaAudio = ! empty($lagu['has_full_audio']);
                ?>
                <div class="baris-trek group grid grid-cols-12 gap-3 items-center px-3 sm:px-4 py-2.5 rounded-md hover:bg-white/[0.08] transition-colors" data-track-id="<?= esc((string) $lagu['track_id']) ?>">
                    <div class="col-span-2 sm:col-span-1 flex items-center justify-center">
                        <span class="nomor-urut-baris flex items-center justify-center">
                            <span class="teks-nomor-trek text-xs text-[#B3B3B3] tabular-nums"><?= $indeks + 1 ?></span>
                            <span class="equalizer-mini hidden" aria-hidden="true"><span></span><span></span><span></span></span>
                        </span>

                        <?php if ($punyaAudio): ?>
                            <button type="button"
                                class="tombol-putar-soundtrack ikon-putar-baris w-8 h-8 rounded-full bg-[#1DB954] text-black items-center justify-center hover:scale-105 transition-transform"
                                data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                data-track-slug="<?= esc($lagu['slug']) ?>"
                                data-track-title="<?= esc($lagu['track_title']) ?>"
                                data-media-title="<?= esc($karya['title']) ?>"
                                data-cover-url="<?= esc($gambarLagu) ?>"
                                aria-label="Putar <?= esc($lagu['track_title']) ?>">
                                <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="ikon-putar-baris w-8 h-8 rounded-full bg-white/10 text-[#B3B3B3] hover:text-white items-center justify-center" title="Detail lagu">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="col-span-10 sm:col-span-6 flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded bg-[#242424] overflow-hidden shrink-0">
                            <?php if ($gambarLagu !== ''): ?>
                                <img src="<?= esc($gambarLagu) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-full h-full object-cover">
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

                    <div class="hidden md:block md:col-span-2 text-xs text-[#B3B3B3] truncate">
                        <?= esc($lagu['episode_context'] ?: $lagu['album_name'] ?: '-') ?>
                    </div>

                    <div class="hidden sm:flex sm:col-span-3 md:col-span-2 items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded bg-white/10 text-[11px] font-semibold text-[#E5E5E5]"><?= esc($lagu['usage_type'] ?? 'OST') ?></span>
                        <?php if ($punyaAudio): ?>
                            <span class="px-2 py-0.5 rounded bg-[#1DB954]/15 text-[11px] font-semibold text-[#1DB954]"><?= $sudahLogin ? 'Audio' : 'Gated' ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="hidden sm:flex sm:col-span-2 md:col-span-1 items-center justify-end">
                        <span class="text-xs text-[#B3B3B3] tabular-nums"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
