<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<div class="max-w-md mx-auto px-4 py-10 sm:py-14">
    <div class="rounded-2xl border border-white/10 bg-[#1B1B21] p-6 sm:p-8 shadow-2xl">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-10 h-10 rounded-xl bg-[#F59E0B] text-[#0B0B0D] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><rect x="3" y="4" width="18" height="16" rx="2.5"/><path d="M8 15V9"/><path d="M12 17V7"/><path d="M16 14v-4"/></svg>
            </span>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#FBBF24]">BelakangLayar</p>
                <h1 class="font-display text-2xl font-bold text-white tracking-tight">Daftar Akun Baru</h1>
            </div>
        </div>

        <p class="text-xs sm:text-sm text-stone-400">
            Daftar gratis untuk membuka pemutar audio soundtrack film &amp; anime.
        </p>

        <form method="post" action="<?= base_url('daftar') ?>" class="mt-6 space-y-4">
            <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

            <div>
                <label for="daftar-username" class="block text-xs font-semibold text-stone-200 mb-1.5">Username</label>
                <input id="daftar-username" type="text" name="username" value="<?= esc(old('username') ?? '') ?>" required minlength="3" maxlength="50" autocomplete="username" placeholder="contoh: pendengar_ost" class="w-full rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
            </div>

            <div>
                <label for="daftar-fullname" class="block text-xs font-semibold text-stone-200 mb-1.5">Nama Lengkap</label>
                <input id="daftar-fullname" type="text" name="full_name" value="<?= esc(old('full_name') ?? '') ?>" maxlength="120" autocomplete="name" placeholder="Nama tampilan Anda" class="w-full rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
            </div>

            <div>
                <label for="daftar-email" class="block text-xs font-semibold text-stone-200 mb-1.5">Alamat Email</label>
                <input id="daftar-email" type="email" name="email" value="<?= esc(old('email') ?? '') ?>" required autocomplete="email" placeholder="nama@email.com" class="w-full rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
            </div>

            <div>
                <label for="daftar-password" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi (minimal 8 karakter)</label>
                <div class="relative">
                    <input id="daftar-password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2.5 pr-16 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                    <button type="button" onclick="toggleSandiDaftar('daftar-password', this)" class="absolute inset-y-0 right-3 text-xs font-semibold text-stone-400 hover:text-white">Lihat</button>
                </div>
            </div>

            <div>
                <label for="daftar-password-confirm" class="block text-xs font-semibold text-stone-200 mb-1.5">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <input id="daftar-password-confirm" type="password" name="password_confirm" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi" class="w-full rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2.5 pr-16 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                    <button type="button" onclick="toggleSandiDaftar('daftar-password-confirm', this)" class="absolute inset-y-0 right-3 text-xs font-semibold text-stone-400 hover:text-white">Lihat</button>
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-bold text-[#0B0B0D] hover:bg-[#FBBF24] transition-colors">
                Buat Akun &amp; Masuk
            </button>
        </form>

        <p class="mt-6 pt-5 border-t border-white/10 text-xs text-stone-400 text-center">
            Sudah punya akun?
            <a href="<?= base_url('masuk' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : '')) ?>" class="font-bold text-[#FBBF24] hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
    function toggleSandiDaftar(idInput, tombol) {
        const input = document.getElementById(idInput);
        if (!input) {
            return;
        }
        const tersembunyi = input.type === 'password';
        input.type = tersembunyi ? 'text' : 'password';
        tombol.textContent = tersembunyi ? 'Tutup' : 'Lihat';
    }
</script>
<?= $this->endSection() ?>
