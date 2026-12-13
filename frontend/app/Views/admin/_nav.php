<?php
$tabSekarang = $tabAktif ?? 'ringkasan';
$daftarTab   = [
    'ringkasan'  => ['label' => 'Ringkasan',          'url' => base_url('admin')],
    'soundtrack' => ['label' => 'Kelola Soundtrack',  'url' => base_url('admin/soundtrack')],
    'pengguna'   => ['label' => 'Kelola Pengguna',    'url' => base_url('admin/pengguna')],
    'log-putar'  => ['label' => 'Log Pemutaran',      'url' => base_url('admin/log-putar')],
    'akun'       => ['label' => 'Akun & Sandi',       'url' => base_url('admin/akun')],
];
?>
<header class="bg-gradient-to-b from-[#231613] via-[#131318] to-[#09090B] px-4 sm:px-8 pt-6 pb-5 border-b border-white/[0.08]">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest">
                <span class="px-2 py-0.5 rounded bg-[#E05A33]/20 text-[#FDBA74] border border-[#E05A33]/35">Administrator Tunggal</span>
                <span class="text-stone-400">Studio Control Room</span>
            </div>
            <h1 class="mt-2 font-display text-2xl sm:text-3xl font-bold text-white tracking-tight">
                <?= esc($judulHalaman ?? 'Dashboard Administrator') ?>
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="<?= base_url('/') ?>" class="px-3.5 py-2 rounded-xl border border-white/15 hover:border-white/35 text-xs font-semibold text-stone-200 hover:text-white transition-colors">
                Lihat Katalog Publik
            </a>
            <a href="<?= base_url('admin/soundtrack/tambah') ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] text-xs font-bold transition-colors">
                + Tambah Soundtrack
            </a>
        </div>
    </div>

    <nav class="mt-5 flex items-center gap-1.5 overflow-x-auto pb-1 gulir-cinema" aria-label="Navigasi panel admin">
        <?php foreach ($daftarTab as $kode => $info): ?>
            <?php $aktif = $tabSekarang === $kode; ?>
            <a href="<?= $info['url'] ?>" class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors <?= $aktif ? 'bg-[#F59E0B] text-[#09090B]' : 'bg-white/[0.05] text-stone-300 hover:text-white hover:bg-white/[0.1]' ?>">
                <?= esc($info['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
