<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="bg-gradient-to-b from-[#3A221C]/65 via-[#121212] to-[#121212] px-4 sm:px-6 pt-6 pb-5">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#E87A3E]">Katalog Layar &amp; Animasi</p>
            <h1 class="mt-1 text-2xl sm:text-4xl font-extrabold tracking-tight text-white">Film &amp; Anime</h1>
            <p class="mt-2 text-xs sm:text-sm text-[#B3B3B3] max-w-2xl tabular-nums">
                Menampilkan <?= number_format($totalData, 0, ',', '.') ?> karya terintegrasi dengan partner <span class="text-white font-semibold">ANITRACK</span> &amp; <span class="text-white font-semibold">BIOSKOP</span>.
            </p>
        </div>

        <form method="get" action="<?= base_url('karya') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 w-full lg:w-auto">
            <input type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Cari judul atau studio..." class="sm:col-span-2 rounded-full border border-white/15 bg-[#242424] px-4 py-2 text-xs sm:text-sm text-white placeholder:text-[#A7A7A7] focus:outline-none focus:border-white/50">
            <select name="media_type" class="rounded-full border border-white/15 bg-[#242424] px-4 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-white/50">
                <option value="">Semua Media</option>
                <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>Anime</option>
                <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Film</option>
            </select>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#1DB954] text-black text-xs sm:text-sm font-bold hover:bg-[#1ED760]">Filter</button>
        </form>
    </div>

    <!-- Pill Filter Cepat -->
    <div class="mt-4 flex items-center gap-2 overflow-x-auto pb-1">
        <a href="<?= base_url('karya') ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold <?= empty($filterAktif['media_type']) && empty($filterAktif['partner_source']) ? 'bg-white text-black' : 'bg-white/10 text-white hover:bg-white/20' ?>">Semua</a>
        <a href="<?= base_url('karya?media_type=ANIME') ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'bg-white text-black' : 'bg-white/10 text-white hover:bg-white/20' ?>">Anime</a>
        <a href="<?= base_url('karya?media_type=FILM') ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'bg-white text-black' : 'bg-white/10 text-white hover:bg-white/20' ?>">Film</a>
        <a href="<?= base_url('karya?partner_source=ANITRACK') ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'bg-white text-black' : 'bg-white/10 text-white hover:bg-white/20' ?>">ANITRACK</a>
        <a href="<?= base_url('karya?partner_source=BIOSKOP') ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'bg-white text-black' : 'bg-white/10 text-white hover:bg-white/20' ?>">BIOSKOP</a>
    </div>
</div>

<div class="px-4 sm:px-6 space-y-6">
    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-[#E87A3E]/50 bg-[#E87A3E]/15 p-4 text-sm text-white"><?= esc($kesalahanApi) ?></div>
    <?php endif; ?>

    <?php if (empty($daftarKarya)): ?>
        <div class="rounded-xl border border-white/10 bg-[#181818] p-10 text-center">
            <p class="text-base font-bold text-white">Tidak ada karya film atau anime yang cocok</p>
            <a href="<?= base_url('karya') ?>" class="mt-4 inline-block px-5 py-2 rounded-full bg-[#1DB954] text-black text-xs font-bold">Reset Filter</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($daftarKarya as $karya): ?>
                <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="group rounded-lg bg-[#181818] hover:bg-[#282828] p-3.5 transition-colors flex flex-col justify-between h-full">
                    <div>
                        <div class="relative aspect-[3/4] rounded-md overflow-hidden bg-[#242424] shadow-md mb-3">
                            <?php if (! empty($karya['poster_url'])): ?>
                                <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center text-[#B3B3B3]">
                                    <span class="text-sm font-bold"><?= esc($karya['title']) ?></span>
                                    <span class="mt-1 text-[11px]"><?= esc($karya['media_type']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

                            <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
                                <span class="px-2 py-0.5 rounded bg-black/75 text-[10px] font-bold text-white"><?= esc($karya['media_type']) ?></span>
                                <?php if (! empty($karya['partner_source'])): ?>
                                    <span class="px-2 py-0.5 rounded bg-[#E87A3E] text-[10px] font-bold text-black"><?= esc($karya['partner_source']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="absolute bottom-2.5 left-2.5 right-2.5 text-white">
                                <p class="text-[11px] text-white/80 tabular-nums"><?= esc((string) ($karya['release_year'] ?? '-')) ?> &middot; <?= esc($karya['country']) ?></p>
                            </div>
                        </div>

                        <h2 class="text-sm font-bold text-white line-clamp-2 group-hover:underline"><?= esc($karya['title']) ?></h2>
                        <p class="mt-1 text-xs text-[#B3B3B3] truncate"><?= esc($karya['studio_or_prod'] ?: $karya['format_or_genre'] ?: '-') ?></p>
                    </div>

                    <p class="mt-3 pt-2.5 border-t border-white/10 text-xs font-semibold text-[#1DB954] tabular-nums">
                        <?= (int) ($karya['total_tracks'] ?? 0) ?> soundtrack
                    </p>
                </a>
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
            <nav class="flex items-center justify-between border-t border-white/10 pt-5" aria-label="Navigasi halaman karya">
                <span class="text-xs text-[#B3B3B3] tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                <div class="flex items-center gap-2">
                    <?php if ($halamanAktif > 1): ?>
                        <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-1.5 rounded-full border border-white/20 text-xs font-bold text-white hover:border-white">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($halamanAktif < $totalHalaman): ?>
                        <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-1.5 rounded-full bg-[#1DB954] text-black text-xs font-bold hover:bg-[#1ED760]">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
