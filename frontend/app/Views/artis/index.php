<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="bg-gradient-to-b from-[#2A2A2A]/70 via-[#121212] to-[#121212] px-4 sm:px-6 pt-6 pb-5">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#1DB954]">Direktori Musisi</p>
            <h1 class="mt-1 text-2xl sm:text-4xl font-extrabold tracking-tight text-white">Artis, Vokalis &amp; Komposer</h1>
            <p class="mt-2 text-xs sm:text-sm text-[#B3B3B3] max-w-2xl tabular-nums">
                Menampilkan <?= number_format($totalData, 0, ',', '.') ?> profil artis dan komposer soundtrack film &amp; anime.
            </p>
        </div>

        <form method="get" action="<?= base_url('artis') ?>" class="flex flex-col sm:flex-row gap-2.5 w-full lg:w-auto">
            <input type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Cari nama artis atau bio..." class="sm:w-64 rounded-full border border-white/15 bg-[#242424] px-4 py-2 text-xs sm:text-sm text-white placeholder:text-[#A7A7A7] focus:outline-none focus:border-white/50">
            <select name="has_photo" class="rounded-full border border-white/15 bg-[#242424] px-4 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-white/50">
                <option value="">Semua Artis</option>
                <option value="true" <?= ($filterAktif['has_photo'] ?? '') === 'true' ? 'selected' : '' ?>>Punya Foto Profil</option>
            </select>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#1DB954] text-black text-xs sm:text-sm font-bold hover:bg-[#1ED760] transition-colors">
                Cari
            </button>
        </form>
    </div>
</div>

<div class="px-4 sm:px-6 space-y-6">
    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-[#E87A3E]/50 bg-[#E87A3E]/15 p-4 text-sm text-white"><?= esc($kesalahanApi) ?></div>
    <?php endif; ?>

    <?php if (empty($daftarArtis)): ?>
        <div class="rounded-xl border border-white/10 bg-[#181818] p-10 text-center">
            <p class="text-base font-bold text-white">Artis tidak ditemukan</p>
            <a href="<?= base_url('artis') ?>" class="mt-4 inline-block px-5 py-2 rounded-full bg-[#1DB954] text-black text-xs font-bold">Reset Pencarian</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($daftarArtis as $artis): ?>
                <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="group rounded-lg bg-[#181818] hover:bg-[#282828] p-4 transition-colors flex flex-col justify-between h-full">
                    <div>
                        <div class="aspect-square w-32 mx-auto rounded-full overflow-hidden bg-[#242424] shadow-lg mb-4">
                            <?php if (! empty($artis['photo_url'])): ?>
                                <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-[#1DB954]/20 text-[#1DB954] font-extrabold text-2xl">
                                    <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <h2 class="text-sm font-bold text-white text-center truncate group-hover:underline"><?= esc($artis['name']) ?></h2>
                        <p class="text-xs text-[#B3B3B3] text-center mt-0.5 tabular-nums">
                            <?= esc($artis['country'] ?: 'Asal tidak tercantum') ?> &middot; <?= number_format((int) ($artis['total_tracks'] ?? 0), 0, ',', '.') ?> trek
                        </p>
                        <p class="mt-3 text-xs text-[#B3B3B3] line-clamp-3 leading-relaxed">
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
            <nav class="flex items-center justify-between border-t border-white/10 pt-5" aria-label="Navigasi halaman artis">
                <span class="text-xs text-[#B3B3B3] tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                <div class="flex items-center gap-2">
                    <?php if ($halamanAktif > 1): ?>
                        <a href="<?= base_url('artis?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-1.5 rounded-full border border-white/20 text-xs font-bold text-white hover:border-white">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($halamanAktif < $totalHalaman): ?>
                        <a href="<?= base_url('artis?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-1.5 rounded-full bg-[#1DB954] text-black text-xs font-bold hover:bg-[#1ED760]">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
