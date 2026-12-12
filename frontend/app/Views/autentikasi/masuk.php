<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<div class="max-w-md mx-auto px-4 py-12">
    <div class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#C2410C]">Akses Pemutar Audio</p>
        <h1 class="mt-2 font-display text-2xl sm:text-3xl font-semibold text-stone-900">Masuk ke Akun</h1>
        <p class="mt-2 text-sm text-stone-600">
            Masuk menggunakan email atau username untuk membuka pemutar audio soundtrack dan menyimpan riwayat putar.
        </p>

        <form method="post" action="<?= base_url('masuk') ?>" class="mt-6 space-y-4">
            <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

            <div>
                <label for="input-identifier" class="block text-xs font-semibold text-stone-700 mb-1">Email atau Username</label>
                <input id="input-identifier" type="text" name="identifier" value="<?= esc(old('identifier') ?? '') ?>" required autocomplete="username" class="w-full rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2.5 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <div>
                <label for="input-password" class="block text-xs font-semibold text-stone-700 mb-1">Kata Sandi</label>
                <input id="input-password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2.5 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <button type="submit" class="w-full rounded-lg bg-[#1B4332] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#122D21] transition-colors">
                Masuk Sekarang
            </button>
        </form>

        <p class="mt-6 pt-5 border-t border-stone-200 text-xs text-stone-600 text-center">
            Belum memiliki akun?
            <a href="<?= base_url('daftar' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : '')) ?>" class="font-semibold text-[#1B4332] hover:underline">Daftar akun baru</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
