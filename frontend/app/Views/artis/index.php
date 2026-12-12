<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="px-4 sm:px-6 lg:px-8 pt-6 space-y-6">
    <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-6 sm:p-8 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#FBBF24]">Direktori Musisi BelakangLayar</p>
            <h1 class="mt-2 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">Artis, Vokalis &amp; Komposer</h1>
            <p class="mt-2 text-xs sm:text-sm text-stone-400 max-w-2xl tabular-nums">
                Menampilkan <?= number_format($totalData, 0, ',', '.') ?> profil artis dan komposer soundtrack film &amp; anime.
            </p>
        </div>

        <form method="get" action="<?= base_url('artis') ?>" class="flex flex-col sm:flex-row gap-2.5 w-full lg:w-auto">
            <input type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Cari nama artis atau bio..." class="sm:w-64 rounded-xl border border-white/15 bg-[#131317] px-4 py-2 text-xs sm:text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
            <select name="has_photo" class="rounded-xl border border-white/15 bg-[#131317] px-4 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                <option value="">Semua Artis</option>
                <option value="true" <?= ($filterAktif['has_photo'] ?? '') === 'true' ? 'selected' : '' ?>>Punya Foto Profil</option>
            </select>
            <button type="submit" class="px-5 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs sm:text-sm font-bold hover:bg-[#FBBF24] transition-colors">
                Cari
            </button>
        </form>
    </section>

    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-[#E05A33]/50 bg-[#E05A33]/15 p-4 text-sm text-white"><?= esc($kesalahanApi) ?></div>
    <?php endif; ?>

    <?php if (empty($daftarArtis)): ?>
        <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-10 text-center">
            <p class="font-display text-lg font-bold text-white">Artis tidak ditemukan</p>
            <a href="<?= base_url('artis') ?>" class="mt-4 inline-block px-5 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold">Reset Pencarian</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($daftarArtis as $artis): ?>
                <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="group rounded-2xl border border-white/[0.08] bg-[#1B1B21] hover:bg-[#24242C] p-4 transition-colors flex flex-col justify-between h-full">
                    <div>
                        <div class="aspect-square w-full rounded-xl overflow-hidden bg-[#131317] mb-3.5">
                            <?php if (! empty($artis['photo_url'])): ?>
                                <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-[#F59E0B]/15 text-[#FBBF24] font-display font-bold text-3xl">
                                    <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <h2 class="text-sm font-bold text-white group-hover:text-[#FBBF24] truncate"><?= esc($artis['name']) ?></h2>
                        <p class="text-xs text-stone-400 mt-0.5 tabular-nums">
                            <?= esc($artis['country'] ?: 'Asal tidak tercantum') ?> &middot; <?= number_format((int) ($artis['total_tracks'] ?? 0), 0, ',', '.') ?> trek
                        </p>
                        <p class="mt-2.5 text-xs text-stone-400 line-clamp-3 leading-relaxed">
                            <?= ! empty($artis['short_description']) ? esc($artis['short_description']) : 'Deskripsi profil artis belum tersedia.' ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($totalHalaman > 1): ?>
            <?php
            $queryDasar = array_filter([
                'q'         => $filterAktif['q'] ?? '',
                'has_photo' => $filterAktif['has_photo'] ?? '',
            ], static fn ($v) => $v !== '');
            ?>
            <nav class="flex items-center justify-between border-t border-white/[0.08] pt-5" aria-label="Navigasi halaman artis">
                <span class="text-xs text-stone-400 tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                <div class="flex items-center gap-2">
                    <?php if ($halamanAktif > 1): ?>
                        <a href="<?= base_url('artis?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-semibold text-white hover:border-white/40">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($halamanAktif < $totalHalaman): ?>
                        <a href="<?= base_url('artis?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
