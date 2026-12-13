<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sampulSorotan = '';
if (! empty($trekSorotan)) {
    $sampulSorotan = $trekSorotan['cover_image_url'] ?: ($trekSorotan['poster_url'] ?? '');
}
$urlTabMasuk = base_url('masuk' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : ''));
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
                    Satu akun untuk seluruh musik film &amp; anime.
                </h2>

                <ul class="mt-6 space-y-3.5 text-xs sm:text-sm text-stone-300">
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#2DD4BF] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Gratis &mdash; langsung buka <strong class="text-white">839+ soundtrack durasi penuh</strong>.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#FBBF24] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Simpan <strong class="text-white">riwayat putar pribadi</strong> &amp; statistik anime vs film.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#E05A33] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Kelola nama tampilan &amp; ubah kata sandi kapan saja dari dashboard.</span>
                    </li>
                </ul>
            </div>

            <?php if (! empty($trekSorotan)): ?>
                <div class="relative z-10 mt-8 pt-4 border-t border-white/[0.08] flex items-center gap-3">
                    <?php if ($sampulSorotan !== ''): ?>
                        <img src="<?= esc($sampulSorotan) ?>" alt="<?= esc($trekSorotan['track_title']) ?>" class="w-11 h-11 rounded-lg object-cover border border-white/10 shrink-0">
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] uppercase tracking-wider font-bold text-[#FBBF24]">Contoh Trek Aktif</p>
                        <p class="text-xs font-semibold text-white truncate"><?= esc($trekSorotan['track_title']) ?></p>
                        <p class="text-[11px] text-stone-400 truncate tabular-nums">
                            <?= esc($trekSorotan['media_title']) ?> &middot; <?= esc(formatDurasiMs($trekSorotan['duration_ms'] ?? null)) ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </aside>

        <!-- KOLOM KANAN: FORM PENDAFTARAN -->
        <section class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
            <div class="inline-flex rounded-xl bg-white/[0.04] border border-white/[0.07] p-1 self-start mb-6" role="tablist" aria-label="Pilih mode autentikasi">
                <a href="<?= $urlTabMasuk ?>" class="px-4 py-1.5 rounded-lg text-xs font-semibold text-stone-300 hover:text-white transition-colors">
                    Masuk Akun
                </a>
                <span class="px-4 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] text-xs font-bold">
                    Daftar Baru
                </span>
            </div>

            <h1 class="font-display text-2xl sm:text-3xl font-bold text-white tracking-tight">Buat Akun BelakangLayar</h1>
            <p class="mt-1.5 text-xs sm:text-sm text-stone-400">
                Pendaftaran baru otomatis aktif sebagai akun pendengar (<code class="text-stone-300">USER</code>).
            </p>

            <form method="post" action="<?= base_url('daftar') ?>" class="mt-6 space-y-4">
                <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="daftar-username" class="block text-xs font-semibold text-stone-200 mb-1.5">Username</label>
                        <input id="daftar-username" type="text" name="username" value="<?= esc(old('username') ?? '') ?>" required minlength="3" maxlength="50" autocomplete="username" placeholder="contoh: pendengar_ost" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    </div>

                    <div>
                        <label for="daftar-fullname" class="block text-xs font-semibold text-stone-200 mb-1.5">Nama Tampilan</label>
                        <input id="daftar-fullname" type="text" name="full_name" value="<?= esc(old('full_name') ?? '') ?>" maxlength="120" autocomplete="name" placeholder="Nama lengkap Anda" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    </div>
                </div>

                <div>
                    <label for="daftar-email" class="block text-xs font-semibold text-stone-200 mb-1.5">Alamat Email</label>
                    <input id="daftar-email" type="email" name="email" value="<?= esc(old('email') ?? '') ?>" required autocomplete="email" placeholder="nama@email.com" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="daftar-password" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="daftar-password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 karakter" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-14 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                            <button type="button" onclick="toggleSandiDaftar('daftar-password', this)" class="absolute inset-y-0 right-3 text-xs font-semibold text-stone-400 hover:text-[#FBBF24]">Lihat</button>
                        </div>
                    </div>

                    <div>
                        <label for="daftar-password-confirm" class="block text-xs font-semibold text-stone-200 mb-1.5">Konfirmasi Sandi</label>
                        <div class="relative">
                            <input id="daftar-password-confirm" type="password" name="password_confirm" required minlength="8" autocomplete="new-password" placeholder="Ulangi sandi" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-14 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                            <button type="button" onclick="toggleSandiDaftar('daftar-password-confirm', this)" class="absolute inset-y-0 right-3 text-xs font-semibold text-stone-400 hover:text-[#FBBF24]">Lihat</button>
                        </div>
                    </div>
                </div>
                <p class="text-[11px] text-stone-400">Gunakan minimal 8 karakter kombinasi huruf dan angka demi keamanan akun Anda.</p>

                <button type="submit" class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-bold text-[#09090B] hover:bg-[#FBBF24] transition-colors shadow-lg shadow-[#F59E0B]/10">
                    Buat Akun &amp; Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/[0.08] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-stone-400">
                <span>Sudah punya akun? <a href="<?= $urlTabMasuk ?>" class="font-bold text-[#FBBF24] hover:underline">Masuk di sini</a></span>
                <a href="<?= base_url('/') ?>" class="text-stone-400 hover:text-white">&larr; Kembali ke Katalog</a>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
