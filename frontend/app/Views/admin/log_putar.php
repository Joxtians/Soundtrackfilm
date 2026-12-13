<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?= view('admin/_nav', ['judulHalaman' => $judulHalaman, 'tabAktif' => $tabAktif]) ?>

<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="px-4 sm:px-8 py-6 space-y-5">
    <form method="get" action="<?= base_url('admin/log-putar') ?>" class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-4 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-6">
            <label for="log-q" class="block text-[11px] font-semibold text-stone-400 mb-1">Cari Username atau Judul Lagu</label>
            <input id="log-q" type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="username atau judul soundtrack..." class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
        </div>

        <div class="sm:col-span-3">
            <label for="log-media" class="block text-[11px] font-semibold text-stone-400 mb-1">Tipe Media</label>
            <select id="log-media" name="media_type" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                <option value="">Semua Media</option>
                <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>ANIME</option>
                <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>FILM</option>
            </select>
        </div>

        <div class="sm:col-span-3 flex items-center gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] px-3 py-2 text-xs font-bold text-[#09090B] transition-colors">
                Filter Log
            </button>
            <a href="<?= base_url('admin/log-putar') ?>" class="px-3 py-2 rounded-xl border border-white/15 text-xs font-semibold text-stone-300 hover:text-white">Reset</a>
        </div>
    </form>

    <div class="rounded-2xl border border-white/[0.08] bg-[#14141A] overflow-x-auto">
        <table class="w-full text-left text-xs min-w-[720px]">
            <thead class="border-b border-white/[0.08] text-[11px] uppercase tracking-wider text-stone-400">
                <tr>
                    <th class="py-3 px-4">Waktu Putar</th>
                    <th class="py-3 px-3">Pengguna</th>
                    <th class="py-3 px-3">Soundtrack</th>
                    <th class="py-3 px-3">Karya</th>
                    <th class="py-3 px-4 text-right">Uji Putar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06]">
                <?php if (empty($daftarLog)): ?>
                    <tr>
                        <td colspan="5" class="py-10 text-center text-stone-400">Belum ada log pemutaran audio yang cocok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarLog as $log): ?>
                        <?php $isFilm = strtoupper((string) ($log['media_type'] ?? '')) === 'FILM'; ?>
                        <tr class="hover:bg-white/[0.03] transition-colors">
                            <td class="py-3 px-4 text-stone-300 tabular-nums">
                                <?= esc(substr((string) ($log['played_at'] ?? ''), 0, 19)) ?>
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-semibold text-white">@<?= esc($log['username'] ?? '-') ?></span>
                                <span class="ml-1 text-[10px] <?= strtoupper((string) ($log['role'] ?? '')) === 'ADMIN' ? 'text-[#FDBA74]' : 'text-stone-400' ?>"><?= esc($log['role'] ?? 'USER') ?></span>
                            </td>
                            <td class="py-3 px-3">
                                <a href="<?= base_url('soundtrack/' . esc($log['slug'] ?? $log['track_id'])) ?>" class="font-semibold text-white hover:text-[#FBBF24]">
                                    <?= esc($log['track_title'] ?? ('Track #' . $log['track_id'])) ?>
                                </a>
                            </td>
                            <td class="py-3 px-3 text-stone-300">
                                <span class="<?= $isFilm ? 'text-[#E05A33]' : 'text-[#2DD4BF]' ?> font-bold mr-1"><?= esc($log['media_type'] ?? '-') ?></span>
                                <?= esc($log['media_title'] ?? '-') ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <button type="button"
                                    class="tombol-putar-soundtrack px-2.5 py-1.5 rounded-lg bg-[#F59E0B]/15 hover:bg-[#F59E0B] text-[#FBBF24] hover:text-[#09090B] font-semibold transition-colors"
                                    data-track-id="<?= esc((string) $log['track_id']) ?>"
                                    data-track-slug="<?= esc($log['slug'] ?? $log['track_id']) ?>"
                                    data-track-title="<?= esc($log['track_title'] ?? '') ?>"
                                    data-media-title="<?= esc($log['media_title'] ?? '') ?>"
                                    data-cover-url="<?= esc($log['cover_image_url'] ?? '') ?>">
                                    Putar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between text-xs text-stone-400 tabular-nums">
        <span>Total: <?= number_format($totalData, 0, ',', '.') ?> catatan pemutaran</span>
        <?php if ($totalHalaman > 1): ?>
            <div class="flex items-center gap-2">
                <?php if ($halamanAktif > 1): ?>
                    <a href="<?= base_url('admin/log-putar?page=' . ($halamanAktif - 1)) ?>" class="px-3 py-1.5 rounded-lg border border-white/15 text-white">Sebelumnya</a>
                <?php endif; ?>
                <?php if ($halamanAktif < $totalHalaman): ?>
                    <a href="<?= base_url('admin/log-putar?page=' . ($halamanAktif + 1)) ?>" class="px-3 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] font-bold">Berikutnya</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
