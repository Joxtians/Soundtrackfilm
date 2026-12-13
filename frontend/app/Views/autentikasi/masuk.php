<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$urlTabDaftar = base_url('daftar' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : ''));
?>
<div class="min-h-[calc(100vh-10rem)] px-4 py-8 sm:py-12 flex items-center justify-center">
    <div class="w-full max-w-md rounded-2xl border border-white/[0.08] bg-[#14141A] p-6 sm:p-8 shadow-2xl">
        <!-- Switcher Masuk / Daftar -->
        <div class="inline-flex rounded-xl bg-[#09090B] border border-white/[0.07] p-1 mb-6" role="tablist" aria-label="Pilih mode autentikasi">
            <span class="px-4 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] text-xs font-bold">
                Masuk Akun
            </span>
            <a href="<?= $urlTabDaftar ?>" class="px-4 py-1.5 rounded-lg text-xs font-semibold text-stone-300 hover:text-white transition-colors">
                Daftar Baru
            </a>
        </div>

        <h1 class="font-display text-2xl sm:text-3xl font-bold text-white tracking-tight">Masuk ke Akun</h1>
        <p class="mt-1.5 text-xs sm:text-sm text-stone-400">
            Gunakan email atau username untuk mengakses pemutar audio durasi penuh BelakangLayar.
        </p>

        <form id="form-masuk-akun" method="post" action="<?= base_url('masuk') ?>" class="mt-6 space-y-4" autocomplete="off" data-tanpa-pjax="true" novalidate>
            <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

            <div id="notifikasi-error-masuk" role="alert" class="hidden rounded-xl border border-red-500/45 bg-red-500/15 px-3.5 py-2.5 text-xs sm:text-sm text-red-100"></div>

            <div>
                <label for="input-identifier" class="block text-xs font-semibold text-stone-200 mb-1.5">Email atau Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-500 pointer-events-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
                    </span>
                    <input id="input-identifier" type="text" name="identifier" value="" required autocomplete="off" readonly data-cegah-autofill="true" placeholder="nama@email.com atau username" class="w-full rounded-xl border border-white/15 bg-[#09090B] pl-10 pr-4 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <label for="input-password" class="block text-xs font-semibold text-stone-200">Kata Sandi</label>
                    <a href="<?= base_url('lupa-sandi') ?>" class="text-[11px] font-semibold text-[#FBBF24] hover:underline">Lupa kata sandi?</a>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-500 pointer-events-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input id="input-password" type="password" name="password" value="" required autocomplete="new-password" readonly data-cegah-autofill="true" placeholder="Masukkan kata sandi" class="w-full rounded-xl border border-white/15 bg-[#09090B] pl-10 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    <button type="button" onclick="toggleSandi('input-password', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24] transition-colors" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                        <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                    </button>
                </div>
            </div>

            <button id="tombol-submit-masuk" type="submit" class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-bold text-[#09090B] hover:bg-[#FBBF24] transition-colors">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-white/[0.08] flex items-center justify-between gap-2 text-xs text-stone-400">
            <span>Belum punya akun? <a href="<?= $urlTabDaftar ?>" class="font-bold text-[#FBBF24] hover:underline">Daftar gratis</a></span>
            <a href="<?= base_url('/') ?>" class="text-stone-400 hover:text-white">&larr; Katalog</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
