<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?= view('admin/_nav', ['judulHalaman' => $judulHalaman, 'tabAktif' => $tabAktif]) ?>

<div class="px-4 sm:px-8 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start max-w-6xl">
    <!-- KARTU IDENTITAS ADMIN TUNGGAL & EDIT NAMA PROFIL -->
    <section class="lg:col-span-5 rounded-2xl border border-white/[0.08] bg-[#14141A] p-5 sm:p-6 space-y-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#E05A33] text-white font-display font-bold text-xl flex items-center justify-center shrink-0">
                <?= esc(ambilInisialNama($pengguna['full_name'] ?? $pengguna['username'] ?? 'A')) ?>
            </div>
            <div class="min-w-0">
                <span class="px-2 py-0.5 rounded bg-[#E05A33]/20 text-[#FDBA74] text-[10px] font-bold uppercase tracking-wider">ADMIN TUNGGAL</span>
                <h2 class="mt-1 font-display text-lg font-bold text-white truncate"><?= esc($pengguna['full_name'] ?? 'Administrator') ?></h2>
                <p class="text-xs text-stone-400 truncate">@<?= esc($pengguna['username'] ?? 'admin') ?> &middot; <?= esc($pengguna['email'] ?? '-') ?></p>
            </div>
        </div>

        <dl class="divide-y divide-white/[0.06] border-t border-white/[0.08] text-xs">
            <div class="py-2.5 flex justify-between">
                <dt class="text-stone-400">Sesi Login Aktif</dt>
                <dd class="font-bold text-[#2DD4BF] tabular-nums"><?= (int) ($sesiAktif ?? 1) ?></dd>
            </div>
            <div class="py-2.5 flex justify-between">
                <dt class="text-stone-400">Riwayat Uji Putar</dt>
                <dd class="font-bold text-[#FBBF24] tabular-nums"><?= number_format((int) ($totalDiputar ?? 0), 0, ',', '.') ?>x</dd>
            </div>
        </dl>

        <form method="post" action="<?= base_url('admin/akun/profil') ?>" class="pt-3 border-t border-white/[0.08] space-y-3" data-tanpa-pjax="true">
            <div>
                <label for="adm-fullname" class="block text-xs font-semibold text-stone-300 mb-1">Ubah Nama Tampilan Admin</label>
                <input id="adm-fullname" type="text" name="full_name" value="<?= esc($pengguna['full_name'] ?? '') ?>" required minlength="2" maxlength="120" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
            </div>
            <button type="submit" class="w-full rounded-xl border border-white/20 hover:border-[#F59E0B] hover:text-[#FBBF24] bg-white/[0.04] px-4 py-2 text-xs font-bold text-white transition-colors">
                Simpan Nama Admin
            </button>
        </form>
    </section>

    <!-- FORM GANTI KATA SANDI ADMINISTRATOR -->
    <section class="lg:col-span-7 rounded-2xl border border-white/[0.08] bg-[#14141A] p-5 sm:p-6">
        <h2 class="font-display text-lg font-bold text-white">Ganti Kata Sandi Administrator</h2>
        <p class="mt-1 text-xs text-stone-400">
            Karena hanya ada satu akun administrator pada sistem, disarankan langsung mengganti kata sandi bawaan dan menjaga kerahasiaannya. Sesi perangkat lain otomatis dicabut saat sandi diperbarui.
        </p>

        <form method="post" action="<?= base_url('admin/akun/sandi') ?>" class="mt-5 space-y-4" data-tanpa-pjax="true">
            <div>
                <label for="adm-pass-lama" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi Saat Ini</label>
                <div class="relative">
                    <input id="adm-pass-lama" type="password" name="current_password" required autocomplete="current-password" placeholder="Masukkan kata sandi saat ini" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                    <button type="button" onclick="toggleSandi('adm-pass-lama', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24]" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                        <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="adm-pass-baru" class="block text-xs font-semibold text-stone-200 mb-1.5">Kata Sandi Baru (min. 8 karakter)</label>
                    <div class="relative">
                        <input id="adm-pass-baru" type="password" name="new_password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                        <button type="button" onclick="toggleSandi('adm-pass-baru', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24]" aria-label="Tampilkan kata sandi baru" title="Tampilkan kata sandi">
                            <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="adm-pass-konfirm" class="block text-xs font-semibold text-stone-200 mb-1.5">Konfirmasi Sandi Baru</label>
                    <div class="relative">
                        <input id="adm-pass-konfirm" type="password" name="new_password_confirm" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2.5 text-sm text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                        <button type="button" onclick="toggleSandi('adm-pass-konfirm', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24]" aria-label="Tampilkan konfirmasi kata sandi" title="Tampilkan kata sandi">
                            <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] px-6 py-2.5 text-xs sm:text-sm font-bold text-[#09090B] transition-colors">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </section>
</div>
<?= $this->endSection() ?>
