<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?= view('admin/_nav', ['judulHalaman' => $judulHalaman, 'tabAktif' => $tabAktif]) ?>

<?php
$stat               = $ringkasan['statistik'] ?? [];
$distribusiKategori = $ringkasan['distribusi_kategori'] ?? [];
$topSoundtrack      = $ringkasan['top_soundtrack'] ?? [];
$aktivitasTerbaru   = $ringkasan['aktivitas_terbaru'] ?? [];

$totalLagu      = (int) ($stat['total_soundtrack'] ?? 0);
$totalYoutube   = (int) ($stat['total_youtube'] ?? 0);
$totalPratinjau = (int) ($stat['total_pratinjau'] ?? 0);
$persenPenuh    = $totalLagu > 0 ? round(($totalYoutube / $totalLagu) * 100, 1) : 0;
?>

<div class="px-4 sm:px-8 py-6 space-y-7">
    <?php if (! empty($kesalahanApi)): ?>
        <div class="rounded-xl border border-[#E05A33]/50 bg-[#E05A33]/15 p-4 text-xs sm:text-sm text-white">
            <?= esc($kesalahanApi) ?>
        </div>
    <?php endif; ?>

    <!-- BAR 4 KPI UTAMA -->
    <dl class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 sm:divide-x divide-white/[0.08] rounded-2xl border border-white/[0.08] bg-[#14141A]">
        <div class="p-4 sm:p-5">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Total Soundtrack</dt>
            <dd class="mt-1.5 text-2xl sm:text-3xl font-bold text-white tabular-nums"><?= number_format($totalLagu, 0, ',', '.') ?></dd>
            <p class="mt-1 text-[11px] text-stone-400 tabular-nums">
                <span class="text-[#2DD4BF]"><?= number_format((int) ($stat['total_anime'] ?? 0), 0, ',', '.') ?> Anime</span>
                &middot;
                <span class="text-[#E05A33]"><?= number_format((int) ($stat['total_film'] ?? 0), 0, ',', '.') ?> Film</span>
            </p>
        </div>

        <div class="p-4 sm:p-5">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Pemutar Penuh (YouTube)</dt>
            <dd class="mt-1.5 text-2xl sm:text-3xl font-bold text-[#2DD4BF] tabular-nums"><?= number_format($totalYoutube, 0, ',', '.') ?></dd>
            <p class="mt-1 text-[11px] text-stone-400 tabular-nums">
                <?= $persenPenuh ?>% katalog &middot; <?= $totalPratinjau ?> pratinjau iTunes
            </p>
        </div>

        <div class="p-4 sm:p-5">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Artis &amp; Karya Mitra</dt>
            <dd class="mt-1.5 text-2xl sm:text-3xl font-bold text-[#FBBF24] tabular-nums"><?= number_format((int) ($stat['total_artis'] ?? 0), 0, ',', '.') ?></dd>
            <p class="mt-1 text-[11px] text-stone-400 tabular-nums">
                <?= (int) ($stat['karya_anime_terhubung'] ?? 0) ?> Anime &middot; <?= (int) ($stat['karya_film_terhubung'] ?? 0) ?> Film
            </p>
        </div>

        <div class="p-4 sm:p-5">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Pengguna &amp; Pemutaran</dt>
            <dd class="mt-1.5 text-2xl sm:text-3xl font-bold text-white tabular-nums"><?= number_format((int) ($stat['total_pemutaran'] ?? 0), 0, ',', '.') ?></dd>
            <p class="mt-1 text-[11px] text-stone-400 tabular-nums">
                <?= (int) ($stat['pengguna_aktif'] ?? 0) ?> aktif dari <?= (int) ($stat['total_pengguna'] ?? 0) ?> akun
            </p>
        </div>
    </dl>

    <!-- GRID ASIMETRIS 7/12 + 5/12 -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- KIRI (7 KOLOM): TOP SOUNDTRACK & DISTRIBUSI KATEGORI -->
        <div class="lg:col-span-7 space-y-6">
            <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5">
                <div class="flex items-baseline justify-between gap-2 mb-4">
                    <div>
                        <h2 class="font-display text-lg font-bold text-white">Soundtrack Paling Sering Diputar</h2>
                        <p class="text-xs text-stone-400">Rekap berdasarkan tabel <code class="text-stone-300">audio_play_logs</code>.</p>
                    </div>
                    <a href="<?= base_url('admin/log-putar') ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline">Lihat semua log &rarr;</a>
                </div>

                <?php if (empty($topSoundtrack)): ?>
                    <p class="text-xs text-stone-400 py-6 text-center">Belum ada riwayat pemutaran audio tercatat di database.</p>
                <?php else: ?>
                    <div class="divide-y divide-white/[0.06]">
                        <?php foreach ($topSoundtrack as $idx => $trek): ?>
                            <?php $sampul = $trek['cover_image_url'] ?: ($trek['poster_url'] ?? ''); ?>
                            <div class="baris-trek py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3" data-track-id="<?= esc((string) $trek['track_id']) ?>">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="text-xs font-bold text-stone-500 tabular-nums w-5"><?= $idx + 1 ?></span>
                                    <button type="button"
                                        class="tombol-putar-soundtrack w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] flex items-center justify-center shrink-0"
                                        data-track-id="<?= esc((string) $trek['track_id']) ?>"
                                        data-track-slug="<?= esc($trek['slug']) ?>"
                                        data-track-title="<?= esc($trek['track_title']) ?>"
                                        data-media-title="<?= esc($trek['media_title']) ?>"
                                        data-cover-url="<?= esc($sampul) ?>"
                                        aria-label="Uji putar <?= esc($trek['track_title']) ?>">
                                        <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                    </button>
                                    <div class="min-w-0">
                                        <a href="<?= base_url('admin/soundtrack/edit/' . (int) $trek['track_id']) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                            <?= esc($trek['track_title']) ?>
                                        </a>
                                        <p class="text-[11px] text-stone-400 truncate">
                                            <?= esc($trek['media_title']) ?> &middot; <?= esc(labelKategoriLagu($trek['usage_type'] ?? '')) ?>
                                        </p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-md bg-white/[0.05] text-xs font-bold text-[#FBBF24] tabular-nums shrink-0">
                                    <?= (int) ($trek['jumlah_putar'] ?? 0) ?> putar
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Distribusi Kategori Lagu -->
            <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5">
                <h2 class="font-display text-lg font-bold text-white mb-4">Distribusi Kategori Soundtrack</h2>
                <div class="space-y-3">
                    <?php foreach ($distribusiKategori as $kat): ?>
                        <?php
                        $jumlahKat = (int) ($kat['total'] ?? 0);
                        $persenKat = $totalLagu > 0 ? round(($jumlahKat / $totalLagu) * 100, 1) : 0;
                        ?>
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1 tabular-nums">
                                <span class="font-medium text-stone-200"><?= esc(labelKategoriLagu($kat['usage_type'] ?? '')) ?></span>
                                <span class="text-stone-400"><?= number_format($jumlahKat, 0, ',', '.') ?> (<?= $persenKat ?>%)</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-white/[0.06] overflow-hidden">
                                <div class="h-full rounded-full bg-[#F59E0B]" style="width: <?= max(2, min(100, $persenKat)) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <!-- KANAN (5 KOLOM): AKTIVITAS TERBARU & KESEHATAN KATALOG -->
        <aside class="lg:col-span-5 space-y-6">
            <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5">
                <h2 class="font-display text-lg font-bold text-white mb-1">Kesehatan Katalog Audio</h2>
                <p class="text-xs text-stone-400 mb-4">Proporsi sumber pemutar di tabel <code class="text-stone-300">soundtracks</code>.</p>

                <dl class="divide-y divide-white/[0.06] text-xs">
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-stone-300">YouTube IFrame (Durasi Penuh)</dt>
                        <dd class="font-bold text-[#2DD4BF] tabular-nums"><?= number_format($totalYoutube, 0, ',', '.') ?> trek</dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-stone-300">Pratinjau Audio iTunes (30 detik)</dt>
                        <dd class="font-bold text-[#FBBF24] tabular-nums"><?= number_format($totalPratinjau, 0, ',', '.') ?> trek</dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-stone-300">Metadata Saja (Tanpa ID/Audio)</dt>
                        <dd class="font-bold text-stone-400 tabular-nums"><?= number_format((int) ($stat['total_metadata_saja'] ?? 0), 0, ',', '.') ?> trek</dd>
                    </div>
                </dl>

                <a href="<?= base_url('admin/soundtrack?playback_provider=NONE') ?>" class="mt-4 block text-center w-full px-4 py-2 rounded-xl border border-white/15 hover:border-[#F59E0B] text-xs font-semibold text-stone-200 hover:text-[#FBBF24] transition-colors">
                    Lengkapi Trek yang Belum Punya Audio &rarr;
                </a>
            </section>

            <section class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-5">
                <h2 class="font-display text-lg font-bold text-white mb-1">Aktivitas Pemutaran Terbaru</h2>
                <p class="text-xs text-stone-400 mb-4">10 kejadian pemutaran terakhir lintas akun.</p>

                <?php if (empty($aktivitasTerbaru)): ?>
                    <p class="text-xs text-stone-400 py-4 text-center">Belum ada aktivitas pemutaran.</p>
                <?php else: ?>
                    <ol class="divide-y divide-white/[0.06] text-xs">
                        <?php foreach ($aktivitasTerbaru as $log): ?>
                            <li class="py-2.5 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-semibold text-white truncate"><?= esc($log['track_title'] ?? ('Track #' . $log['track_id'])) ?></p>
                                    <p class="text-[11px] text-stone-400 truncate">
                                        oleh <span class="text-[#FBBF24] font-semibold">@<?= esc($log['username'] ?? '-') ?></span>
                                        &middot; <?= esc($log['media_title'] ?? '-') ?>
                                    </p>
                                </div>
                                <span class="text-[11px] text-stone-500 tabular-nums shrink-0">
                                    <?= esc(substr((string) ($log['played_at'] ?? ''), 11, 5)) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </section>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>
