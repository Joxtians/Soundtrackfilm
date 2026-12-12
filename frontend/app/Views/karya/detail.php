<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif    = session();
$sudahLogin   = ! empty($sesiAktif->get('access_token'));
$daftarLagu   = $karya['soundtracks'] ?? [];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <nav class="text-xs text-stone-500 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('karya') ?>" class="hover:text-stone-900">Film &amp; Anime</a>
        <span>/</span>
        <span class="text-stone-800 font-medium"><?= esc($karya['title']) ?></span>
    </nav>

    <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8 flex flex-col md:flex-row gap-6 items-start">
        <?php if (! empty($karya['poster_url'])): ?>
            <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" class="w-36 sm:w-44 aspect-[3/4] rounded-xl object-cover border border-stone-200 shrink-0 bg-stone-100">
        <?php else: ?>
            <div class="w-36 sm:w-44 aspect-[3/4] rounded-xl bg-stone-200 text-stone-600 flex items-center justify-center font-display font-semibold text-center p-4 shrink-0">
                <?= esc($karya['title']) ?>
            </div>
        <?php endif; ?>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                <span class="px-2.5 py-1 rounded-md bg-[#1B4332] text-white"><?= esc($karya['media_type']) ?></span>
                <?php if (! empty($karya['partner_source'])): ?>
                    <span class="px-2.5 py-1 rounded-md bg-amber-50 text-[#C2410C] border border-amber-200 tabular-nums">
                        <?= esc($karya['partner_source']) ?> ID #<?= esc((string) $karya['partner_media_id']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="mt-3 font-display text-3xl sm:text-4xl font-semibold text-stone-900"><?= esc($karya['title']) ?></h1>
            <?php if (! empty($karya['original_title']) && $karya['original_title'] !== $karya['title']): ?>
                <p class="mt-1 text-sm text-stone-500"><?= esc($karya['original_title']) ?></p>
            <?php endif; ?>

            <dl class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-stone-100 text-xs">
                <div>
                    <dt class="text-stone-500">Tahun Rilis</dt>
                    <dd class="mt-0.5 font-semibold text-stone-900 tabular-nums"><?= esc((string) ($karya['release_year'] ?? '-')) ?></dd>
                </div>
                <div>
                    <dt class="text-stone-500">Negara</dt>
                    <dd class="mt-0.5 font-semibold text-stone-900"><?= esc($karya['country'] ?: '-') ?></dd>
                </div>
                <div>
                    <dt class="text-stone-500">Studio / Produksi</dt>
                    <dd class="mt-0.5 font-semibold text-stone-900"><?= esc($karya['studio_or_prod'] ?: '-') ?></dd>
                </div>
                <div>
                    <dt class="text-stone-500">Format / Genre</dt>
                    <dd class="mt-0.5 font-semibold text-stone-900"><?= esc($karya['format_or_genre'] ?: '-') ?></dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8">
        <h2 class="font-display text-2xl font-semibold text-stone-900">Daftar Soundtrack (<?= count($daftarLagu) ?>)</h2>
        <p class="mt-1 text-sm text-stone-500">Klik judul lagu untuk melihat deskripsi, kredit artis lengkap, dan kemunculan adegan.</p>

        <?php if (empty($daftarLagu)): ?>
            <p class="mt-4 text-sm text-stone-600">Belum ada soundtrack tercatat untuk karya ini.</p>
        <?php else: ?>
            <div class="mt-5 divide-y divide-stone-200">
                <?php foreach ($daftarLagu as $lagu): ?>
                    <?php
                    $gambarLagu = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                    $punyaAudio = ! empty($lagu['has_full_audio']);
                    ?>
                    <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <?php if ($gambarLagu !== ''): ?>
                                <img src="<?= esc($gambarLagu) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-12 h-12 rounded-lg object-cover border border-stone-200 shrink-0">
                            <?php endif; ?>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-semibold uppercase text-[#C2410C]"><?= esc(labelKategoriLagu($lagu['usage_type'] ?? '')) ?></span>
                                    <?php if (! empty($lagu['episode_context'])): ?>
                                        <span class="text-[11px] text-stone-500">&middot; <?= esc($lagu['episode_context']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="mt-0.5 text-sm sm:text-base font-semibold text-stone-900">
                                    <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="hover:text-[#1B4332] hover:underline">
                                        <?= esc($lagu['track_title']) ?>
                                    </a>
                                </h3>
                                <p class="mt-0.5 text-xs text-stone-600">
                                    <?= ! empty($lagu['artists_credits']) ? esc($lagu['artists_credits']) : 'Kredit artis belum terdata' ?>
                                    &middot; <span class="tabular-nums"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="px-3 py-1.5 rounded-lg border border-stone-300 bg-white text-xs font-medium text-stone-800 hover:bg-stone-100">
                                Detail
                            </a>
                            <?php if ($punyaAudio): ?>
                                <button type="button"
                                    class="tombol-putar-soundtrack inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#1B4332] text-white text-xs font-medium hover:bg-[#122D21]"
                                    data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                    data-track-title="<?= esc($lagu['track_title']) ?>"
                                    data-media-title="<?= esc($karya['title']) ?>"
                                    data-cover-url="<?= esc($gambarLagu) ?>">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4" /></svg>
                                    <span><?= $sudahLogin ? 'Putar' : 'Terkunci' ?></span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>
