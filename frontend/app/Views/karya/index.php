<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$halamanAktif = max(1, (int) ($filterAktif['page'] ?? 1));
$tipeMedia    = strtoupper((string) ($filterAktif['media_type'] ?? ''));
$kataKunci    = (string) ($filterAktif['q'] ?? '');
$tahunRilis   = (string) ($filterAktif['release_year'] ?? '');

$queryDasar = array_filter([
    'q'            => $kataKunci,
    'media_type'   => $tipeMedia,
    'release_year' => $tahunRilis,
], static fn ($v) => $v !== '');
?>

<div class="px-4 sm:px-6 lg:px-8 pt-6 space-y-8">
    <!-- Header & Pencarian Gabungan API Mitra -->
    <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-6 sm:p-8 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#FBBF24]">Data Live API Mitra</p>
                <h1 class="mt-2 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">Anime &amp; Film Bioskop</h1>
                <p class="mt-2 text-xs sm:text-sm text-stone-400 max-w-2xl">
                    Diambil langsung secara waktu nyata dari API <span class="text-[#2DD4BF] font-semibold">AniCine</span> (Anime) &amp; <span class="text-[#E05A33] font-semibold">NontonYuk</span> (Film Bioskop).
                </p>
            </div>

            <form method="get" action="<?= base_url('karya') ?>" class="grid grid-cols-1 sm:grid-cols-5 gap-2.5 w-full lg:w-auto">
                <input type="text" name="q" value="<?= esc($kataKunci) ?>" placeholder="Cari judul anime atau film..." class="sm:col-span-2 rounded-xl border border-white/15 bg-[#131317] px-3.5 py-2 text-xs text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B]">
                <select name="media_type" class="rounded-xl border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                    <option value="">Anime &amp; Film</option>
                    <option value="ANIME" <?= $tipeMedia === 'ANIME' ? 'selected' : '' ?>>Anime (AniCine)</option>
                    <option value="FILM" <?= $tipeMedia === 'FILM' ? 'selected' : '' ?>>Film (NontonYuk)</option>
                </select>
                <input type="number" name="release_year" value="<?= esc($tahunRilis) ?>" placeholder="Tahun (2026)" min="1950" max="2035" class="rounded-xl border border-white/15 bg-[#131317] px-3 py-2 text-xs text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] tabular-nums">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">Cari</button>
            </form>
        </div>

        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <a href="<?= base_url('karya' . ($kataKunci !== '' ? '?q=' . urlencode($kataKunci) : '')) ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= $tipeMedia === '' ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">Semua (Anime + Film)</a>
                <a href="<?= base_url('karya?' . http_build_query(array_filter(['q' => $kataKunci, 'media_type' => 'ANIME', 'release_year' => $tahunRilis]))) ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= $tipeMedia === 'ANIME' ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">Anime (AniCine)</a>
                <a href="<?= base_url('karya?' . http_build_query(array_filter(['q' => $kataKunci, 'media_type' => 'FILM', 'release_year' => $tahunRilis]))) ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold <?= $tipeMedia === 'FILM' ? 'bg-[#F59E0B] text-[#0B0B0D]' : 'bg-[#24242C] text-stone-300 hover:text-white' ?>">Film (NontonYuk)</a>
            </div>

            <?php if ($kataKunci !== '' || $tipeMedia !== '' || $tahunRilis !== ''): ?>
                <a href="<?= base_url('karya') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline">Reset filter</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- WADAH KATALOG LIVE (AniCine + NontonYuk paralel dengan loading & retry) -->
    <section
        id="katalog-mitra-live"
        data-pencarian-mitra="true"
        data-url-proxy-cari="<?= base_url('api-proxy/cari-mitra') ?>"
        data-kata-kunci="<?= esc($kataKunci) ?>"
        data-tipe-media="<?= esc($tipeMedia) ?>"
        data-tahun-rilis="<?= esc($tahunRilis) ?>"
        data-halaman="<?= $halamanAktif ?>"
        data-batas="12"
        class="space-y-4"
    >
        <div class="flex items-baseline justify-between gap-2">
            <h2 class="font-display text-xl font-bold text-white">
                <?= $kataKunci !== '' ? 'Hasil Pencarian: ' . esc($kataKunci) : 'Daftar Anime & Film Terbaru' ?>
            </h2>
            <span data-hitung-mitra class="text-xs font-semibold text-[#FBBF24] tabular-nums">Memuat...</span>
        </div>

        <div data-area-status-mitra class="space-y-2"></div>
        <div data-area-grid-mitra class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4"></div>

        <div data-area-kosong-mitra class="hidden rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-10 text-center">
            <p class="font-display text-lg font-bold text-white">Tidak ada anime atau film yang cocok</p>
            <p class="mt-1 text-xs text-stone-400">Coba kata kunci lain atau hapus filter aktif.</p>
            <a href="<?= base_url('karya') ?>" class="mt-4 inline-block px-5 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold">Reset Pencarian</a>
        </div>

        <nav data-area-pager-mitra class="hidden flex items-center justify-between border-t border-white/[0.08] pt-5" aria-label="Navigasi halaman karya">
            <span class="text-xs text-stone-400 tabular-nums">Halaman <?= $halamanAktif ?></span>
            <div class="flex items-center gap-2">
                <?php if ($halamanAktif > 1): ?>
                    <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-semibold text-white hover:border-white/40">Sebelumnya</a>
                <?php endif; ?>
                <a href="<?= base_url('karya?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#0B0B0D] text-xs font-bold hover:bg-[#FBBF24]">Berikutnya</a>
            </div>
        </nav>
    </section>

    <!-- SEKSI TAMBAHAN NONTONYUK: REKOMENDASI FILM & STUDIO BIOSKOP -->
    <div data-panel-bioskop-tambahan="true" class="space-y-8 pt-4 border-t border-white/[0.08]">
        <section class="space-y-4">
            <div>
                <h2 class="font-display text-xl font-bold text-white">Rekomendasi Film Bioskop</h2>
                <p class="text-xs text-stone-400">Pilihan acak langsung dari <code class="text-stone-300">GET /movies/recommendations</code> NontonYuk.</p>
            </div>
            <div data-area-rekomendasi-bioskop></div>
        </section>

        <section class="space-y-4">
            <div>
                <h2 class="font-display text-xl font-bold text-white">Jaringan Bioskop &amp; Studio Mitra</h2>
                <p class="text-xs text-stone-400">Informasi studio dari <code class="text-stone-300">GET /studios</code> NontonYuk.</p>
            </div>
            <div data-area-studio-bioskop></div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
