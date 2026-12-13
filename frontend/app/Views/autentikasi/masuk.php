<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sampulSorotan = '';
if (! empty($trekSorotan)) {
    $sampulSorotan = $trekSorotan['cover_image_url'] ?: ($trekSorotan['poster_url'] ?? '');
}
$urlTabDaftar = base_url('daftar' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : ''));
?>
<div class="min-h-[calc(100vh-9rem)] px-4 sm:px-6 lg:px-10 py-6 sm:py-10 flex items-center justify-center">
    <div class="w-full max-w-5xl rounded-2xl border border-white/[0.08] bg-[#111116] overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-2xl">
        <!-- KOLOM KIRI: PANEL ATMOSFER SINEMATIK (STATIS) -->
        <aside class="lg:col-span-5 relative p-6 sm:p-8 flex flex-col justify-between bg-[#0D0D12] border-b lg:border-b-0 lg:border-r border-white/[0.07] overflow-hidden">
            <?php if ($sampulSorotan !== ''): ?>
                <img src="<?= esc($sampulSorotan) ?>" alt="Atmosfer BelakangLayar" class="absolute inset-0 w-full h-full object-cover opacity-25 scale-105">
            <?php endif; ?>
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#09090B]/85 via-[#09090B]/80 to-[#09090B]"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-[#F59E0B] text-[#09090B] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M8 15V9"/><path d="M12 17V7"/><path d="M16 14v-4"/></svg>
                    </span>
                    <div>
                        <p class="font-display font-bold text-base text-white leading-none">BelakangLayar</p>
                        <p class="text-[10px] uppercase tracking-widest text-[#FBBF24] mt-1">Cinema Sound Archive</p>
                    </div>
                </div>

                <h2 class="mt-7 font-display text-2xl sm:text-3xl font-bold text-white leading-[1.15] tracking-tight">
                    Dengar kembali tema ikonik film &amp; anime pilihan Anda.
                </h2>

                <ul class="mt-6 space-y-3.5 text-xs sm:text-sm text-stone-300">
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#2DD4BF] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><circle cx="12" cy="12" r="9"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
                        <span>Pemutar audio <strong class="text-white">durasi penuh</strong> untuk ratusan OST terverifikasi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#FBBF24] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                        <span>Terhubung langsung ke katalog <strong class="text-white">AniCine</strong> &amp; <strong class="text-white">NontonYuk</strong>.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#E05A33] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
                        <span>Riwayat putar &amp; antrean tetap berjalan saat berpindah halaman.</span>
                    </li>
                </ul>
            </div>

            <?php if (! empty($trekSorotan)): ?>
                <div class="relative z-10 mt-8 pt-4 border-t border-white/[0.08] flex items-center gap-3">
                    <?php if ($sampulSorotan !== ''): ?>
                        <img src="<?= esc($sampulSorotan) ?>" alt="<?= esc($trekSorotan['track_title']) ?>" class="w-11 h-11 rounded-lg object-cover border border-white/10 shrink-0">
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] uppercase tracking-wider font-bold text-[#2DD4BF]">Tersedia di Katalog</p>
                        <p class="text-xs font-semibold text-white truncate"><?= esc($trekSorotan['track_title']) ?></p>
                        <p class="text-[11px] text-stone-400 truncate tabular-nums">
                            <?= esc($trekSorotan['media_title']) ?> &middot; <?= esc(formatDurasiMs($trekSorotan['duration_ms'] ?? null)) ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </aside>

        <!-- KOLOM KANAN: FORM MASUK -->
        <section class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
            <!-- Switcher Masuk / Daftar -->
            <div class="inline-flex rounded-xl bg-white/[0.04] border border-white/[0.07] p-1 self-start mb-6" role="tablist" aria-label="Pilih mode autentikasi">
                <span class="px-4 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] text-xs font-bold">
                    Masuk Akun
                </span>
                <a href="<?= $urlTabDaftar ?>" class="px-4 py-1.5 rounded-lg text-xs font-semibold text-stone-300 hover:text-white transition-colors">
                    Daftar Baru
                </a>
            </div>

            <h1 class="font-display text-2xl sm:text-3xl font-bold text-white tracking-tight">Selamat Datang Kembali</h1>
            <p class="mt-1.5 text-xs sm:text-sm text-stone-400">
                Masuk memakai email atau username untuk mengakses pemutar penuh dan dashboard akun Anda.
            </p>

            <form method="post" action="<?= base_url('masuk') ?>" class="mt-6 space-y-4">
                <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

                <div>
                    <label for="input-identifier" class="block text-xs font-semibold text-stone-200 mb-1.5">Email atau Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-500 pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
                        </span>
                        <input id="input-identifier" type="text" name="identifier" value="<?= esc(old('identifier') ?? '') ?>" required autocomplete="username" placeholder="nama@email.com atau username" class="w-full rounded-xl border border-white/15 bg-[#09090B] pl-10 pr-4 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    </div>
                </div>

                <div>
                    <label for="input-password" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-500 pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input id="input-password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full rounded-xl border border-white/15 bg-[#09090B] pl-10 pr-16 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                        <button type="button" onclick="toggleSandi('input-password', this)" class="absolute inset-y-0 right-3.5 text-xs font-semibold text-stone-400 hover:text-[#FBBF24] transition-colors">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-bold text-[#09090B] hover:bg-[#FBBF24] transition-colors shadow-lg shadow-[#F59E0B]/10">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/[0.08] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-stone-400">
                <span>Belum memiliki akun? <a href="<?= $urlTabDaftar ?>" class="font-bold text-[#FBBF24] hover:underline">Daftar gratis di sini</a></span>
                <a href="<?= base_url('/') ?>" class="text-stone-400 hover:text-white">&larr; Kembali ke Katalog</a>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
