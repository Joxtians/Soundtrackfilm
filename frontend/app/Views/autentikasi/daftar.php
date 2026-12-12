<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<div class="max-w-md mx-auto px-4 py-10 sm:py-14">
    <div class="rounded-2xl border border-white/10 bg-[#181818] p-6 sm:p-8 shadow-2xl">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-10 h-10 rounded-full bg-[#1DB954] text-black flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.2"/><path d="M12 3v3"/></svg>
            </span>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#1DB954]">Buat Akun Gratis</p>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">Daftar Akun</h1>
            </div>
        </div>

        <p class="text-xs sm:text-sm text-[#B3B3B3]">
            Daftar untuk langsung membuka akses pemutar audio soundtrack film &amp; anime.
        </p>

        <form method="post" action="<?= base_url('daftar') ?>" class="mt-6 space-y-4">
            <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

            <div>
                <label for="daftar-username" class="block text-xs font-bold text-white mb-1.5">Username</label>
                <input id="daftar-username" type="text" name="username" value="<?= esc(old('username') ?? '') ?>" required minlength="3" maxlength="50" autocomplete="username" placeholder="contoh: pendengar_ost" class="w-full rounded-md border border-white/20 bg-[#121212] px-3.5 py-2.5 text-sm text-white placeholder:text-[#78716C] focus:outline-none focus:border-white">
            </div>

            <div>
                <label for="daftar-fullname" class="block text-xs font-bold text-white mb-1.5">Nama Lengkap</label>
                <input id="daftar-fullname" type="text" name="full_name" value="<?= esc(old('full_name') ?? '') ?>" maxlength="120" autocomplete="name" placeholder="Nama tampilan Anda" class="w-full rounded-md border border-white/20 bg-[#121212] px-3.5 py-2.5 text-sm text-white placeholder:text-[#78716C] focus:outline-none focus:border-white">
            </div>

            <div>
                <label for="daftar-email" class="block text-xs font-bold text-white mb-1.5">Alamat Email</label>
                <input id="daftar-email" type="email" name="email" value="<?= esc(old('email') ?? '') ?>" required autocomplete="email" placeholder="nama@email.com" class="w-full rounded-md border border-white/20 bg-[#121212] px-3.5 py-2.5 text-sm text-white placeholder:text-[#78716C] focus:outline-none focus:border-white">
            </div>

            <div>
                <label for="daftar-password" class="block text-xs font-bold text-white mb-1.5">Kata Sandi (minimal 8 karakter)</label>
                <input id="daftar-password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-md border border-white/20 bg-[#121212] px-3.5 py-2.5 text-sm text-white placeholder:text-[#78716C] focus:outline-none focus:border-white">
            </div>

            <button type="submit" class="w-full rounded-full bg-[#1DB954] px-5 py-3 text-sm font-bold text-black hover:bg-[#1ED760] hover:scale-[1.01] transition-all">
                Buat Akun &amp; Masuk
            </button>
        </form>

        <p class="mt-6 pt-5 border-t border-white/10 text-xs text-[#B3B3B3] text-center">
            Sudah punya akun?
            <a href="<?= base_url('masuk' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : '')) ?>" class="font-bold text-white hover:text-[#1DB954] hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
