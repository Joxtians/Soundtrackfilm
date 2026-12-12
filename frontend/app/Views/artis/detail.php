<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif     = session();
$sudahLogin    = ! empty($sesiAktif->get('access_token'));
$daftarLagu    = $artis['soundtracks'] ?? [];
$laguPutarAwal = null;
foreach ($daftarLagu as $kandidat) {
    if (! empty($kandidat['has_full_audio'])) {
        $laguPutarAwal = $kandidat;
        break;
    }
}
?>

<section class="bg-gradient-to-b from-[#261E14] via-[#18171B] to-[#131317] px-4 sm:px-8 pt-6 pb-8 border-b border-white/[0.08]">
    <nav class="text-xs text-stone-400 mb-6 flex items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('artis') ?>" class="hover:text-white">Artis &amp; Komposer</a>
        <span>/</span>
        <span class="text-white font-semibold"><?= esc($artis['name']) ?></span>
    </nav>

    <div class="flex flex-col sm:flex-row gap-6 sm:items-end">
        <?php if (! empty($artis['photo_url'])): ?>
            <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" class="w-36 h-36 sm:w-48 sm:h-48 rounded-2xl object-cover border border-white/10 shadow-2xl shrink-0 bg-[#1B1B21]">
        <?php else: ?>
            <div class="w-36 h-36 sm:w-48 sm:h-48 rounded-2xl bg-[#F59E0B]/15 text-[#FBBF24] font-display font-bold text-5xl flex items-center justify-center border border-white/10 shrink-0">
                <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
            </div>
        <?php endif; ?>

        <div class="min-w-0 flex-1">
            <p class="text-xs font-bold uppercase tracking-widest text-[#FBBF24]">Profil Artis &amp; Komposer</p>
            <h1 class="mt-2 font-display text-3xl sm:text-5xl font-bold tracking-tight text-white"><?= esc($artis['name']) ?></h1>
            <p class="mt-2 text-xs sm:text-sm text-stone-300 tabular-nums">
                <?= esc($artis['country'] ?: 'Asal tidak tercantum') ?> &middot; <?= count($daftarLagu) ?> soundtrack tercatat
            </p>
            <p class="mt-3 text-xs sm:text-sm text-stone-400 leading-relaxed max-w-3xl">
                <?= ! empty($artis['short_description']) ? esc($artis['short_description']) : 'Deskripsi profil artis belum tersedia.' ?>
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <?php if ($laguPutarAwal): ?>
                    <?php $gambarAwal = $laguPutarAwal['cover_image_url'] ?: ($laguPutarAwal['poster_url'] ?? ''); ?>
                    <button type="button"
                        class="tombol-putar-soundtrack inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] text-xs sm:text-sm font-bold transition-colors"
                        data-track-id="<?= esc((string) $laguPutarAwal['track_id']) ?>"
                        data-track-slug="<?= esc($laguPutarAwal['slug']) ?>"
                        data-track-title="<?= esc($laguPutarAwal['track_title']) ?>"
                        data-media-title="<?= esc($laguPutarAwal['media_title']) ?>"
                        data-cover-url="<?= esc($gambarAwal) ?>">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        <span>Putar Trek Populer</span>
                    </button>
                <?php endif; ?>

                <button type="button" class="tombol-salin-tautan inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/15 bg-black/30 text-xs font-semibold text-stone-200 hover:border-white/40 transition-colors" data-url="<?= esc(current_url()) ?>">
                    <span>Salin Tautan Profil</span>
                </button>
            </div>
        </div>
    </div>
</section>

<section class="px-4 sm:px-8 py-6">
    <h2 class="font-display text-xl font-bold text-white mb-4">Diskografi Soundtrack</h2>

    <?php if (empty($daftarLagu)): ?>
        <p class="text-sm text-stone-400">Belum ada soundtrack yang terhubung dengan artis ini.</p>
    <?php else: ?>
        <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21]/60 overflow-hidden">
            <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-3 border-b border-white/[0.08] text-[11px] font-bold uppercase tracking-wider text-stone-400">
                <div class="col-span-1 text-center">Putar</div>
                <div class="col-span-5">Judul Lagu</div>
                <div class="col-span-3">Film / Anime</div>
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
                                    data-media-title="<?= esc($lagu['media_title']) ?>"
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

                        <div class="col-span-10 sm:col-span-6 md:col-span-5 flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-lg bg-[#131317] overflow-hidden shrink-0">
                                <?php if ($gambarLagu !== ''): ?>
                                    <img src="<?= esc($gambarLagu) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                    <?= esc($lagu['track_title']) ?>
                                </a>
                                <p class="text-xs text-stone-400 truncate"><?= esc($lagu['album_name'] ?: $artis['name']) ?></p>
                            </div>
                        </div>

                        <div class="hidden md:block md:col-span-3 min-w-0">
                            <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="text-xs text-stone-300 hover:text-[#FBBF24] block truncate">
                                <?= esc($lagu['media_title']) ?><?= ! empty($lagu['release_year']) ? ' (' . esc((string) $lagu['release_year']) . ')' : '' ?>
                            </a>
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
