<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif    = session();
$sudahLogin   = ! empty($sesiAktif->get('access_token'));
$daftarLagu   = $artis['soundtracks'] ?? [];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <nav class="text-xs text-stone-500 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('artis') ?>" class="hover:text-stone-900">Artis &amp; Komposer</a>
        <span>/</span>
        <span class="text-stone-800 font-medium"><?= esc($artis['name']) ?></span>
    </nav>

    <!-- Header Profil Artis -->
    <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8 flex flex-col sm:flex-row gap-6 items-start">
        <?php if (! empty($artis['photo_url'])): ?>
            <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" class="w-28 h-28 sm:w-32 sm:h-32 rounded-2xl object-cover border border-stone-200 shrink-0 bg-stone-100">
        <?php else: ?>
            <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-2xl bg-[#1B4332] text-white font-display font-semibold text-3xl flex items-center justify-center shrink-0">
                <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
            </div>
        <?php endif; ?>

        <div class="min-w-0 flex-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#C2410C]">Profil Artis &amp; Komposer</p>
            <h1 class="mt-1 font-display text-3xl sm:text-4xl font-semibold text-stone-900"><?= esc($artis['name']) ?></h1>
            <p class="mt-1 text-sm text-stone-500 tabular-nums">
                <?= esc($artis['country'] ?: 'Asal tidak tercantum') ?> &middot; <?= count($daftarLagu) ?> soundtrack tercatat
            </p>
            <p class="mt-4 text-sm sm:text-base text-stone-700 leading-relaxed max-w-3xl">
                <?= ! empty($artis['short_description']) ? esc($artis['short_description']) : 'Deskripsi profil artis belum tersedia.' ?>
            </p>
        </div>
    </section>

    <!-- Diskografi Soundtrack Artis -->
    <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8">
        <h2 class="font-display text-2xl font-semibold text-stone-900">Daftar Soundtrack Terkait</h2>
        <p class="mt-1 text-sm text-stone-500">Seluruh lagu film dan anime yang melibatkan <?= esc($artis['name']) ?>.</p>

        <?php if (empty($daftarLagu)): ?>
            <p class="mt-4 text-sm text-stone-600">Belum ada soundtrack yang terhubung dengan artis ini.</p>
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
                                <h3 class="text-sm sm:text-base font-semibold text-stone-900">
                                    <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="hover:text-[#1B4332] hover:underline">
                                        <?= esc($lagu['track_title']) ?>
                                    </a>
                                </h3>
                                <p class="mt-0.5 text-xs text-stone-600">
                                    <span class="font-medium text-[#C2410C]"><?= esc(labelKategoriLagu($lagu['usage_type'] ?? '')) ?></span>
                                    &middot; <?= esc($lagu['media_title']) ?><?= ! empty($lagu['release_year']) ? ' (' . esc((string) $lagu['release_year']) . ')' : '' ?>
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
                                    data-media-title="<?= esc($lagu['media_title']) ?>"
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
