<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-[#1B4332] text-white font-display font-semibold text-2xl flex items-center justify-center shrink-0">
                <?= esc(ambilInisialNama($pengguna['full_name'] ?? $pengguna['username'] ?? 'U')) ?>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#C2410C]">Akun Aktif</p>
                <h1 class="font-display text-2xl font-semibold text-stone-900"><?= esc($pengguna['full_name'] ?? $pengguna['username'] ?? '-') ?></h1>
                <p class="text-sm text-stone-600">@<?= esc($pengguna['username'] ?? '-') ?> &middot; <?= esc($pengguna['email'] ?? '-') ?></p>
            </div>
        </div>

        <div class="rounded-xl border border-stone-200 bg-[#FAF8F5] px-5 py-3 text-right">
            <p class="text-xs text-stone-500">Total Audio Diputar</p>
            <p class="text-2xl font-semibold text-stone-900 tabular-nums"><?= number_format((int) ($totalDiputar ?? 0), 0, ',', '.') ?></p>
        </div>
    </section>

    <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8">
        <h2 class="font-display text-xl font-semibold text-stone-900">Riwayat Pemutaran Terbaru</h2>
        <p class="mt-1 text-sm text-stone-500">Aktivitas pemutaran audio yang tercatat pada akun Anda.</p>

        <?php if (empty($riwayatPutar)): ?>
            <p class="mt-4 text-sm text-stone-600">Anda belum memutar audio soundtrack apa pun.</p>
        <?php else: ?>
            <div class="mt-5 divide-y divide-stone-200">
                <?php foreach ($riwayatPutar as $item): ?>
                    <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <a href="<?= base_url('soundtrack/' . esc($item['slug'] ?? $item['track_id'])) ?>" class="text-sm font-semibold text-stone-900 hover:text-[#1B4332] hover:underline block truncate">
                                <?= esc($item['track_title'] ?? ('Track #' . $item['track_id'])) ?>
                            </a>
                            <p class="text-xs text-stone-500 truncate">
                                <?= esc(labelKategoriLagu($item['usage_type'] ?? '')) ?> &middot; <?= esc($item['media_title'] ?? '-') ?>
                            </p>
                        </div>
                        <span class="text-xs text-stone-500 tabular-nums shrink-0"><?= esc($item['played_at'] ?? '') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>
