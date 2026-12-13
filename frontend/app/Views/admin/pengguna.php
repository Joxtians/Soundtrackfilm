<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?= view('admin/_nav', ['judulHalaman' => $judulHalaman, 'tabAktif' => $tabAktif]) ?>

<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="px-4 sm:px-8 py-6 space-y-5">
    <div class="rounded-2xl border border-[#F59E0B]/25 bg-[#F59E0B]/10 px-4 py-3 text-xs text-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <span>Sistem menggunakan <strong class="text-white">2 peran saja (ADMIN tunggal &amp; USER)</strong>. Akun <code class="text-[#FBBF24]">ADMIN</code> dilindungi agar tidak dapat dinonaktifkan dari panel ini.</span>
        <a href="<?= base_url('admin/akun') ?>" class="font-bold text-[#FBBF24] hover:underline shrink-0">Kelola Sandi Admin &rarr;</a>
    </div>

    <form method="get" action="<?= base_url('admin/pengguna') ?>" class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-5">
            <label for="u-q" class="block text-[11px] font-semibold text-stone-400 mb-1">Cari Username / Email / Nama</label>
            <input id="u-q" type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Kata kunci pengguna..." class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
        </div>

        <div class="lg:col-span-2">
            <label for="u-role" class="block text-[11px] font-semibold text-stone-400 mb-1">Peran</label>
            <select id="u-role" name="role" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                <option value="">Semua Peran</option>
                <option value="ADMIN" <?= ($filterAktif['role'] ?? '') === 'ADMIN' ? 'selected' : '' ?>>ADMIN</option>
                <option value="USER" <?= ($filterAktif['role'] ?? '') === 'USER' ? 'selected' : '' ?>>USER</option>
            </select>
        </div>

        <div class="lg:col-span-3">
            <label for="u-status" class="block text-[11px] font-semibold text-stone-400 mb-1">Status Akun</label>
            <select id="u-status" name="status" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                <option value="">Semua Status</option>
                <option value="aktif" <?= ($filterAktif['status'] ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= ($filterAktif['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>

        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] px-3 py-2 text-xs font-bold text-[#09090B] transition-colors">
                Saring
            </button>
            <a href="<?= base_url('admin/pengguna') ?>" class="px-3 py-2 rounded-xl border border-white/15 text-xs font-semibold text-stone-300 hover:text-white">Reset</a>
        </div>
    </form>

    <div class="rounded-2xl border border-white/[0.08] bg-[#14141A] overflow-x-auto">
        <table class="w-full text-left text-xs min-w-[720px]">
            <thead class="border-b border-white/[0.08] text-[11px] uppercase tracking-wider text-stone-400">
                <tr>
                    <th class="py-3 px-4">Pengguna</th>
                    <th class="py-3 px-3">Peran</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3 text-right">Pemutaran</th>
                    <th class="py-3 px-3">Login Terakhir</th>
                    <th class="py-3 px-4 text-right">Kontrol</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06]">
                <?php if (empty($daftarPengguna)): ?>
                    <tr>
                        <td colspan="6" class="py-10 text-center text-stone-400">Tidak ada akun pengguna yang cocok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPengguna as $u): ?>
                        <?php
                        $peran        = strtoupper((string) ($u['role'] ?? 'USER'));
                        $adalahAdmin  = $peran === 'ADMIN';
                        $aktif        = ! empty($u['is_active']);
                        ?>
                        <tr class="hover:bg-white/[0.03] transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl <?= $adalahAdmin ? 'bg-[#E05A33] text-white' : 'bg-[#F59E0B]/20 text-[#FBBF24]' ?> text-xs font-bold flex items-center justify-center shrink-0">
                                        <?= esc(ambilInisialNama($u['full_name'] ?? $u['username'] ?? 'U')) ?>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-white truncate"><?= esc($u['full_name'] ?? $u['username']) ?></p>
                                        <p class="text-[11px] text-stone-400 truncate">@<?= esc($u['username']) ?> &middot; <?= esc($u['email']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded font-bold <?= $adalahAdmin ? 'bg-[#E05A33]/20 text-[#FDBA74]' : 'bg-white/[0.07] text-stone-200' ?>">
                                    <?= esc($peran) ?>
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded font-semibold <?= $aktif ? 'bg-[#2DD4BF]/15 text-[#2DD4BF]' : 'bg-[#E05A33]/15 text-[#FDBA74]' ?>">
                                    <?= $aktif ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right font-semibold text-white tabular-nums">
                                <?= number_format((int) ($u['total_diputar'] ?? 0), 0, ',', '.') ?>x
                            </td>
                            <td class="py-3 px-3 text-stone-400 tabular-nums">
                                <?= ! empty($u['last_login_at']) ? esc(substr((string) $u['last_login_at'], 0, 16)) : 'Belum pernah' ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <?php if ($adalahAdmin): ?>
                                    <span class="text-[11px] text-stone-500">Terlindungi</span>
                                <?php else: ?>
                                    <form method="post" action="<?= base_url('admin/pengguna/status/' . (int) $u['user_id']) ?>" class="inline" data-tanpa-pjax="true">
                                        <input type="hidden" name="is_active" value="<?= $aktif ? '0' : '1' ?>">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border text-[11px] font-semibold transition-colors <?= $aktif ? 'border-[#E05A33]/35 text-[#FDBA74] hover:bg-[#E05A33]/20' : 'border-[#2DD4BF]/35 text-[#2DD4BF] hover:bg-[#2DD4BF]/15' ?>">
                                            <?= $aktif ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between text-xs text-stone-400 tabular-nums">
        <span>Total: <?= number_format($totalData, 0, ',', '.') ?> akun terdaftar</span>
        <?php if ($totalHalaman > 1): ?>
            <div class="flex items-center gap-2">
                <?php if ($halamanAktif > 1): ?>
                    <a href="<?= base_url('admin/pengguna?page=' . ($halamanAktif - 1)) ?>" class="px-3 py-1.5 rounded-lg border border-white/15 text-white">Sebelumnya</a>
                <?php endif; ?>
                <?php if ($halamanAktif < $totalHalaman): ?>
                    <a href="<?= base_url('admin/pengguna?page=' . ($halamanAktif + 1)) ?>" class="px-3 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] font-bold">Berikutnya</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
