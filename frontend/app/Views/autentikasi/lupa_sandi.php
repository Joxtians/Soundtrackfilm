<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<div class="min-h-[calc(100vh-10rem)] px-4 py-8 sm:py-12 flex items-center justify-center">
    <div class="w-full max-w-md rounded-2xl border border-white/[0.08] bg-[#14141A] p-6 sm:p-8 shadow-2xl">
        <p class="text-[11px] font-bold uppercase tracking-widest text-[#FBBF24]">Pemulihan Akun</p>
        <h1 class="mt-1 font-display text-2xl sm:text-3xl font-bold text-white tracking-tight">Lupa Kata Sandi</h1>
        <p class="mt-1.5 text-xs sm:text-sm text-stone-400">
            Verifikasi kecocokan username dan alamat email terdaftar Anda untuk menetapkan kata sandi baru.
        </p>

        <form method="post" action="<?= base_url('lupa-sandi') ?>" class="mt-6 space-y-4" autocomplete="off">
            <div>
                <label for="lupa-username" class="block text-xs font-semibold text-stone-200 mb-1.5">Username Terdaftar</label>
                <input id="lupa-username" type="text" name="username" value="<?= esc(old('username') ?? '') ?>" required autocomplete="off" readonly data-cegah-autofill="true" placeholder="Masukkan username akun Anda" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
            </div>

            <div>
                <label for="lupa-email" class="block text-xs font-semibold text-stone-200 mb-1.5">Alamat Email Terdaftar</label>
                <input id="lupa-email" type="email" name="email" value="<?= esc(old('email') ?? '') ?>" required autocomplete="off" readonly data-cegah-autofill="true" placeholder="nama@email.com" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
            </div>

            <div>
                <label for="lupa-pass-baru" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi Baru</label>
                <div class="relative">
                    <input id="lupa-pass-baru" type="password" name="new_password" required minlength="8" autocomplete="new-password" readonly data-cegah-autofill="true" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    <button type="button" onclick="toggleSandi('lupa-pass-baru', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24] transition-colors" aria-label="Tampilkan kata sandi baru" title="Tampilkan kata sandi">
                        <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="lupa-pass-konfirm" class="block text-xs font-semibold text-stone-200 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <div class="relative">
                    <input id="lupa-pass-konfirm" type="password" name="new_password_confirm" required minlength="8" autocomplete="new-password" readonly data-cegah-autofill="true" placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] transition-colors">
                    <button type="button" onclick="toggleSandi('lupa-pass-konfirm', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24] transition-colors" aria-label="Tampilkan konfirmasi kata sandi" title="Tampilkan kata sandi">
                        <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-bold text-[#09090B] hover:bg-[#FBBF24] transition-colors">
                Atur Ulang Kata Sandi
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-white/[0.08] flex items-center justify-between gap-2 text-xs text-stone-400">
            <a href="<?= base_url('masuk') ?>" class="font-bold text-[#FBBF24] hover:underline">&larr; Kembali ke Masuk</a>
            <a href="<?= base_url('daftar') ?>" class="text-stone-400 hover:text-white">Daftar Akun</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
