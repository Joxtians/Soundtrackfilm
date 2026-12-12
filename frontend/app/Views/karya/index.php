<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#C2410C]">Katalog Media</p>
                <h1 class="mt-2 font-display text-3xl sm:text-4xl font-semibold tracking-tight text-stone-900">Film &amp; Anime</h1>
                <p class="mt-2 text-sm text-stone-600 max-w-2xl">
                    Telusuri <?= number_format($totalData, 0, ',', '.') ?> judul film bioskop dan seri anime beserta integrasi partner <span class="font-medium text-stone-800">ANITRACK</span> &amp; <span class="font-medium text-stone-800">BIOSKOP</span>.
                </p>
            </div>

            <form method="get" action="<?= base_url('karya') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 w-full lg:w-auto">
                <input type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Cari judul atau studio..." class="sm:col-span-2 rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                <select name="media_type" class="rounded-lg border border-stone-300 bg-[#FAF8F5] px-3 py-2 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                    <option value="">Semua Media</option>
                    <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>Anime</option>
                    <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Film</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21]">Filter</button>
            </form>
        </div>
    </section>

    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900"><?= esc($kesalahanApi) ?></div>
    <?php endif; ?>

    <?php if (empty($daftarKarya)): ?>
        <div class="rounded-2xl border border-stone-200 bg-white p-10 text-center">
            <p class="font-display text-lg font-semibold text-stone-900">Tidak ada karya film atau anime yang cocok</p>
            <a href="<?= base_url('karya') ?>" class="mt-4 inline-block px-4 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium">Reset Filter</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($daftarKarya as $karya): ?>
                <article class="rounded-2xl border border-stone-200/80 bg-white overflow-hidden flex flex-col justify-between h-full group hover:border-stone-300 transition-colors">
                    <div>
                        <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="block relative aspect-[3/4] bg-stone-200 overflow-hidden">
                            <?php if (! empty($karya['poster_url'])): ?>
                                <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                            <?php else: ?>
                                <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center bg-stone-200 text-stone-600">
                                    <span class="font-display text-base font-semibold"><?= esc($karya['title']) ?></span>
                                    <span class="mt-1 text-xs text-stone-500"><?= esc($karya['media_type']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2 py-0.5 rounded bg-[#1B4332]/90 text-white text-[11px] font-semibold"><?= esc($karya['media_type']) ?></span>
                                <?php if (! empty($karya['partner_source'])): ?>
                                    <span class="px-2 py-0.5 rounded bg-[#C2410C]/90 text-white text-[11px] font-semibold"><?= esc($karya['partner_source']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="absolute bottom-3 left-3 right-3 text-white">
                                <p class="text-xs text-stone-200 tabular-nums"><?= esc((string) ($karya['release_year'] ?? '-')) ?> &middot; <?= esc($karya['country']) ?></p>
                                <h2 class="mt-0.5 font-display text-base font-semibold leading-snug line-clamp-2"><?= esc($karya['title']) ?></h2>
                            </div>
                        </a>

                        <div class="p-4 text-xs text-stone-600 space-y-1">
                            <p class="truncate"><span class="text-stone-400">Studio:</span> <?= esc($karya['studio_or_prod'] ?: '-') ?></p>
                            <p class="truncate"><span class="text-stone-400">Genre:</span> <?= esc($karya['format_or_genre'] ?: '-') ?></p>
                        </div>
                    </div>

                    <div class="px-4 py-3 border-t border-stone-100 bg-stone-50/60 flex items-center justify-between text-xs">
                        <span class="font-medium text-stone-700 tabular-nums"><?= (int) ($karya['total_tracks'] ?? 0) ?> soundtrack</span>
                        <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="font-semibold text-[#1B4332] hover:underline">Buka &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalHalaman > 1): ?>
            <?php
            $queryDasar = array_filter([
                'q'              => $filterAktif['q'] ?? '',
                'media_type'     => $filterAktif['media_type'] ?? '',
                'partner_source' => $filterAktif['partner_source'] ?? '',
            ], static fn ($v) => $v !== '');
            ?>
            <nav class="flex items-center justify-between border-t border-stone-200 pt-6" aria-label="Navigasi halaman karya">
                <span class="text-xs text-stone-500 tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                <div class="flex items-center gap-2">
                    <?php if ($halamanAktif > 1): ?>
                        <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm font-medium text-stone-800 hover:bg-stone-100">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($halamanAktif < $totalHalaman): ?>
                        <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-3.5 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21]">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
