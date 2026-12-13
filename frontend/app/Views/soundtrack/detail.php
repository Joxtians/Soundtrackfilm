<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif    = session();
$sudahLogin   = ! empty($sesiAktif->get('access_token'));
$karya        = $lagu['media_work'] ?? [];
$daftarArtis  = $lagu['artists_json'] ?? [];
$daftarAdegan = $lagu['scene_appearances'] ?? [];
$gambarSampul = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
$punyaAudio   = ! empty($lagu['has_full_audio']);
$isFilm       = strtoupper((string) ($lagu['media_type'] ?? '')) === 'FILM';
$gradienHero  = $isFilm
    ? 'from-[#2C1614] via-[#1B1416] to-[#131317]'
    : 'from-[#261E14] via-[#19181A] to-[#131317]';
$artisPertama = $daftarArtis[0] ?? null;
?>

<!-- HERO CINEMA EDITORIAL BELAKANGLAYAR -->
<section class="bg-gradient-to-b <?= $gradienHero ?> px-4 sm:px-8 pt-6 pb-8 border-b border-white/[0.08]">
    <nav class="text-xs text-stone-400 mb-6 flex flex-wrap items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>" class="hover:text-white">Katalog</a>
        <span>/</span>
        <?php if (! empty($lagu['media_title'])): ?>
            <a href="<?= tautanDetailKarya($lagu) ?>" class="hover:text-white"><?= esc($lagu['media_title']) ?></a>
            <span>/</span>
        <?php endif; ?>
        <span class="text-white font-semibold truncate"><?= esc($lagu['track_title']) ?></span>
    </nav>

    <div class="flex flex-col sm:flex-row gap-6 sm:items-end">
        <div class="w-44 h-44 sm:w-52 sm:h-52 rounded-2xl overflow-hidden bg-[#1B1B21] border border-white/10 shadow-2xl shrink-0">
            <?php if ($gambarSampul !== ''): ?>
                <img src="<?= esc($gambarSampul) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-full h-full object-cover">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center font-display text-2xl font-bold text-stone-400">OST</div>
            <?php endif; ?>
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold uppercase tracking-wider">
                <span class="px-2.5 py-0.5 rounded-md bg-white/10 text-stone-200"><?= esc(labelKategoriLagu($lagu['usage_type'] ?? '')) ?></span>
                <span class="px-2.5 py-0.5 rounded-md bg-black/40 <?= $isFilm ? 'text-[#E05A33]' : 'text-[#2DD4BF]' ?>"><?= esc($lagu['media_type']) ?></span>
                <?php if (! empty($lagu['partner_source'])): ?>
                    <span class="px-2.5 py-0.5 rounded-md bg-black/40 border border-white/10 text-[#FBBF24]">
                        <?= esc($lagu['partner_source']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="mt-3 font-display text-3xl sm:text-5xl font-bold tracking-tight leading-[1.1] text-white">
                <?= esc($lagu['track_title']) ?>
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-2.5 text-xs sm:text-sm text-stone-300">
                <?php if ($artisPertama): ?>
                    <a href="<?= base_url('artis/' . (int) $artisPertama['artist_id']) ?>" class="inline-flex items-center gap-2 font-semibold text-white hover:text-[#FBBF24]">
                        <?php if (! empty($artisPertama['photo_url'])): ?>
                            <img src="<?= esc($artisPertama['photo_url']) ?>" alt="<?= esc($artisPertama['name']) ?>" class="w-6 h-6 rounded-lg object-cover">
                        <?php else: ?>
                            <span class="w-6 h-6 rounded-lg bg-[#F59E0B] text-[#0B0B0D] text-[10px] font-bold flex items-center justify-center">
                                <?= esc(ambilInisialNama($artisPertama['name'] ?? '')) ?>
                            </span>
                        <?php endif; ?>
                        <span><?= esc($artisPertama['name']) ?></span>
                    </a>
                    <span class="text-stone-600">&bull;</span>
                <?php endif; ?>

                <a href="<?= tautanDetailKarya($lagu) ?>" class="font-semibold text-white hover:text-[#FBBF24]">
                    <?= esc($lagu['media_title']) ?>
                </a>
                <?php if (! empty($lagu['release_year'])): ?>
                    <span class="text-stone-600">&bull;</span>
                    <span class="tabular-nums text-stone-400"><?= esc((string) $lagu['release_year']) ?></span>
                <?php endif; ?>
                <span class="text-stone-600">&bull;</span>
                <span class="tabular-nums text-stone-400"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
            </div>

            <!-- Bar Aksi -->
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <?php if ($punyaAudio): ?>
                    <button type="button"
                        class="tombol-putar-soundtrack inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] text-xs sm:text-sm font-bold shadow-lg transition-colors"
                        data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                        data-track-slug="<?= esc($lagu['slug']) ?>"
                        data-track-title="<?= esc($lagu['track_title']) ?>"
                        data-media-title="<?= esc($lagu['media_title']) ?>"
                        data-cover-url="<?= esc($gambarSampul) ?>">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        <span><?= $sudahLogin ? 'Putar Soundtrack' : 'Masuk untuk Memutar' ?></span>
                    </button>
                <?php else: ?>
                    <span class="px-3.5 py-2 rounded-xl bg-white/10 text-xs font-semibold text-stone-300">
                        Hanya Metadata (Tanpa Audio)
                    </span>
                <?php endif; ?>

                <button type="button" class="tombol-salin-tautan inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/15 bg-black/30 text-xs font-semibold text-stone-200 hover:border-white/40 transition-colors" data-url="<?= esc(current_url()) ?>">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                    <span>Salin Tautan</span>
                </button>
            </div>
            <?php if ($punyaAudio): ?>
                <p id="status-pemutaran-detail" class="mt-2.5 text-xs <?= $sudahLogin ? 'text-[#2DD4BF]' : 'text-[#FBBF24]' ?>">
                    <?php if ($sudahLogin): ?>
                        <?= ! empty($lagu['is_full_version']) ? 'Audio Durasi Penuh tersedia untuk akun Anda.' : 'Akses audio terbuka untuk akun Anda.' ?>
                    <?php else: ?>
                        <?= ! empty($lagu['is_full_version']) ? 'Audio Durasi Penuh dilindungi akun (401 jika belum login).' : 'Audio dilindungi akun (401 jika belum login).' ?>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- KONTEN 2 KOLOM -->
<div class="px-4 sm:px-8 py-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Kolom Kiri (8 kolom) -->
    <div class="lg:col-span-8 space-y-6">
        <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 sm:p-6 space-y-5">
            <div>
                <h2 class="font-display text-lg font-bold text-white">Deskripsi Lagu</h2>
                <p class="mt-2 text-sm text-stone-300 leading-relaxed">
                    <?= ! empty($lagu['description']) ? esc($lagu['description']) : 'Deskripsi naratif untuk soundtrack ini belum tersedia.' ?>
                </p>
            </div>

            <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-white/[0.08] text-xs">
                <div>
                    <dt class="text-stone-400">Album</dt>
                    <dd class="mt-1 font-semibold text-white truncate"><?= esc($lagu['album_name'] ?: 'Single / Tidak tercantum') ?></dd>
                </div>
                <div>
                    <dt class="text-stone-400">Urutan Trek</dt>
                    <dd class="mt-1 font-semibold text-white tabular-nums"><?= ! empty($lagu['sequence_number']) ? '#' . esc((string) $lagu['sequence_number']) : '-' ?></dd>
                </div>
                <div>
                    <dt class="text-stone-400">Konteks Episode</dt>
                    <dd class="mt-1 font-semibold text-white"><?= esc($lagu['episode_context'] ?: '-') ?></dd>
                </div>
                <div>
                    <dt class="text-stone-400">Penanda Waktu</dt>
                    <dd class="mt-1 font-semibold text-white tabular-nums"><?= esc($lagu['scene_timestamp'] ?: '-') ?></dd>
                </div>
            </dl>

            <?php if (! empty($lagu['scene_context']) || ! empty($lagu['source_name'])): ?>
                <div class="pt-4 border-t border-white/[0.08] grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <p class="text-stone-400">Konteks Adegan</p>
                        <p class="mt-1 font-semibold text-white"><?= esc($lagu['scene_context'] ?: '-') ?></p>
                    </div>
                    <div>
                        <p class="text-stone-400">Sumber Data</p>
                        <p class="mt-1 font-semibold text-white"><?= esc($lagu['source_name'] ?: '-') ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- Linimasa Kemunculan Adegan -->
        <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 sm:p-6" aria-labelledby="judul-adegan">
            <h2 id="judul-adegan" class="font-display text-lg font-bold text-white">Kemunculan di Episode &amp; Adegan</h2>
            <p class="mt-1 text-xs text-stone-400">Catatan penanda waktu dan adegan di mana lagu ini diputar.</p>

            <?php if (empty($daftarAdegan)): ?>
                <p class="mt-4 text-sm text-stone-400">Belum ada catatan kemunculan adegan terperinci untuk lagu ini.</p>
            <?php else: ?>
                <ol class="mt-4 divide-y divide-white/[0.08]">
                    <?php foreach ($daftarAdegan as $adegan): ?>
                        <?php
                        $waktuMulai   = formatDetikAdegan($adegan['timestamp_start_sec'] ?? null);
                        $waktuSelesai = formatDetikAdegan($adegan['timestamp_end_sec'] ?? null);
                        ?>
                        <li class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-baseline gap-1.5 sm:gap-5">
                            <div class="sm:w-44 shrink-0 text-xs font-bold text-[#FBBF24] tabular-nums">
                                <?php if (! empty($adegan['episode_number'])): ?>
                                    Episode <?= esc((string) $adegan['episode_number']) ?>
                                <?php else: ?>
                                    Adegan Film
                                <?php endif; ?>
                                <?php if ($waktuMulai !== ''): ?>
                                    <span class="text-stone-400 font-normal">
                                        &middot; <?= esc($waktuMulai) ?><?= $waktuSelesai !== '' ? ' – ' . esc($waktuSelesai) : '' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-stone-200 leading-relaxed">
                                <?= esc($adegan['scene_description']) ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>

        <!-- Soundtrack Lain dari Karya Ini -->
        <?php if (! empty($laguTerkait)): ?>
            <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 sm:p-6" aria-labelledby="judul-trek-lain">
                <div class="flex items-baseline justify-between gap-2 mb-4">
                    <div>
                        <h2 id="judul-trek-lain" class="font-display text-lg font-bold text-white">Soundtrack Lain dari Karya Ini</h2>
                        <p class="text-xs text-stone-400"><?= count($laguTerkait) ?> trek lain dari <?= esc($lagu['media_title']) ?></p>
                    </div>
                    <a href="<?= tautanDetailKarya($lagu) ?>" class="text-xs font-semibold text-[#FBBF24] hover:underline">Lihat semua &rarr;</a>
                </div>

                <div class="divide-y divide-white/[0.06]">
                    <?php foreach (array_slice($laguTerkait, 0, 8) as $trekLain): ?>
                        <?php
                        $gambarLain = $trekLain['cover_image_url'] ?: ($trekLain['poster_url'] ?? '');
                        $audioLain  = ! empty($trekLain['has_full_audio']);
                        ?>
                        <div class="baris-trek py-2.5 flex items-center justify-between gap-3" data-track-id="<?= esc((string) $trekLain['track_id']) ?>">
                            <div class="flex items-center gap-3 min-w-0">
                                <?php if ($audioLain): ?>
                                    <button type="button"
                                        class="tombol-putar-soundtrack w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] flex items-center justify-center shrink-0"
                                        data-track-id="<?= esc((string) $trekLain['track_id']) ?>"
                                        data-track-slug="<?= esc($trekLain['slug']) ?>"
                                        data-track-title="<?= esc($trekLain['track_title']) ?>"
                                        data-media-title="<?= esc($lagu['media_title']) ?>"
                                        data-cover-url="<?= esc($gambarLain) ?>"
                                        aria-label="Putar <?= esc($trekLain['track_title']) ?>">
                                        <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                    </button>
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <a href="<?= base_url('soundtrack/' . esc($trekLain['slug'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                        <?= esc($trekLain['track_title']) ?>
                                    </a>
                                    <p class="text-xs text-stone-400 truncate">
                                        <?= esc(labelKategoriLagu($trekLain['usage_type'] ?? '')) ?> &middot; <?= esc($trekLain['artists_credits'] ?: '-') ?>
                                    </p>
                                </div>
                            </div>
                            <span class="text-xs text-stone-400 tabular-nums shrink-0"><?= esc(formatDurasiMs($trekLain['duration_ms'] ?? null)) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <!-- Kolom Kanan (4 kolom) -->
    <aside class="lg:col-span-4 space-y-6">
        <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 space-y-4" aria-labelledby="judul-profil-artis">
            <h2 id="judul-profil-artis" class="font-display text-lg font-bold text-white">Tentang Artis &amp; Kredit</h2>

            <?php if (empty($daftarArtis)): ?>
                <p class="text-xs text-stone-400">Belum ada kredit artis yang tercatat untuk lagu ini.</p>
            <?php else: ?>
                <div class="divide-y divide-white/[0.08] space-y-4">
                    <?php foreach ($daftarArtis as $artis): ?>
                        <div class="pt-4 first:pt-0 space-y-3">
                            <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="flex items-center gap-3.5 group">
                                <?php if (! empty($artis['photo_url'])): ?>
                                    <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" class="w-16 h-16 rounded-xl object-cover bg-[#131317] shrink-0">
                                <?php else: ?>
                                    <div class="w-16 h-16 rounded-xl bg-[#F59E0B]/15 text-[#FBBF24] font-display font-bold text-lg flex items-center justify-center shrink-0">
                                        <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-white group-hover:text-[#FBBF24] truncate"><?= esc($artis['name']) ?></p>
                                    <span class="mt-1 inline-block px-2 py-0.5 rounded-md bg-white/10 text-[11px] font-semibold text-stone-200">
                                        <?= esc(labelPeranArtis($artis['role'] ?? '')) ?>
                                    </span>
                                </div>
                            </a>

                            <p class="text-xs text-stone-400 leading-relaxed">
                                <?= ! empty($artis['short_description']) ? esc($artis['short_description']) : 'Deskripsi profil artis belum tersedia.' ?>
                            </p>

                            <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="inline-block text-xs font-bold text-[#FBBF24] hover:underline">
                                Buka profil artis &rarr;
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <?php if (! empty($karya)): ?>
            <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 space-y-4">
                <h2 class="font-display text-lg font-bold text-white">Karya &amp; Koneksi Mitra</h2>

                <a href="<?= tautanDetailKarya($karya) ?>" class="flex items-start gap-3.5 group">
                    <?php if (! empty($karya['poster_url'])): ?>
                        <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" class="w-16 h-24 rounded-xl object-cover bg-[#131317] shrink-0">
                    <?php endif; ?>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-white group-hover:text-[#FBBF24]"><?= esc($karya['title']) ?></p>
                        <?php if (! empty($karya['original_title']) && $karya['original_title'] !== $karya['title']): ?>
                            <p class="text-xs text-stone-400 mt-0.5"><?= esc($karya['original_title']) ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-stone-400 mt-1.5 tabular-nums">
                            <?= esc($karya['media_type']) ?> &middot; <?= esc((string) ($karya['release_year'] ?? '-')) ?>
                        </p>
                    </div>
                </a>

                <dl class="space-y-2 pt-3 border-t border-white/[0.08] text-xs">
                    <div class="flex justify-between gap-3">
                        <dt class="text-stone-400">Studio / Produksi</dt>
                        <dd class="text-white font-semibold text-right"><?= esc($karya['studio_or_prod'] ?: '-') ?></dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-stone-400">Format / Genre</dt>
                        <dd class="text-white font-semibold text-right"><?= esc($karya['format_or_genre'] ?: '-') ?></dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-stone-400">Integrasi Mitra</dt>
                        <dd class="text-[#FBBF24] font-bold tabular-nums text-right">
                            <?= ! empty($karya['partner_source']) ? esc($karya['partner_source'] . ' #' . $karya['partner_media_id']) : 'Mandiri' ?>
                        </dd>
                    </div>
                </dl>

                <a href="<?= tautanDetailKarya($karya) ?>" class="block text-center w-full px-4 py-2 rounded-xl border border-white/15 hover:border-white/40 text-xs font-bold text-white transition-colors">
                    Semua Soundtrack Karya Ini (<?= esc((string) ($karya['total_tracks'] ?? 0)) ?>)
                </a>
            </section>
        <?php endif; ?>
    </aside>
</div>
<?= $this->endSection() ?>
