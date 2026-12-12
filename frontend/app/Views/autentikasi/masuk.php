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
                <h1 class="font-display text-2xl font-bold text-white tracking-tight">Masuk ke Akun</h1>
            </div>
        </div>

        <p class="text-xs sm:text-sm text-stone-400">
            Masuk dengan email atau username untuk membuka pemutar audio soundtrack dan menyimpan riwayat putar Anda.
        </p>

        <form method="post" action="<?= base_url('masuk') ?>" class="mt-6 space-y-4">
            <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

            <div>
                <label for="input-identifier" class="block text-xs font-semibold text-stone-200 mb-1.5">Email atau Username</label>
                <input id="input-identifier" type="text" name="identifier" value="<?= esc(old('identifier') ?? '') ?>" required autocomplete="username" placeholder="nama@email.com atau username" class="w-full rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
            </div>

            <div>
                <label for="input-password" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input id="input-password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2.5 pr-16 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                    <button type="button" onclick="toggleSandi('input-password', this)" class="absolute inset-y-0 right-3 text-xs font-semibold text-stone-400 hover:text-white">Lihat</button>
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#F59E0B] px-5 py-3 text-sm font-bold text-[#0B0B0D] hover:bg-[#FBBF24] transition-colors">
                Masuk Sekarang
            </button>
        </form>

        <p class="mt-6 pt-5 border-t border-white/10 text-xs text-stone-400 text-center">
            Belum memiliki akun?
            <a href="<?= base_url('daftar' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : '')) ?>" class="font-bold text-[#FBBF24] hover:underline">Daftar gratis di sini</a>
        </p>
    </div>
</div>

<script>
    function toggleSandi(idInput, tombol) {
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
