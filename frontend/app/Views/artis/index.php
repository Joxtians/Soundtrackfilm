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
                <p class="text-xs font-semibold uppercase tracking-widest text-[#C2410C]">Direktori Musisi</p>
                <h1 class="mt-2 font-display text-3xl sm:text-4xl font-semibold tracking-tight text-stone-900">Artis, Vokalis &amp; Komposer</h1>
                <p class="mt-2 text-sm text-stone-600 max-w-2xl">
                    Telusuri profil lengkap <?= number_format($totalData, 0, ',', '.') ?> artis dan komposer beserta seluruh karya soundtrack yang mereka bawakan atau gubah.
                </p>
            </div>

            <form method="get" action="<?= base_url('artis') ?>" class="flex flex-col sm:flex-row gap-2.5 w-full lg:w-auto">
                <input type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Cari nama artis atau bio..." class="sm:w-64 rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                <select name="has_photo" class="rounded-lg border border-stone-300 bg-[#FAF8F5] px-3 py-2 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
                    <option value="">Semua Artis</option>
                    <option value="true" <?= ($filterAktif['has_photo'] ?? '') === 'true' ? 'selected' : '' ?>>Punya Foto Profil</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21] transition-colors">
                    Cari
                </button>
            </form>
        </div>
    </section>

    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900"><?= esc($kesalahanApi) ?></div>
    <?php endif; ?>

    <?php if (empty($daftarArtis)): ?>
        <div class="rounded-2xl border border-stone-200 bg-white p-10 text-center">
            <p class="font-display text-lg font-semibold text-stone-900">Artis tidak ditemukan</p>
            <a href="<?= base_url('artis') ?>" class="mt-4 inline-block px-4 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium">Reset Pencarian</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($daftarArtis as $artis): ?>
                <article class="rounded-2xl border border-stone-200/80 bg-white p-5 flex flex-col justify-between h-full hover:border-stone-300 transition-colors">
                    <div class="flex items-start gap-4">
                        <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="shrink-0">
                            <?php if (! empty($artis['photo_url'])): ?>
                                <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" loading="lazy" class="w-16 h-16 rounded-full object-cover border border-stone-200 bg-stone-100">
                            <?php else: ?>
                                <div class="w-16 h-16 rounded-full bg-[#1B4332] text-white font-display font-semibold text-lg flex items-center justify-center">
                                    <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </a>

                        <div class="min-w-0 flex-1">
                            <h2 class="font-display text-lg font-semibold text-stone-900 truncate">
                                <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="hover:text-[#1B4332] hover:underline">
                                    <?= esc($artis['name']) ?>
                                </a>
                            </h2>
                            <p class="text-xs text-stone-500 mt-0.5 tabular-nums">
                                <?= esc($artis['country'] ?: 'Asal tidak tercantum') ?> &middot; <?= number_format((int) ($artis['total_tracks'] ?? 0), 0, ',', '.') ?> trek
                            </p>
                            <p class="mt-2.5 text-sm text-stone-600 line-clamp-3 leading-relaxed">
                                <?= ! empty($artis['short_description']) ? esc($artis['short_description']) : 'Deskripsi profil artis belum tersedia.' ?>
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex justify-end">
                        <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="text-xs font-semibold text-[#1B4332] hover:underline">
                            Lihat Profil &amp; Diskografi &rarr;
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalHalaman > 1): ?>
            <?php
            $queryDasar = array_filter([
                'q'         => $filterAktif['q'] ?? '',
                'has_photo' => $filterAktif['has_photo'] ?? '',
            ], static fn ($v) => $v !== '');
            ?>
            <nav class="flex items-center justify-between border-t border-stone-200 pt-6" aria-label="Navigasi halaman artis">
                <span class="text-xs text-stone-500 tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                <div class="flex items-center gap-2">
                    <?php if ($halamanAktif > 1): ?>
                        <a href="<?= base_url('artis?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm font-medium text-stone-800 hover:bg-stone-100">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($halamanAktif < $totalHalaman): ?>
                        <a href="<?= base_url('artis?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-3.5 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21]">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
