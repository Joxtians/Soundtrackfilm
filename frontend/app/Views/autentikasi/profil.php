<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<section class="bg-gradient-to-b from-[#261E14] via-[#19181B] to-[#131317] px-4 sm:px-8 pt-8 pb-8 border-b border-white/[0.08]">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div class="flex items-center gap-5">
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-[#F59E0B] text-[#0B0B0D] font-display font-bold text-3xl sm:text-4xl flex items-center justify-center shadow-2xl shrink-0">
                <?= esc(ambilInisialNama($pengguna['full_name'] ?? $pengguna['username'] ?? 'U')) ?>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#FBBF24]">Profil BelakangLayar</p>
                <h1 class="mt-1 font-display text-3xl sm:text-4xl font-bold text-white tracking-tight"><?= esc($pengguna['full_name'] ?? $pengguna['username'] ?? '-') ?></h1>
                <p class="mt-1.5 text-xs sm:text-sm text-stone-300">
                    @<?= esc($pengguna['username'] ?? '-') ?> &middot; <?= esc($pengguna['email'] ?? '-') ?>
                </p>
            </div>
        </div>

        <div class="rounded-2xl bg-black/40 border border-white/10 px-5 py-3 text-left sm:text-right">
            <p class="text-xs text-stone-400">Total Audio Diputar</p>
            <p class="text-2xl font-bold text-[#FBBF24] tabular-nums"><?= number_format((int) ($totalDiputar ?? 0), 0, ',', '.') ?></p>
        </div>
    </div>
</section>

<section class="px-4 sm:px-8 py-6">
    <h2 class="font-display text-xl font-bold text-white mb-1">Baru Saja Diputar</h2>
    <p class="text-xs text-stone-400 mb-4">Riwayat pemutaran audio terbaru yang tercatat di akun Anda.</p>

    <?php if (empty($riwayatPutar)): ?>
        <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-8 text-center">
            <p class="text-sm font-semibold text-white">Anda belum memutar audio soundtrack apa pun</p>
            <a href="<?= base_url('/?has_audio=true') ?>" class="mt-4 inline-block px-5 py-2.5 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">
                Jelajahi Trek Siap Putar
            </a>
        </div>
    <?php else: ?>
        <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21]/60 divide-y divide-white/[0.06] overflow-hidden">
            <?php foreach ($riwayatPutar as $indeks => $item): ?>
                <?php $gambarItem = $item['cover_image_url'] ?? ''; ?>
                <div class="baris-trek grid grid-cols-12 gap-3 items-center px-4 py-3 hover:bg-[#24242C] transition-colors" data-track-id="<?= esc((string) $item['track_id']) ?>">
                    <div class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2">
                        <span class="hidden lg:inline-block teks-nomor-trek text-[11px] text-stone-500 tabular-nums w-4 text-right"><?= $indeks + 1 ?></span>
                        <span class="gelombang-aktif hidden" aria-hidden="true"><span></span><span></span><span></span></span>
                        <button type="button"
                            class="tombol-putar-soundtrack w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] flex items-center justify-center shrink-0"
                            data-track-id="<?= esc((string) $item['track_id']) ?>"
                            data-track-slug="<?= esc($item['slug'] ?? $item['track_id']) ?>"
                            data-track-title="<?= esc($item['track_title'] ?? ('Track #' . $item['track_id'])) ?>"
                            data-media-title="<?= esc($item['media_title'] ?? '') ?>"
                            data-cover-url="<?= esc($gambarItem) ?>"
                            aria-label="Putar ulang <?= esc($item['track_title'] ?? '') ?>">
                            <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        </button>
                    </div>

                    <div class="col-span-10 sm:col-span-7 flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-[#131317] overflow-hidden shrink-0">
                            <?php if ($gambarItem !== ''): ?>
                                <img src="<?= esc($gambarItem) ?>" alt="<?= esc($item['track_title'] ?? '') ?>" class="w-full h-full object-cover">
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <a href="<?= base_url('soundtrack/' . esc($item['slug'] ?? $item['track_id'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                <?= esc($item['track_title'] ?? ('Track #' . $item['track_id'])) ?>
                            </a>
                            <p class="text-xs text-stone-400 truncate">
                                <?= esc(labelKategoriLagu($item['usage_type'] ?? '')) ?> &middot; <?= esc($item['media_title'] ?? '-') ?>
                            </p>
                        </div>
                    </div>

                    <div class="hidden sm:block sm:col-span-4 text-right text-xs text-stone-400 tabular-nums">
                        <?= esc($item['played_at'] ?? '') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
