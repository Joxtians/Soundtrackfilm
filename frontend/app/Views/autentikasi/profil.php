<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$peranAkun    = strtoupper((string) ($pengguna['role'] ?? 'USER'));
$adalahAdmin  = $peranAkun === 'ADMIN';
$jumlahAnime  = (int) ($statistikMedia['anime'] ?? 0);
$jumlahFilm   = (int) ($statistikMedia['film'] ?? 0);
$totalMedia   = max(1, $jumlahAnime + $jumlahFilm);
$persenAnime  = (int) round(($jumlahAnime / $totalMedia) * 100);
$persenFilm   = ($jumlahAnime + $jumlahFilm) > 0 ? (100 - $persenAnime) : 0;
$loginTerakhir = ! empty($pengguna['last_login_at']) ? substr((string) $pengguna['last_login_at'], 0, 16) : '-';
?>

<!-- HEADER EDITORIAL PENGGUNA -->
<section class="bg-gradient-to-b from-[#231B12] via-[#141419] to-[#09090B] px-4 sm:px-8 pt-7 pb-6 border-b border-white/[0.08]">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-center gap-4 sm:gap-5 min-w-0">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl <?= $adalahAdmin ? 'bg-[#E05A33] text-white' : 'bg-[#F59E0B] text-[#09090B]' ?> font-display font-bold text-2xl sm:text-3xl flex items-center justify-center shadow-xl shrink-0">
                <?= esc(ambilInisialNama($pengguna['full_name'] ?? $pengguna['username'] ?? 'U')) ?>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider <?= $adalahAdmin ? 'bg-[#E05A33]/20 text-[#FDBA74] border border-[#E05A33]/35' : 'bg-[#2DD4BF]/15 text-[#2DD4BF] border border-[#2DD4BF]/30' ?>">
                        <?= esc($peranAkun) ?>
                    </span>
                    <span class="text-xs text-stone-400">Ruang Dengar BelakangLayar</span>
                </div>
                <h1 class="mt-1.5 font-display text-2xl sm:text-3xl font-bold text-white tracking-tight truncate">
                    <?= esc($pengguna['full_name'] ?? $pengguna['username'] ?? '-') ?>
                </h1>
                <p class="mt-0.5 text-xs sm:text-sm text-stone-300 truncate">
                    @<?= esc($pengguna['username'] ?? '-') ?> &middot; <?= esc($pengguna['email'] ?? '-') ?>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <?php if ($adalahAdmin): ?>
                <a href="<?= base_url('admin') ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] text-xs font-bold transition-colors">
                    Buka Panel Admin &rarr;
                </a>
            <?php else: ?>
                <a href="<?= base_url('/?has_audio=true') ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] text-xs font-bold transition-colors">
                    Putar Katalog Penuh
                </a>
            <?php endif; ?>
            <a href="<?= base_url('karya') ?>" class="px-4 py-2 rounded-xl border border-white/15 hover:border-white/35 text-xs font-semibold text-stone-200 hover:text-white transition-colors">
                Jelajahi Film &amp; Anime
            </a>
        </div>
    </div>

    <!-- BAR 4 METRIK HORIZONTAL -->
    <dl class="mt-6 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 sm:divide-x divide-white/[0.08] rounded-2xl border border-white/[0.08] bg-white/[0.02]">
        <div class="p-4">
            <dt class="text-[11px] uppercase tracking-wider text-stone-400 font-semibold">Total Pemutaran</dt>
            <dd class="mt-1 text-2xl font-bold text-[#FBBF24] tabular-nums"><?= number_format((int) ($totalDiputar ?? 0), 0, ',', '.') ?></dd>
        </div>
        <div class="p-4">
            <dt class="text-[11px] uppercase tracking-wider text-stone-400 font-semibold">Lagu Unik Didengar</dt>
            <dd class="mt-1 text-2xl font-bold text-white tabular-nums"><?= number_format((int) ($totalLaguUnik ?? 0), 0, ',', '.') ?></dd>
        </div>
        <div class="p-4">
            <dt class="text-[11px] uppercase tracking-wider text-stone-400 font-semibold">Sesi Login Aktif</dt>
            <dd class="mt-1 text-2xl font-bold text-[#2DD4BF] tabular-nums"><?= number_format((int) ($sesiAktif ?? 1), 0, ',', '.') ?></dd>
        </div>
        <div class="p-4">
            <dt class="text-[11px] uppercase tracking-wider text-stone-400 font-semibold">Login Terakhir</dt>
            <dd class="mt-1.5 text-xs sm:text-sm font-semibold text-stone-200 tabular-nums truncate"><?= esc($loginTerakhir) ?></dd>
        </div>
    </dl>
</section>

<!-- KONTEN ASIMETRIS 8/12 + 4/12 -->
<div class="px-4 sm:px-8 py-7 grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
    <!-- KOLOM KIRI (8 KOLOM): PUTAR CEPAT & RIWAYAT PUTAR -->
    <div class="lg:col-span-8 space-y-7">
        <?php if (! empty($putarCepat)): ?>
            <section aria-labelledby="judul-putar-cepat">
                <div class="flex items-baseline justify-between gap-3 mb-3">
                    <div>
                        <h2 id="judul-putar-cepat" class="font-display text-lg font-bold text-white">Putar Cepat Lagi</h2>
                        <p class="text-xs text-stone-400">Trek terbaru yang terakhir Anda dengarkan.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?php foreach ($putarCepat as $cepat): ?>
                        <?php $sampulCepat = $cepat['cover_image_url'] ?: ($cepat['poster_url'] ?? ''); ?>
                        <div class="flex items-center gap-3 rounded-xl border border-white/[0.08] bg-[#14141A] hover:bg-[#1B1B22] p-2.5 transition-colors">
                            <div class="w-12 h-12 rounded-lg bg-[#09090B] overflow-hidden shrink-0">
                                <?php if ($sampulCepat !== ''): ?>
                                    <img src="<?= esc($sampulCepat) ?>" alt="<?= esc($cepat['track_title'] ?? '') ?>" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="<?= base_url('soundtrack/' . esc($cepat['slug'] ?? $cepat['track_id'])) ?>" class="text-xs font-semibold text-white hover:text-[#FBBF24] block truncate">
                                    <?= esc($cepat['track_title'] ?? ('Track #' . $cepat['track_id'])) ?>
                                </a>
                                <p class="text-[11px] text-stone-400 truncate mt-0.5 tabular-nums">
                                    <?= esc($cepat['media_title'] ?? '-') ?> &middot; <?= esc(formatDurasiMs($cepat['duration_ms'] ?? null)) ?>
                                </p>
                            </div>
                            <button type="button"
                                class="tombol-putar-soundtrack w-9 h-9 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] flex items-center justify-center shrink-0 transition-colors"
                                data-track-id="<?= esc((string) $cepat['track_id']) ?>"
                                data-track-slug="<?= esc($cepat['slug'] ?? $cepat['track_id']) ?>"
                                data-track-title="<?= esc($cepat['track_title'] ?? '') ?>"
                                data-media-title="<?= esc($cepat['media_title'] ?? '') ?>"
                                data-cover-url="<?= esc($sampulCepat) ?>"
                                aria-label="Putar <?= esc($cepat['track_title'] ?? '') ?>">
                                <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- RIWAYAT PEMUTARAN -->
        <section aria-labelledby="judul-riwayat-putar">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                <div>
                    <h2 id="judul-riwayat-putar" class="font-display text-lg font-bold text-white">Riwayat Pemutaran Terbaru</h2>
                    <p class="text-xs text-stone-400">Maksimal 25 catatan pemutaran terakhir pada akun Anda.</p>
                </div>

                <?php if (! empty($riwayatPutar)): ?>
                    <div class="inline-flex rounded-lg border border-white/10 bg-[#14141A] p-0.5 text-[11px] font-semibold" role="group" aria-label="Filter riwayat media">
                        <button type="button" data-filter-media="SEMUA" class="tombol-filter-riwayat px-2.5 py-1 rounded-md bg-[#F59E0B] text-[#09090B]">Semua</button>
                        <button type="button" data-filter-media="ANIME" class="tombol-filter-riwayat px-2.5 py-1 rounded-md text-stone-300 hover:text-white">Anime</button>
                        <button type="button" data-filter-media="FILM" class="tombol-filter-riwayat px-2.5 py-1 rounded-md text-stone-300 hover:text-white">Film</button>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (empty($riwayatPutar)): ?>
                <div class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-8 text-center">
                    <p class="text-sm font-semibold text-white">Anda belum memutar audio soundtrack apa pun</p>
                    <p class="mt-1 text-xs text-stone-400">Putar salah satu lagu berlabel Audio Penuh dari katalog untuk mulai mencatat riwayat dengar Anda.</p>
                    <a href="<?= base_url('/?has_audio=true') ?>" class="mt-4 inline-block px-5 py-2.5 rounded-xl bg-[#F59E0B] text-[#09090B] text-xs font-bold hover:bg-[#FBBF24]">
                        Jelajahi Trek Siap Putar
                    </a>
                </div>
            <?php else: ?>
                <div class="rounded-2xl border border-white/[0.08] bg-[#14141A] divide-y divide-white/[0.06] overflow-hidden">
                    <?php foreach ($riwayatPutar as $indeks => $item): ?>
                        <?php
                        $gambarItem = $item['cover_image_url'] ?: ($item['poster_url'] ?? '');
                        $tipeItem   = strtoupper((string) ($item['media_type'] ?? 'ANIME'));
                        ?>
                        <div class="baris-trek baris-riwayat-media grid grid-cols-12 gap-3 items-center px-4 py-3 hover:bg-white/[0.04] transition-colors" data-track-id="<?= esc((string) $item['track_id']) ?>" data-media-type="<?= esc($tipeItem) ?>">
                            <div class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2">
                                <span class="hidden lg:inline-block teks-nomor-trek text-[11px] text-stone-500 tabular-nums w-4 text-right"><?= $indeks + 1 ?></span>
                                <span class="gelombang-aktif hidden" aria-hidden="true"><span></span><span></span><span></span></span>
                                <button type="button"
                                    class="tombol-putar-soundtrack w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] flex items-center justify-center shrink-0"
                                    data-track-id="<?= esc((string) $item['track_id']) ?>"
                                    data-track-slug="<?= esc($item['slug'] ?? $item['track_id']) ?>"
                                    data-track-title="<?= esc($item['track_title'] ?? ('Track #' . $item['track_id'])) ?>"
                                    data-media-title="<?= esc($item['media_title'] ?? '') ?>"
                                    data-cover-url="<?= esc($gambarItem) ?>"
                                    aria-label="Putar ulang <?= esc($item['track_title'] ?? '') ?>">
                                    <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                </button>
                            </div>

                            <div class="col-span-10 sm:col-span-7 flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-[#09090B] overflow-hidden shrink-0">
                                    <?php if ($gambarItem !== ''): ?>
                                        <img src="<?= esc($gambarItem) ?>" alt="<?= esc($item['track_title'] ?? '') ?>" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <a href="<?= base_url('soundtrack/' . esc($item['slug'] ?? $item['track_id'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                        <?= esc($item['track_title'] ?? ('Track #' . $item['track_id'])) ?>
                                    </a>
                                    <p class="text-xs text-stone-400 truncate">
                                        <span class="<?= $tipeItem === 'FILM' ? 'text-[#E05A33]' : 'text-[#2DD4BF]' ?> font-semibold"><?= esc($tipeItem) ?></span>
                                        &middot; <?= esc(labelKategoriLagu($item['usage_type'] ?? '')) ?>
                                        &middot; <?= esc($item['media_title'] ?? '-') ?>
                                    </p>
                                </div>
                            </div>

                            <div class="hidden sm:block sm:col-span-4 text-right text-xs text-stone-400 tabular-nums">
                                <?= esc(substr((string) ($item['played_at'] ?? ''), 0, 16)) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- KOLOM KANAN (4 KOLOM): SELERA DENGAR, REKOMENDASI, PROFIL & GANTI SANDI -->
    <aside class="lg:col-span-4 space-y-6">
        <!-- Ringkasan Selera Dengar -->
        <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5 space-y-4">
            <h2 class="font-display text-base font-bold text-white">Selera Dengar Anda</h2>

            <div>
                <div class="flex items-center justify-between text-xs mb-1.5 tabular-nums">
                    <span class="text-[#2DD4BF] font-semibold">Anime (<?= $jumlahAnime ?>)</span>
                    <span class="text-[#E05A33] font-semibold">Film (<?= $jumlahFilm ?>)</span>
                </div>
                <div class="h-2 rounded-full bg-white/[0.06] overflow-hidden flex">
                    <?php if (($jumlahAnime + $jumlahFilm) > 0): ?>
                        <div class="bg-[#2DD4BF] h-full" style="width: <?= $persenAnime ?>%"></div>
                        <div class="bg-[#E05A33] h-full" style="width: <?= $persenFilm ?>%"></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (! empty($kategoriFavorit)): ?>
                <div class="pt-3 border-t border-white/[0.08] space-y-2">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Kategori Paling Sering Diputar</p>
                    <ul class="space-y-1.5 text-xs">
                        <?php foreach ($kategoriFavorit as $kat): ?>
                            <li class="flex items-center justify-between text-stone-200">
                                <span><?= esc(labelKategoriLagu($kat['usage_type'] ?? '')) ?></span>
                                <span class="font-bold text-[#FBBF24] tabular-nums"><?= (int) ($kat['total'] ?? 0) ?>x</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </section>

        <!-- Rekomendasi Siap Putar -->
        <?php if (! empty($rekomendasi)): ?>
            <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5 space-y-3">
                <div class="flex items-baseline justify-between gap-2">
                    <h2 class="font-display text-base font-bold text-white">Coba Putar Trek Ini</h2>
                    <a href="<?= base_url('/?has_audio=true') ?>" class="text-[11px] font-semibold text-[#FBBF24] hover:underline">Lainnya &rarr;</a>
                </div>
                <div class="divide-y divide-white/[0.06]">
                    <?php foreach ($rekomendasi as $rek): ?>
                        <?php $sampulRek = $rek['cover_image_url'] ?: ($rek['poster_url'] ?? ''); ?>
                        <div class="py-2.5 first:pt-0 last:pb-0 flex items-center justify-between gap-2.5">
                            <div class="min-w-0 flex-1">
                                <a href="<?= base_url('soundtrack/' . esc($rek['slug'])) ?>" class="text-xs font-semibold text-white hover:text-[#FBBF24] block truncate">
                                    <?= esc($rek['track_title']) ?>
                                </a>
                                <p class="text-[11px] text-stone-400 truncate tabular-nums">
                                    <?= esc($rek['media_title']) ?> &middot; <?= esc(formatDurasiMs($rek['duration_ms'] ?? null)) ?>
                                </p>
                            </div>
                            <button type="button"
                                class="tombol-putar-soundtrack w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] flex items-center justify-center shrink-0"
                                data-track-id="<?= esc((string) $rek['track_id']) ?>"
                                data-track-slug="<?= esc($rek['slug']) ?>"
                                data-track-title="<?= esc($rek['track_title']) ?>"
                                data-media-title="<?= esc($rek['media_title']) ?>"
                                data-cover-url="<?= esc($sampulRek) ?>"
                                aria-label="Putar <?= esc($rek['track_title']) ?>">
                                <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Pengaturan Nama Profil -->
        <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5">
            <h2 class="font-display text-base font-bold text-white">Pengaturan Profil</h2>
            <p class="mt-0.5 text-xs text-stone-400">Perbarui nama tampilan yang muncul di akun Anda.</p>

            <form method="post" action="<?= base_url('dashboard/profil') ?>" class="mt-4 space-y-3" data-tanpa-pjax="true">
                <div>
                    <label for="user-fullname" class="block text-xs font-semibold text-stone-300 mb-1">Nama Tampilan</label>
                    <input id="user-fullname" type="text" name="full_name" value="<?= esc($pengguna['full_name'] ?? '') ?>" required minlength="2" maxlength="120" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                </div>
                <button type="submit" class="w-full rounded-xl border border-white/20 hover:border-[#F59E0B] hover:text-[#FBBF24] bg-white/[0.04] px-4 py-2 text-xs font-bold text-white transition-colors">
                    Simpan Nama Tampilan
                </button>
            </form>
        </section>

        <!-- Pengaturan Ganti Kata Sandi -->
        <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5">
            <h2 class="font-display text-base font-bold text-white">Keamanan &amp; Ganti Sandi</h2>
            <p class="mt-0.5 text-xs text-stone-400">Mengganti sandi otomatis mengeluarkan sesi login di perangkat lain.</p>

            <form method="post" action="<?= base_url('dashboard/sandi') ?>" class="mt-4 space-y-3" data-tanpa-pjax="true">
                <div>
                    <label for="user-pass-lama" class="block text-xs font-semibold text-stone-300 mb-1">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <input id="user-pass-lama" type="password" name="current_password" required autocomplete="current-password" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                        <button type="button" onclick="toggleSandi('user-pass-lama', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24]" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                            <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label for="user-pass-baru" class="block text-xs font-semibold text-stone-300 mb-1">Kata Sandi Baru (min. 8 karakter)</label>
                    <div class="relative">
                        <input id="user-pass-baru" type="password" name="new_password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                        <button type="button" onclick="toggleSandi('user-pass-baru', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24]" aria-label="Tampilkan kata sandi baru" title="Tampilkan kata sandi">
                            <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label for="user-pass-konfirm" class="block text-xs font-semibold text-stone-300 mb-1">Konfirmasi Sandi Baru</label>
                    <div class="relative">
                        <input id="user-pass-konfirm" type="password" name="new_password_confirm" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 pr-11 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                        <button type="button" onclick="toggleSandi('user-pass-konfirm', this)" class="absolute inset-y-0 right-3 flex items-center text-stone-400 hover:text-[#FBBF24]" aria-label="Tampilkan konfirmasi kata sandi" title="Tampilkan kata sandi">
                            <svg data-ikon-mata="buka" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg data-ikon-mata="tutup" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] px-4 py-2.5 text-xs font-bold text-[#09090B] transition-colors">
                    Perbarui Kata Sandi
                </button>
            </form>
        </section>
    </aside>
</div>

<?= $this->endSection() ?>
