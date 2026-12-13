<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$urlTabMasuk = base_url('masuk' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : ''));
?>
<div class="min-h-[calc(100vh-10rem)] px-4 py-8 sm:py-12 flex items-center justify-center">
    <div class="w-full max-w-md rounded-2xl border border-white/[0.08] bg-[#14141A] p-6 sm:p-8 shadow-2xl">
        <!-- Switcher Masuk / Daftar -->
        <div class="inline-flex rounded-xl bg-[#09090B] border border-white/[0.07] p-1 mb-6" role="tablist" aria-label="Pilih mode autentikasi">
            <a href="<?= $urlTabMasuk ?>" class="px-4 py-1.5 rounded-lg text-xs font-semibold text-stone-300 hover:text-white transition-colors">
                Masuk Akun
            </a>
            <span class="px-4 py-1.5 rounded-lg bg-[#F59E0B] text-[#09090B] text-xs font-bold">
                Daftar Baru
            </span>
        </div>

        <h1 class="font-display text-2xl sm:text-3xl font-bold text-white tracking-tight">Buat Akun Baru</h1>
        <p class="mt-1.5 text-xs sm:text-sm text-stone-400">
            Daftar gratis untuk memutar soundtrack film &amp; anime berdurasi penuh.
        </p>

        <form id="form-daftar-akun" method="post" action="<?= base_url('daftar') ?>" class="mt-6 space-y-4" autocomplete="off" data-tanpa-pjax="true" novalidate>
            <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

            <div id="notifikasi-error-daftar" role="alert" class="hidden rounded-xl border border-red-500/45 bg-red-500/15 px-3.5 py-2.5 text-xs sm:text-sm text-red-100"></div>

            <div>
                <label for="daftar-username" class="block text-xs font-semibold text-stone-200 mb-1.5">Username</label>
                <input id="daftar-username" type="text" name="username" value="" required minlength="3" maxlength="50" autocomplete="off" readonly data-cegah-autofill="true" placeholder="contoh: pendengar_ost" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
            </div>

            <div>
                <label for="daftar-email" class="block text-xs font-semibold text-stone-200 mb-1.5">Alamat Email</label>
                <input id="daftar-email" type="email" name="email" value="" required autocomplete="off" readonly data-cegah-autofill="true" placeholder="nama@email.com" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
            </div>

            <div>
                <label for="daftar-password" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input id="daftar-password" type="password" name="password" value="" required minlength="8" autocomplete="new-password" readonly data-cegah-autofill="true" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    <button type="button" onclick="toggleSandiDaftar('daftar-password', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24] transition-colors" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                        <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="daftar-password-confirm" class="block text-xs font-semibold text-stone-200 mb-1.5">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <input id="daftar-password-confirm" type="password" name="password_confirm" value="" required minlength="8" autocomplete="new-password" readonly data-cegah-autofill="true" placeholder="Ulangi kata sandi" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    <button type="button" onclick="toggleSandiDaftar('daftar-password-confirm', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24] transition-colors" aria-label="Tampilkan konfirmasi kata sandi" title="Tampilkan kata sandi">
                        <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                    </button>
                </div>
            </div>

            <button id="tombol-submit-daftar" type="submit" class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-bold text-[#09090B] hover:bg-[#FBBF24] transition-colors">
                Daftar Akun
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-white/[0.08] flex items-center justify-between gap-2 text-xs text-stone-400">
            <span>Sudah punya akun? <a href="<?= $urlTabMasuk ?>" class="font-bold text-[#FBBF24] hover:underline">Masuk di sini</a></span>
            <a href="<?= base_url('/') ?>" class="text-stone-400 hover:text-white">&larr; Katalog</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
