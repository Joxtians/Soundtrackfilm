<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif      = session();
$sudahLogin     = ! empty($sesiAktif->get('access_token'));
$karya          = $lagu['media_work'] ?? [];
$daftarArtis    = $lagu['artists_json'] ?? [];
$daftarAdegan   = $lagu['scene_appearances'] ?? [];
$gambarSampul   = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
$punyaAudio     = ! empty($lagu['has_full_audio']);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="text-xs text-stone-500 mb-6 flex flex-wrap items-center gap-2" aria-label="Breadcrumb">
        <a href="<?= base_url('/') ?>" class="hover:text-stone-900">Katalog Soundtrack</a>
        <span>/</span>
        <?php if (! empty($lagu['work_id'])): ?>
            <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="hover:text-stone-900"><?= esc($lagu['media_title']) ?></a>
            <span>/</span>
        <?php endif; ?>
        <span class="text-stone-800 font-medium truncate"><?= esc($lagu['track_title']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Kolom Utama Kiri (Editorial Storytelling) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Header Lagu & Informasi Karya -->
            <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row gap-6 items-start">
                    <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-xl overflow-hidden bg-stone-200 shrink-0 border border-stone-200">
                        <?php if ($gambarSampul !== ''): ?>
                            <img src="<?= esc($gambarSampul) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center font-display text-stone-500">OST</div>
                        <?php endif; ?>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                            <span class="px-2.5 py-1 rounded-md bg-[#1B4332] text-white"><?= esc(labelKategoriLagu($lagu['usage_type'] ?? '')) ?></span>
                            <span class="px-2.5 py-1 rounded-md bg-stone-100 text-stone-700 border border-stone-200"><?= esc($lagu['media_type']) ?></span>
                            <?php if (! empty($lagu['partner_source'])): ?>
                                <span class="px-2.5 py-1 rounded-md bg-amber-50 text-[#C2410C] border border-amber-200">
                                    Partner <?= esc($lagu['partner_source']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h1 class="mt-3 font-display text-2xl sm:text-4xl font-semibold tracking-tight leading-[1.15] text-stone-900">
                            <?= esc($lagu['track_title']) ?>
                        </h1>

                        <p class="mt-2 text-sm text-stone-600">
                            Bagian dari <a href="<?= base_url('karya/' . (int) $lagu['work_id']) ?>" class="font-semibold text-[#1B4332] hover:underline"><?= esc($lagu['media_title']) ?></a>
                            <?= ! empty($lagu['release_year']) ? '(' . esc((string) $lagu['release_year']) . ')' : '' ?>
                            <?= ! empty($lagu['country']) ? ' &middot; ' . esc($lagu['country']) : '' ?>
                        </p>

                        <!-- Metadata Teknis Rapat -->
                        <dl class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-stone-100 text-xs">
                            <div>
                                <dt class="text-stone-500">Durasi</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900 tabular-nums"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></dd>
                            </div>
                            <div>
                                <dt class="text-stone-500">Urutan</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900 tabular-nums"><?= ! empty($lagu['sequence_number']) ? '#' . esc((string) $lagu['sequence_number']) : '-' ?></dd>
                            </div>
                            <div>
                                <dt class="text-stone-500">Album</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900 truncate"><?= esc($lagu['album_name'] ?: 'Single / Tidak tercantum') ?></dd>
                            </div>
                            <div>
                                <dt class="text-stone-500">Sumber Data</dt>
                                <dd class="mt-0.5 font-semibold text-stone-900 truncate"><?= esc($lagu['source_name'] ?? '-') ?></dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Deskripsi Lengkap & Konteks Episode/Adegan -->
                <div class="mt-6 pt-6 border-t border-stone-200/80 space-y-4">
                    <div>
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Deskripsi Lengkap Lagu</h2>
                        <p class="mt-2 text-sm sm:text-base text-stone-700 leading-relaxed">
                            <?= ! empty($lagu['description']) ? esc($lagu['description']) : 'Deskripsi naratif untuk soundtrack ini belum tersedia.' ?>
                        </p>
                    </div>

                    <?php if (! empty($lagu['episode_context']) || ! empty($lagu['scene_timestamp']) || ! empty($lagu['scene_context'])): ?>
                        <div class="rounded-xl bg-[#FAF8F5] border border-stone-200/80 p-4 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                            <div>
                                <p class="text-stone-500 font-medium">Konteks Episode</p>
                                <p class="mt-1 text-stone-900 font-semibold"><?= esc($lagu['episode_context'] ?: '-') ?></p>
                            </div>
                            <div>
                                <p class="text-stone-500 font-medium">Penanda Waktu</p>
                                <p class="mt-1 text-stone-900 font-semibold tabular-nums"><?= esc($lagu['scene_timestamp'] ?: '-') ?></p>
                            </div>
                            <div>
                                <p class="text-stone-500 font-medium">Konteks Adegan</p>
                                <p class="mt-1 text-stone-900 font-semibold"><?= esc($lagu['scene_context'] ?: '-') ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Daftar Profil Artis & Komposer -->
            <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8" aria-labelledby="judul-profil-artis">
                <h2 id="judul-profil-artis" class="font-display text-xl font-semibold text-stone-900">Kredit &amp; Profil Artis</h2>
                <p class="mt-1 text-sm text-stone-500">Musisi, vokalis, dan komposer yang terlibat dalam pembuatan trek ini.</p>

                <?php if (empty($daftarArtis)): ?>
                    <p class="mt-4 text-sm text-stone-600">Belum ada kredit artis yang tercatat untuk lagu ini.</p>
                <?php else: ?>
                    <div class="mt-5 divide-y divide-stone-200">
                        <?php foreach ($daftarArtis as $artis): ?>
                            <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row gap-4 items-start">
                                <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="shrink-0">
                                    <?php if (! empty($artis['photo_url'])): ?>
                                        <img src="<?= esc($artis['photo_url']) ?>" alt="<?= esc($artis['name']) ?>" class="w-16 h-16 rounded-full object-cover border border-stone-200 bg-stone-100">
                                    <?php else: ?>
                                        <div class="w-16 h-16 rounded-full bg-[#1B4332] text-white font-display font-semibold text-lg flex items-center justify-center">
                                            <?= esc(ambilInisialNama($artis['name'] ?? '')) ?>
                                        </div>
                                    <?php endif; ?>
                                </a>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base font-semibold text-stone-900">
                                            <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="hover:text-[#1B4332] hover:underline">
                                                <?= esc($artis['name']) ?>
                                            </a>
                                        </h3>
                                        <span class="px-2 py-0.5 rounded bg-stone-100 border border-stone-200 text-[11px] font-semibold text-stone-700">
                                            <?= esc(labelPeranArtis($artis['role'] ?? '')) ?>
                                        </span>
                                    </div>
                                    <p class="mt-1.5 text-sm text-stone-600 leading-relaxed">
                                        <?= ! empty($artis['short_description']) ? esc($artis['short_description']) : 'Deskripsi profil artis belum tersedia.' ?>
                                    </p>
                                    <a href="<?= base_url('artis/' . (int) $artis['artist_id']) ?>" class="mt-2 inline-block text-xs font-semibold text-[#1B4332] hover:underline">
                                        Lihat seluruh karya artis &rarr;
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Linimasa Kemunculan Adegan (track_scene_appearances) -->
            <section class="rounded-2xl border border-stone-200/80 bg-white p-6 sm:p-8" aria-labelledby="judul-adegan">
                <h2 id="judul-adegan" class="font-display text-xl font-semibold text-stone-900">Kemunculan di Episode &amp; Adegan</h2>
                <p class="mt-1 text-sm text-stone-500">Catatan adegan dan penanda waktu pemutaran lagu di dalam film atau seri anime.</p>

                <?php if (empty($daftarAdegan)): ?>
                    <p class="mt-4 text-sm text-stone-600">Belum ada catatan kemunculan adegan terperinci untuk lagu ini.</p>
                <?php else: ?>
                    <ol class="mt-5 divide-y divide-stone-200">
                        <?php foreach ($daftarAdegan as $adegan): ?>
                            <?php
                            $waktuMulai  = formatDetikAdegan($adegan['timestamp_start_sec'] ?? null);
                            $waktuSelesai = formatDetikAdegan($adegan['timestamp_end_sec'] ?? null);
                            ?>
                            <li class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-baseline gap-2 sm:gap-5">
                                <div class="sm:w-44 shrink-0 text-xs font-semibold text-[#C2410C] tabular-nums">
                                    <?php if (! empty($adegan['episode_number'])): ?>
                                        Episode <?= esc((string) $adegan['episode_number']) ?>
                                    <?php else: ?>
                                        Adegan Film
                                    <?php endif; ?>
                                    <?php if ($waktuMulai !== ''): ?>
                                        <span class="text-stone-500 font-normal">
                                            &middot; <?= esc($waktuMulai) ?><?= $waktuSelesai !== '' ? ' – ' . esc($waktuSelesai) : '' ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-sm text-stone-700 leading-relaxed">
                                    <?= esc($adegan['scene_description']) ?>
                                </p>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </section>
        </div>

        <!-- Kolom Sticky Kanan (Pemutar Audio Terproteksi & Info Karya Partner) -->
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
            <!-- Kartu Gated Audio Player -->
            <div class="rounded-2xl border border-stone-200/80 bg-white p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-display text-lg font-semibold text-stone-900">Pemutar Audio</h2>
                    <?php if ($punyaAudio): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold <?= $sudahLogin ? 'bg-emerald-50 text-[#1B4332] border border-emerald-200' : 'bg-amber-50 text-[#C2410C] border border-amber-200' ?>">
                            <?= $sudahLogin ? 'Akses Terbuka' : 'Wajib Login' ?>
                        </span>
                    <?php else: ?>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600">Tidak Ada Audio</span>
                    <?php endif; ?>
                </div>

                <?php if ($punyaAudio): ?>
                    <p id="status-pemutaran-detail" class="mt-2 text-xs text-stone-600 leading-relaxed">
                        <?php if ($sudahLogin): ?>
                            Anda sudah masuk. Tekan tombol di bawah untuk memutar pratinjau audio soundtrack ini melalui endpoint terproteksi.
                        <?php else: ?>
                            Audio soundtrack dilindungi akses akun. Silakan masuk terlebih dahulu agar dapat memutar trek ini.
                        <?php endif; ?>
                    </p>

                    <button type="button"
                        class="tombol-putar-soundtrack mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21] transition-colors"
                        data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                        data-track-title="<?= esc($lagu['track_title']) ?>"
                        data-media-title="<?= esc($lagu['media_title']) ?>"
                        data-cover-url="<?= esc($gambarSampul) ?>">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4" /></svg>
                        <span><?= $sudahLogin ? 'Putar Soundtrack Sekarang' : 'Masuk untuk Memutar Audio' ?></span>
                    </button>
                <?php else: ?>
                    <p class="mt-2 text-xs text-stone-600 leading-relaxed">
                        Trek ini hanya memuat metadata katalog, kredit artis, dan konteks adegan (tanpa berkas audio pratinjau).
                    </p>
                <?php endif; ?>
            </div>

            <!-- Kartu Informasi Karya & Integrasi Partner -->
            <?php if (! empty($karya)): ?>
                <div class="rounded-2xl border border-stone-200/80 bg-white p-6 space-y-4">
                    <h2 class="font-display text-lg font-semibold text-stone-900">Informasi Karya</h2>

                    <div class="flex items-start gap-3.5">
                        <?php if (! empty($karya['poster_url'])): ?>
                            <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" class="w-16 h-24 rounded-lg object-cover border border-stone-200 shrink-0">
                        <?php endif; ?>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-stone-900"><?= esc($karya['title']) ?></h3>
                            <?php if (! empty($karya['original_title']) && $karya['original_title'] !== $karya['title']): ?>
                                <p class="text-xs text-stone-500 mt-0.5"><?= esc($karya['original_title']) ?></p>
                            <?php endif; ?>
                            <p class="text-xs text-stone-600 mt-1.5">
                                <?= esc($karya['media_type']) ?> &middot; <?= esc((string) ($karya['release_year'] ?? '-')) ?>
                            </p>
                        </div>
                    </div>

                    <dl class="space-y-2 pt-3 border-t border-stone-100 text-xs">
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Studio / Produksi</dt>
                            <dd class="text-stone-900 font-medium text-right"><?= esc($karya['studio_or_prod'] ?: '-') ?></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Genre / Format</dt>
                            <dd class="text-stone-900 font-medium text-right"><?= esc($karya['format_or_genre'] ?: '-') ?></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Integrasi Partner</dt>
                            <dd class="text-stone-900 font-medium tabular-nums text-right">
                                <?php if (! empty($karya['partner_source'])): ?>
                                    <?= esc($karya['partner_source']) ?> #<?= esc((string) $karya['partner_media_id']) ?>
                                <?php else: ?>
                                    Mandiri
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>

                    <a href="<?= base_url('karya/' . (int) $karya['work_id']) ?>" class="block text-center w-full px-4 py-2 rounded-lg border border-stone-300 bg-white text-xs font-semibold text-stone-800 hover:bg-stone-100 transition-colors">
                        Lihat Semua Soundtrack Karya Ini (<?= esc((string) ($karya['total_tracks'] ?? 0)) ?>)
                    </a>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>
