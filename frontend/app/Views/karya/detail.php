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
    ? 'from-[#2C1614] via-[#1B1416] to-[#131317]'
    : 'from-[#261E14] via-[#19181A] to-[#131317]';
?>

<section class="bg-gradient-to-b <?= $gradienHero ?> px-4 sm:px-8 pt-6 pb-8 border-b border-white/[0.08]">
    <nav class="text-xs text-stone-400 mb-6 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('karya') ?>" class="hover:text-white">Film &amp; Anime</a>
        <span>/</span>
        <span class="text-white font-semibold"><?= esc($karya['title']) ?></span>
    </nav>

    <div class="flex flex-col md:flex-row gap-6 md:items-end">
        <?php if (! empty($karya['poster_url'])): ?>
            <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" class="w-40 sm:w-48 aspect-[3/4] rounded-2xl object-cover border border-white/10 shadow-2xl shrink-0 bg-[#1B1B21]">
        <?php else: ?>
            <div class="w-40 sm:w-48 aspect-[3/4] rounded-2xl bg-[#1B1B21] border border-white/10 text-stone-400 flex items-center justify-center font-bold text-center p-4 shrink-0">
                <?= esc($karya['title']) ?>
            </div>
        <?php endif; ?>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider">
                <span class="<?= $isFilm ? 'text-[#E05A33]' : 'text-[#2DD4BF]' ?>"><?= esc($karya['media_type']) ?></span>
                <?php if (! empty($karya['partner_source'])): ?>
                    <span class="px-2.5 py-0.5 rounded-md bg-black/40 text-[#FBBF24] border border-white/10 tabular-nums">
                        <?= esc($karya['partner_source']) ?> #<?= esc((string) $karya['partner_media_id']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="mt-2 font-display text-3xl sm:text-5xl font-bold tracking-tight text-white"><?= esc($karya['title']) ?></h1>
            <?php if (! empty($karya['original_title']) && $karya['original_title'] !== $karya['title']): ?>
                <p class="mt-1.5 text-sm text-stone-300"><?= esc($karya['original_title']) ?></p>
            <?php endif; ?>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-stone-300 tabular-nums">
                <span class="font-semibold text-white"><?= esc($karya['studio_or_prod'] ?: $karya['country'] ?: '-') ?></span>
                <span class="text-stone-600">&bull;</span>
                <span><?= esc((string) ($karya['release_year'] ?? '-')) ?></span>
                <span class="text-stone-600">&bull;</span>
                <span><?= count($daftarLagu) ?> trek soundtrack</span>
                <?php if (! empty($karya['format_or_genre'])): ?>
                    <span class="text-stone-600">&bull;</span>
                    <span class="text-stone-400"><?= esc($karya['format_or_genre']) ?></span>
                <?php endif; ?>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <?php if ($laguPutarAwal): ?>
                    <?php $gambarAwal = $laguPutarAwal['cover_image_url'] ?: ($laguPutarAwal['poster_url'] ?? ''); ?>
                    <button type="button"
                        class="tombol-putar-soundtrack inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] text-xs sm:text-sm font-bold shadow-lg transition-colors"
                        data-track-id="<?= esc((string) $laguPutarAwal['track_id']) ?>"
                        data-track-slug="<?= esc($laguPutarAwal['slug']) ?>"
                        data-track-title="<?= esc($laguPutarAwal['track_title']) ?>"
                        data-media-title="<?= esc($karya['title']) ?>"
                        data-cover-url="<?= esc($gambarAwal) ?>">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        <span>Putar Soundtrack Pertama</span>
                    </button>
                <?php else: ?>
                    <span class="px-3.5 py-2 rounded-xl bg-white/10 text-xs font-semibold text-stone-300">Seluruh trek hanya berisi metadata</span>
                <?php endif; ?>

                <button type="button" class="tombol-salin-tautan inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/15 bg-black/30 text-xs font-semibold text-stone-200 hover:border-white/40 transition-colors" data-url="<?= esc(current_url()) ?>">
                    <span>Salin Tautan Karya</span>
                </button>
            </div>
        </div>
    </div>
</section>

<section class="px-4 sm:px-8 py-6">
    <h2 class="font-display text-xl font-bold text-white mb-4">Daftar Trek Soundtrack (<?= count($daftarLagu) ?>)</h2>

    <?php if (empty($daftarLagu)): ?>
        <p class="text-sm text-stone-400">Belum ada soundtrack tercatat untuk karya ini.</p>
    <?php else: ?>
        <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21]/60 overflow-hidden">
            <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-3 border-b border-white/[0.08] text-[11px] font-bold uppercase tracking-wider text-stone-400">
                <div class="col-span-1 text-center">Putar</div>
                <div class="col-span-6">Judul &amp; Artis</div>
                <div class="col-span-2">Konteks</div>
                <div class="col-span-2">Kategori</div>
                <div class="col-span-1 text-right">Durasi</div>
            </div>

            <div class="divide-y divide-white/[0.05]">
                <?php foreach ($daftarLagu as $indeks => $lagu): ?>
                    <?php
                    $gambarLagu = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                    $punyaAudio = ! empty($lagu['has_full_audio']);
                    ?>
                    <div class="baris-trek grid grid-cols-12 gap-3 items-center px-3 sm:px-4 py-3 hover:bg-[#24242C] transition-colors" data-track-id="<?= esc((string) $lagu['track_id']) ?>">
                        <div class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2">
                            <span class="hidden lg:inline-block teks-nomor-trek text-[11px] text-stone-500 tabular-nums w-4 text-right"><?= $indeks + 1 ?></span>
                            <span class="gelombang-aktif hidden" aria-hidden="true"><span></span><span></span><span></span></span>
                            <?php if ($punyaAudio): ?>
                                <button type="button"
                                    class="tombol-putar-soundtrack tombol-putar-baris w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] flex items-center justify-center shrink-0"
                                    data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                    data-track-slug="<?= esc($lagu['slug']) ?>"
                                    data-track-title="<?= esc($lagu['track_title']) ?>"
                                    data-media-title="<?= esc($karya['title']) ?>"
                                    data-cover-url="<?= esc($gambarLagu) ?>"
                                    aria-label="Putar <?= esc($lagu['track_title']) ?>">
                                    <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                </button>
                            <?php else: ?>
                                <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="w-8 h-8 rounded-lg border border-white/10 bg-[#131317] text-stone-400 hover:text-white flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="col-span-10 sm:col-span-6 flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-lg bg-[#131317] overflow-hidden shrink-0">
                                <?php if ($gambarLagu !== ''): ?>
                                    <img src="<?= esc($gambarLagu) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-full h-full object-cover">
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

                        <div class="hidden md:block md:col-span-2 text-xs text-stone-400 truncate">
                            <?= esc($lagu['episode_context'] ?: $lagu['album_name'] ?: '-') ?>
                        </div>

                        <div class="hidden sm:flex sm:col-span-3 md:col-span-2 items-center gap-1.5">
                            <span class="px-2 py-0.5 rounded-md bg-white/10 text-[11px] font-semibold text-stone-200"><?= esc($lagu['usage_type'] ?? 'OST') ?></span>
                            <?php if ($punyaAudio): ?>
                                <span class="px-2 py-0.5 rounded-md bg-[#F59E0B]/15 text-[11px] font-semibold text-[#FBBF24]"><?= $sudahLogin ? 'Audio' : 'Gated' ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="hidden sm:flex sm:col-span-2 md:col-span-1 items-center justify-end">
                            <span class="text-xs text-stone-400 tabular-nums"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
