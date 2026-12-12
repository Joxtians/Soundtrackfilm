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
    ? 'from-[#4A251B] via-[#261916] to-[#121212]'
    : 'from-[#204A35] via-[#172820] to-[#121212]';
$artisPertama = $daftarArtis[0] ?? null;
?>

<!-- HERO HEADER BERGAYA HALAMAN TRACK SPOTIFY -->
<section class="bg-gradient-to-b <?= $gradienHero ?> px-4 sm:px-8 pt-6 pb-8">
    <nav class="text-xs text-white/70 mb-6 flex flex-wrap items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>" class="hover:text-white hover:underline">Beranda</a>
        <span>/</span>
        <?php if (! empty($lagu['work_id'])): ?>
            <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="hover:text-white hover:underline"><?= esc($lagu['media_title']) ?></a>
            <span>/</span>
        <?php endif; ?>
        <span class="text-white font-semibold truncate"><?= esc($lagu['track_title']) ?></span>
    </nav>

    <div class="flex flex-col sm:flex-row gap-6 sm:items-end">
        <div class="w-44 h-44 sm:w-56 sm:h-56 rounded-lg overflow-hidden bg-[#242424] shadow-2xl shrink-0">
            <?php if ($gambarSampul !== ''): ?>
                <img src="<?= esc($gambarSampul) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-full h-full object-cover">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-2xl font-extrabold text-[#B3B3B3]">OST</div>
            <?php endif; ?>
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider">
                <span class="text-white/90"><?= esc(labelKategoriLagu($lagu['usage_type'] ?? '')) ?></span>
                <span class="text-white/40">&middot;</span>
                <span class="text-[#1DB954]"><?= esc($lagu['media_type']) ?></span>
                <?php if (! empty($lagu['partner_source'])): ?>
                    <span class="px-2 py-0.5 rounded bg-black/40 text-[#E87A3E] border border-white/10">
                        <?= esc($lagu['partner_source']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="mt-2 text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.08] text-white">
                <?= esc($lagu['track_title']) ?>
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-[#E5E5E5]">
                <?php if ($artisPertama): ?>
                    <a href="<?= base_url('artis/' . (int) $artisPertama['artist_id']) ?>" class="inline-flex items-center gap-2 font-bold text-white hover:underline">
                        <?php if (! empty($artisPertama['photo_url'])): ?>
                            <img src="<?= esc($artisPertama['photo_url']) ?>" alt="<?= esc($artisPertama['name']) ?>" class="w-6 h-6 rounded-full object-cover">
                        <?php else: ?>
                            <span class="w-6 h-6 rounded-full bg-[#1DB954] text-black text-[10px] font-bold flex items-center justify-center">
                                <?= esc(ambilInisialNama($artisPertama['name'] ?? '')) ?>
                            </span>
                        <?php endif; ?>
                        <span><?= esc($artisPertama['name']) ?></span>
                    </a>
                    <span class="text-white/40">&bull;</span>
                <?php endif; ?>

                <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="font-semibold text-white hover:underline">
                    <?= esc($lagu['media_title']) ?>
                </a>
                <?php if (! empty($lagu['release_year'])): ?>
                    <span class="text-white/40">&bull;</span>
                    <span class="tabular-nums text-[#B3B3B3]"><?= esc((string) $lagu['release_year']) ?></span>
                <?php endif; ?>
                <span class="text-white/40">&bull;</span>
                <span class="tabular-nums text-[#B3B3B3]"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
            </div>
        </div>
    </div>
</section>

<!-- ACTION BAR SPOTIFY -->
<div class="px-4 sm:px-8 py-4 flex flex-wrap items-center gap-4 border-b border-white/10 bg-[#121212]">
    <?php if ($punyaAudio): ?>
        <button type="button"
            class="tombol-putar-soundtrack w-14 h-14 rounded-full bg-[#1DB954] hover:bg-[#1ED760] hover:scale-105 text-black shadow-xl flex items-center justify-center transition-all shrink-0"
            data-track-id="<?= esc((string) $lagu['track_id']) ?>"
            data-track-slug="<?= esc($lagu['slug']) ?>"
            data-track-title="<?= esc($lagu['track_title']) ?>"
            data-media-title="<?= esc($lagu['media_title']) ?>"
            data-cover-url="<?= esc($gambarSampul) ?>"
            aria-label="Putar <?= esc($lagu['track_title']) ?>">
            <svg class="w-6 h-6 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
        </button>

        <div>
            <p class="text-sm font-bold text-white">
                <?= $sudahLogin ? 'Putar Pratinjau Audio' : 'Masuk untuk Memutar Audio' ?>
            </p>
            <p id="status-pemutaran-detail" class="text-xs <?= $sudahLogin ? 'text-[#1DB954]' : 'text-[#E87A3E]' ?>">
                <?= $sudahLogin ? 'Akses audio terbuka untuk akun Anda.' : 'Dilindungi Gated Audio Player (401 jika belum login).' ?>
            </p>
        </div>
    <?php else: ?>
        <span class="px-3.5 py-1.5 rounded-full bg-white/10 text-xs font-semibold text-[#B3B3B3]">
            Hanya Metadata (Tanpa Berkas Audio)
        </span>
    <?php endif; ?>

    <?php if (! empty($lagu['work_id'])): ?>
        <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="ml-auto px-4 py-2 rounded-full border border-white/25 text-xs font-bold text-white hover:border-white transition-colors">
            Lihat Daftar Soundtrack <?= esc($lagu['media_title']) ?>
        </a>
    <?php endif; ?>
</div>

<!-- KONTEN 2 KOLOM: DESKRIPSI + ADEGAN (KIRI) & TENTANG ARTIS + INFO KARYA (KANAN) -->
<div class="px-4 sm:px-8 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Kolom Kiri (8 kolom) -->
    <div class="lg:col-span-8 space-y-6">
        <!-- Deskripsi Lagu & Metadata Konteks -->
        <section class="rounded-xl bg-[#181818] p-5 sm:p-6 space-y-5">
            <div>
                <h2 class="text-base font-bold text-white">Deskripsi Lagu</h2>
                <p class="mt-2 text-sm text-[#E5E5E5] leading-relaxed">
                    <?= ! empty($lagu['description']) ? esc($lagu['description']) : 'Deskripsi naratif untuk soundtrack ini belum tersedia.' ?>
                </p>
            </div>

            <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-white/10 text-xs">
                <div>
                    <dt class="text-[#B3B3B3]">Album</dt>
                    <dd class="mt-1 font-semibold text-white truncate"><?= esc($lagu['album_name'] ?: 'Single / Tidak tercantum') ?></dd>
                </div>
                <div>
                    <dt class="text-[#B3B3B3]">Urutan Trek</dt>
                    <dd class="mt-1 font-semibold text-white tabular-nums"><?= ! empty($lagu['sequence_number']) ? '#' . esc((string) $lagu['sequence_number']) : '-' ?></dd>
                </div>
                <div>
                    <dt class="text-[#B3B3B3]">Konteks Episode</dt>
                    <dd class="mt-1 font-semibold text-white"><?= esc($lagu['episode_context'] ?: '-') ?></dd>
                </div>
                <div>
                    <dt class="text-[#B3B3B3]">Penanda Waktu</dt>
                    <dd class="mt-1 font-semibold text-white tabular-nums"><?= esc($lagu['scene_timestamp'] ?: '-') ?></dd>
                </div>
            </dl>

            <?php if (! empty($lagu['scene_context']) || ! empty($lagu['source_name'])): ?>
                <div class="pt-4 border-t border-white/10 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <p class="text-[#B3B3B3]">Konteks Adegan</p>
                        <p class="mt-1 font-semibold text-white"><?= esc($lagu['scene_context'] ?: '-') ?></p>
                    </div>
                    <div>
                        <p class="text-[#B3B3B3]">Sumber Data</p>
                        <p class="mt-1 font-semibold text-white"><?= esc($lagu['source_name'] ?: '-') ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- Linimasa Kemunculan Adegan (track_scene_appearances) -->
        <section class="rounded-xl bg-[#181818] p-5 sm:p-6" aria-labelledby="judul-adegan">
            <h2 id="judul-adegan" class="text-base font-bold text-white">Kemunculan di Episode &amp; Adegan</h2>
            <p class="mt-1 text-xs text-[#B3B3B3]">Daftar adegan dan penanda waktu pemutaran lagu pada film atau anime.</p>

            <?php if (empty($daftarAdegan)): ?>
                <p class="mt-4 text-sm text-[#B3B3B3]">Belum ada catatan kemunculan adegan terperinci untuk lagu ini.</p>
            <?php else: ?>
                <ol class="mt-4 divide-y divide-white/10">
                    <?php foreach ($daftarAdegan as $adegan): ?>
                        <?php
                        $waktuMulai   = formatDetikAdegan($adegan['timestamp_start_sec'] ?? null);
                        $waktuSelesai = formatDetikAdegan($adegan['timestamp_end_sec'] ?? null);
                        ?>
                        <li class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-baseline gap-1.5 sm:gap-5">
                            <div class="sm:w-44 shrink-0 text-xs font-bold text-[#1DB954] tabular-nums">
                                <?php if (! empty($adegan['episode_number'])): ?>
                                    Episode <?= esc((string) $adegan['episode_number']) ?>
                                <?php else: ?>
                                    Adegan Film
                                <?php endif; ?>
                                <?php if ($waktuMulai !== ''): ?>
                                    <span class="text-[#B3B3B3] font-normal">
                                        &middot; <?= esc($waktuMulai) ?><?= $waktuSelesai !== '' ? ' – ' . esc($waktuSelesai) : '' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-[#E5E5E5] leading-relaxed">
                                <?= esc($adegan['scene_description']) ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>

    <!-- Kolom Kanan (4 kolom): Tentang Artis & Info Karya -->
    <aside class="lg:col-span-4 space-y-6">
        <!-- Kartu Tentang Artis -->
        <section class="rounded-xl bg-[#181818] p-5 space-y-4" aria-labelledby="judul-profil-artis">
            <h2 id="judul-profil-artis" class="text-base font-bold text-white">Tentang Artis &amp; Kredit</h2>

            <?php if (empty($daftarArtis)): ?>
                <p class="text-xs text-[#B3B3B3]">Belum ada kredit artis yang tercatat untuk lagu ini.</p>
            <?php else: ?>
                <div class="divide-y divide-white/10 space-y-4">
                    <?php foreach ($daftarArtis as $artis): ?>
                        <div class="pt-4 first:pt-0 space-y-3">
                            <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="flex items-center gap-3.5 group">
                                <?php if (! empty($artis['photo_url'])): ?>
                                    <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" class="w-16 h-16 rounded-full object-cover bg-[#242424] shrink-0">
                                <?php else: ?>
                                    <div class="w-16 h-16 rounded-full bg-[#1DB954]/20 text-[#1DB954] font-bold text-lg flex items-center justify-center shrink-0">
                                        <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-white group-hover:underline truncate"><?= esc($artis['name']) ?></p>
                                    <span class="mt-1 inline-block px-2 py-0.5 rounded bg-white/10 text-[11px] font-semibold text-[#E5E5E5]">
                                        <?= esc(labelPeranArtis($artis['role'] ?? '')) ?>
                                    </span>
                                </div>
                            </a>

                            <p class="text-xs text-[#B3B3B3] leading-relaxed">
                                <?= ! empty($artis['short_description']) ? esc($artis['short_description']) : 'Deskripsi profil artis belum tersedia.' ?>
                            </p>

                            <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="inline-block text-xs font-bold text-[#1DB954] hover:underline">
                                Buka profil artis &rarr;
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Kartu Informasi Karya & Partner -->
        <?php if (! empty($karya)): ?>
            <section class="rounded-xl bg-[#181818] p-5 space-y-4">
                <h2 class="text-base font-bold text-white">Karya Terkait</h2>

                <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="flex items-start gap-3.5 group">
                    <?php if (! empty($karya['poster_url'])): ?>
                        <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" class="w-16 h-24 rounded object-cover bg-[#242424] shrink-0">
                    <?php endif; ?>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-white group-hover:underline"><?= esc($karya['title']) ?></p>
                        <?php if (! empty($karya['original_title']) && $karya['original_title'] !== $karya['title']): ?>
                            <p class="text-xs text-[#B3B3B3] mt-0.5"><?= esc($karya['original_title']) ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-[#B3B3B3] mt-1.5 tabular-nums">
                            <?= esc($karya['media_type']) ?> &middot; <?= esc((string) ($karya['release_year'] ?? '-')) ?>
                        </p>
                    </div>
                </a>

                <dl class="space-y-2 pt-3 border-t border-white/10 text-xs">
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#B3B3B3]">Studio / Produksi</dt>
                        <dd class="text-white font-semibold text-right"><?= esc($karya['studio_or_prod'] ?: '-') ?></dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#B3B3B3]">Format / Genre</dt>
                        <dd class="text-white font-semibold text-right"><?= esc($karya['format_or_genre'] ?: '-') ?></dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-[#B3B3B3]">Integrasi Partner</dt>
                        <dd class="text-[#E87A3E] font-bold tabular-nums text-right">
                            <?= ! empty($karya['partner_source']) ? esc($karya['partner_source'] . ' #' . $karya['partner_media_id']) : 'Mandiri' ?>
                        </dd>
                    </div>
                </dl>

                <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="block text-center w-full px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition-colors">
                    Semua Soundtrack Karya Ini (<?= esc((string) ($karya['total_tracks'] ?? 0)) ?>)
                </a>
            </section>
        <?php endif; ?>
    </aside>
</div>
<?= $this->endSection() ?>
