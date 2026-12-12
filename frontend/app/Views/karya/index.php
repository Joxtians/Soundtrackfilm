<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="px-4 sm:px-6 lg:px-8 pt-6 space-y-6">
    <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-6 sm:p-8 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#FBBF24]">Katalog Layar &amp; Animasi</p>
                <h1 class="mt-2 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">Film &amp; Anime</h1>
                <p class="mt-2 text-xs sm:text-sm text-stone-400 max-w-2xl tabular-nums">
                    Menampilkan <?= number_format($totalData, 0, ',', '.') ?> karya terintegrasi dengan mitra <span class="text-[#2DD4BF] font-semibold">ANITRACK</span> &amp; <span class="text-[#E05A33] font-semibold">BIOSKOP</span>.
                </p>
            </div>

            <form method="get" action="<?= base_url('karya') ?>" class="grid grid-cols-1 sm:grid-cols-6 gap-2.5 w-full lg:w-auto">
                <input type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Cari judul atau studio..." class="sm:col-span-2 rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2 text-xs text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                <select name="media_type" class="rounded-xl border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                    <option value="">Semua Media</option>
                    <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>Anime</option>
                    <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>Film</option>
                </select>
                <select name="partner_source" class="rounded-xl border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                    <option value="">Semua Mitra</option>
                    <option value="ANITRACK" <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK</option>
                    <option value="BIOSKOP" <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP</option>
                </select>
                <input type="number" name="release_year" value="<?= esc($filterAktif['release_year'] ?? '') ?>" placeholder="Tahun (2013)" min="1950" max="2035" class="rounded-xl border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] tabular-nums">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">Filter</button>
            </form>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <a href="<?= base_url('karya') ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= empty($filterAktif['media_type']) && empty($filterAktif['partner_source']) && empty($filterAktif['release_year']) ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">Semua</a>
            <a href="<?= base_url('karya?media_type=ANIME') ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">Anime</a>
            <a href="<?= base_url('karya?media_type=FILM') ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">Film</a>
            <a href="<?= base_url('karya?partner_source=ANITRACK') ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">ANITRACK</a>
            <a href="<?= base_url('karya?partner_source=BIOSKOP') ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">BIOSKOP</a>
        </div>
    </section>

    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-[#E05A33]/50 bg-[#E05A33]/15 p-4 text-sm text-white"><?= esc($kesalahanApi) ?></div>
    <?php endif; ?>

    <?php if (empty($daftarKarya)): ?>
        <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-10 text-center">
            <p class="font-display text-lg font-bold text-white">Tidak ada karya film atau anime yang cocok</p>
            <a href="<?= base_url('karya') ?>" class="mt-4 inline-block px-5 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold">Reset Filter</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($daftarKarya as $karya): ?>
                <?php $isAnime = strtoupper((string) ($karya['media_type'] ?? '')) === 'ANIME'; ?>
                <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="group rounded-2xl border border-white/[0.08] bg-[#1B1B21] hover:bg-[#24242C] p-3.5 transition-colors flex flex-col justify-between h-full">
                    <div>
                        <div class="relative aspect-[3/4] rounded-xl overflow-hidden bg-[#131317] mb-3">
                            <?php if (! empty($karya['poster_url'])): ?>
                                <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center text-stone-400">
                                    <span class="text-sm font-bold"><?= esc($karya['title']) ?></span>
                                    <span class="mt-1 text-[11px]"><?= esc($karya['media_type']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/85 via-transparent to-transparent"></div>

                            <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
                                <span class="px-2 py-0.5 rounded-md bg-black/75 text-[10px] font-bold <?= $isAnime ? 'text-[#2DD4BF]' : 'text-[#E05A33]' ?>"><?= esc($karya['media_type']) ?></span>
                                <?php if (! empty($karya['partner_source'])): ?>
                                    <span class="px-2 py-0.5 rounded-md bg-[#F59E0B] text-[10px] font-bold text-[#0B0B0D]"><?= esc($karya['partner_source']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="absolute bottom-2.5 left-2.5 right-2.5 text-white">
                                <p class="text-[11px] text-white/80 tabular-nums"><?= esc((string) ($karya['release_year'] ?? '-')) ?> &middot; <?= esc($karya['country']) ?></p>
                            </div>
                        </div>

                        <h2 class="text-sm font-bold text-white line-clamp-2 group-hover:text-[#FBBF24]"><?= esc($karya['title']) ?></h2>
                        <p class="mt-1 text-xs text-stone-400 truncate"><?= esc($karya['studio_or_prod'] ?: $karya['format_or_genre'] ?: '-') ?></p>
                    </div>

                    <p class="mt-3 pt-2.5 border-t border-white/[0.08] text-xs font-semibold text-[#FBBF24] tabular-nums">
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
                'release_year'   => $filterAktif['release_year'] ?? '',
            ], static fn ($v) => $v !== '');
            ?>
            <nav class="flex items-center justify-between border-t border-white/[0.08] pt-5" aria-label="Navigasi halaman karya">
                <span class="text-xs text-stone-400 tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
                <div class="flex items-center gap-2">
                    <?php if ($halamanAktif > 1): ?>
                        <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-semibold text-white hover:border-white/40">Sebelumnya</a>
                    <?php endif; ?>
                    <?php if ($halamanAktif < $totalHalaman): ?>
                        <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">Berikutnya</a>
                    <?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
