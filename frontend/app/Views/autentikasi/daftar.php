<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<div class="max-w-md mx-auto px-4 py-12">
    <div class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#C2410C]">Buat Akun Baru</p>
        <h1 class="mt-2 font-display text-2xl sm:text-3xl font-semibold text-stone-900">Daftar Akun</h1>
        <p class="mt-2 text-sm text-stone-600">
            Daftar gratis untuk memutar audio pratinjau soundtrack film dan anime.
        </p>

        <form method="post" action="<?= base_url('daftar') ?>" class="mt-6 space-y-4">
            <input type="hidden" name="kembali" value="<?= esc($tujuanKembali ?? '') ?>">

            <div>
                <label for="daftar-username" class="block text-xs font-semibold text-stone-700 mb-1">Username</label>
                <input id="daftar-username" type="text" name="username" value="<?= esc(old('username') ?? '') ?>" required minlength="3" maxlength="50" autocomplete="username" placeholder="contoh: pendengar_ost" class="w-full rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2.5 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <div>
                <label for="daftar-fullname" class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap</label>
                <input id="daftar-fullname" type="text" name="full_name" value="<?= esc(old('full_name') ?? '') ?>" maxlength="120" autocomplete="name" placeholder="Nama tampilan Anda" class="w-full rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2.5 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <div>
                <label for="daftar-email" class="block text-xs font-semibold text-stone-700 mb-1">Alamat Email</label>
                <input id="daftar-email" type="email" name="email" value="<?= esc(old('email') ?? '') ?>" required autocomplete="email" placeholder="nama@email.com" class="w-full rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2.5 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <div>
                <label for="daftar-password" class="block text-xs font-semibold text-stone-700 mb-1">Kata Sandi (minimal 8 karakter)</label>
                <input id="daftar-password" type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-stone-300 bg-[#FAF8F5] px-3.5 py-2.5 text-sm text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#1B4332]">
            </div>

            <button type="submit" class="w-full rounded-lg bg-[#1B4332] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#122D21] transition-colors">
                Buat Akun &amp; Masuk
            </button>
        </form>

        <p class="mt-6 pt-5 border-t border-stone-200 text-xs text-stone-600 text-center">
            Sudah punya akun?
            <a href="<?= base_url('masuk' . (! empty($tujuanKembali) ? '?kembali=' . urlencode($tujuanKembali) : '')) ?>" class="font-semibold text-[#1B4332] hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
