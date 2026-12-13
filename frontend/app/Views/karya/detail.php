<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php if (! empty($kesalahanApi) || empty($karya)): ?>
    <div class="px-4 sm:px-8 py-12 max-w-2xl mx-auto">
        <div class="rounded-2xl border border-[#E05A33]/50 bg-[#1B1B21] p-6 sm:p-8 text-center space-y-4">
            <p class="text-xs font-bold uppercase tracking-widest text-[#E05A33]">Koneksi API Mitra</p>
            <h1 class="font-display text-2xl font-bold text-white">Gagal Memuat Data <?= ($jenisHalaman ?? '') === 'FILM' ? 'Film' : 'Karya' ?></h1>
            <p class="text-sm text-stone-300 leading-relaxed">
                <?= esc($kesalahanApi ?? 'Server API mitra belum merespons. Untuk API bioskop NontonYuk, server gratis dapat memerlukan waktu sekitar 30 detik saat pertama kali bangun.') ?>
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <a href="<?= esc(current_url()) ?>" data-paksa-muat="true" class="px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#09090B] text-xs sm:text-sm font-bold transition-colors">
                    Coba Lagi
                </a>
                <a href="<?= base_url('karya') ?>" class="px-4 py-2.5 rounded-xl border border-white/15 text-xs sm:text-sm font-semibold text-white hover:border-white/40 transition-colors">
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <?php
    $sesiAktif     = session();
    $sudahLogin    = ! empty($sesiAktif->get('access_token'));
    $daftarLagu    = is_array($karya['soundtracks'] ?? null) ? $karya['soundtracks'] : [];
    $laguPutarAwal = null;
    foreach ($daftarLagu as $kandidat) {
        if (! empty($kandidat['has_full_audio'])) {
            $laguPutarAwal = $kandidat;
            break;
        }
    }
    $isFilm      = strtoupper((string) ($karya['media_type'] ?? '')) === 'FILM';
    $labelMedia  = $karya['label_media'] ?? ($isFilm ? 'Film' : 'Anime');
    $gradienHero = $isFilm
        ? 'from-[#2C1614] via-[#1B1416] to-[#09090B]'
        : 'from-[#261E14] via-[#19181A] to-[#09090B]';
    ?>

    <section class="relative bg-gradient-to-b <?= $gradienHero ?> px-4 sm:px-8 pt-6 pb-8 border-b border-white/[0.08] overflow-hidden">
        <?php if (! empty($karya['backdrop_url'])): ?>
            <img src="<?= esc($karya['backdrop_url']) ?>" alt="" class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-20">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#09090B] via-[#09090B]/75 to-transparent"></div>
        <?php endif; ?>

        <div class="relative z-10">
            <nav class="text-xs text-stone-400 mb-6 flex items-center gap-2" aria-label="Breadcrumb">
                <a href="<?= base_url('karya') ?>" class="hover:text-white">Anime &amp; Film</a>
                <span>/</span>
                <span class="<?= $isFilm ? 'text-[#E05A33]' : 'text-[#2DD4BF]' ?> font-semibold"><?= esc($labelMedia) ?></span>
                <span>/</span>
                <span class="text-white font-semibold truncate"><?= esc($karya['title']) ?></span>
            </nav>

            <div class="flex flex-col md:flex-row gap-6 md:items-end">
                <?php if (! empty($karya['poster_url'])): ?>
                    <img src="<?= esc($karya['poster_url']) ?>" alt="<?= esc($karya['title']) ?>" class="w-40 sm:w-48 aspect-[3/4] rounded-2xl object-cover border border-white/10 shadow-2xl shrink-0 bg-[#1B1B21]">
                <?php else: ?>
                    <div class="w-40 sm:w-48 aspect-[3/4] rounded-2xl bg-[#1B1B21] border border-white/10 text-stone-400 flex items-center justify-center font-bold text-center p-4 shrink-0">
                        <?= esc($karya['title']) ?>
                    </div>
                <?php endif; ?>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider">
                        <span class="px-2.5 py-0.5 rounded-md bg-black/50 <?= $isFilm ? 'text-[#E05A33]' : 'text-[#2DD4BF]' ?>"><?= esc($labelMedia) ?></span>
                        <?php if (! empty($karya['partner_source'])): ?>
                            <span class="px-2.5 py-0.5 rounded-md bg-black/40 text-[#FBBF24] border border-white/10 tabular-nums">
                                <?= esc($karya['partner_source']) ?> #<?= esc((string) ($karya['partner_media_id'] ?? $karya['work_id'] ?? '')) ?>
                            </span>
                        <?php endif; ?>
                        <?php if (! empty($karya['age_rating']) || ! empty($karya['rating_code'])): ?>
                            <span class="px-2.5 py-0.5 rounded-md bg-white/10 text-stone-200">
                                <?= esc($karya['age_rating'] ?? $karya['rating_code']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="mt-2 font-display text-3xl sm:text-5xl font-bold tracking-tight text-white"><?= esc($karya['title']) ?></h1>
                    <?php if (! empty($karya['original_title']) && $karya['original_title'] !== $karya['title']): ?>
                        <p class="mt-1.5 text-sm text-stone-300"><?= esc($karya['original_title']) ?></p>
                    <?php endif; ?>

                    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-stone-300 tabular-nums">
                        <?php if (! empty($karya['studio_or_prod'])): ?>
                            <span class="font-semibold text-white"><?= esc($karya['studio_or_prod']) ?></span>
                            <span class="text-stone-600">&bull;</span>
                        <?php endif; ?>
                        <span><?= esc((string) ($karya['release_year'] ?? $karya['release_date'] ?? '-')) ?></span>
                        <?php if (! empty($karya['duration_minutes'])): ?>
                            <span class="text-stone-600">&bull;</span>
                            <span><?= (int) $karya['duration_minutes'] ?> menit</span>
                        <?php elseif (! empty($karya['episodes'])): ?>
                            <span class="text-stone-600">&bull;</span>
                            <span><?= (int) $karya['episodes'] ?> episode</span>
                        <?php endif; ?>
                        <?php $skor = $karya['score'] ?? ($karya['vote_average'] ?? null); ?>
                        <?php if ($skor !== null): ?>
                            <span class="text-stone-600">&bull;</span>
                            <span class="text-[#FBBF24] font-semibold">&#9733; <?= number_format((float) $skor, 2) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($karya['format_or_genre'])): ?>
                            <span class="text-stone-600">&bull;</span>
                            <span class="text-stone-400"><?= esc($karya['format_or_genre']) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php $ringkasan = $karya['synopsis'] ?? ($karya['overview'] ?? ''); ?>
                    <?php if ($ringkasan !== ''): ?>
                        <p class="mt-4 text-xs sm:text-sm text-stone-300 leading-relaxed max-w-3xl">
                            <?= nl2br(esc($ringkasan)) ?>
                        </p>
                    <?php endif; ?>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <?php if ($laguPutarAwal): ?>
                            <?php $gambarAwal = $laguPutarAwal['cover_image_url'] ?: ($laguPutarAwal['poster_url'] ?? ''); ?>
                            <button type="button"
                                class="tombol-putar-soundtrack inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] text-xs sm:text-sm font-bold shadow-lg transition-colors"
                                data-track-id="<?= esc((string) $laguPutarAwal['track_id']) ?>"
                                data-track-slug="<?= esc($laguPutarAwal['slug']) ?>"
                                data-track-title="<?= esc($laguPutarAwal['track_title']) ?>"
                                data-media-title="<?= esc($karya['title']) ?>"
                                data-cover-url="<?= esc($gambarAwal) ?>">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                <span>Putar Soundtrack Pertama</span>
                            </button>
                        <?php endif; ?>

                        <button type="button" class="tombol-salin-tautan inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-white/15 bg-black/30 text-xs font-semibold text-stone-200 hover:border-white/40 transition-colors" data-url="<?= esc(current_url()) ?>">
                            <span>Salin Tautan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="px-4 sm:px-8 py-6 space-y-8">
        <!-- DAFTAR SOUNDTRACK -->
        <section>
            <div class="flex items-baseline justify-between gap-2 mb-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-white">Daftar Soundtrack (<?= count($daftarLagu) ?>)</h2>
                    <p class="text-xs text-stone-400">Judul lagu, penyanyi/artis, dan kategori pemakaian pada <?= esc($karya['title']) ?>.</p>
                </div>
            </div>

            <?php if (empty($daftarLagu)): ?>
                <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21]/60 p-6 text-center">
                    <p class="text-sm font-semibold text-stone-200">Soundtrack belum tersedia</p>
                </div>
            <?php else: ?>
                <div class="rounded-2xl border border-white/[0.08] bg-[#1B1B21]/60 overflow-hidden">
                    <div class="hidden md:grid grid-cols-12 gap-3 px-4 py-3 border-b border-white/[0.08] text-[11px] font-bold uppercase tracking-wider text-stone-400">
                        <div class="col-span-1 text-center">Putar</div>
                        <div class="col-span-6">Judul Lagu &amp; Penyanyi</div>
                        <div class="col-span-2">Konteks</div>
                        <div class="col-span-2">Jenis</div>
                        <div class="col-span-1 text-right">Durasi</div>
                    </div>

                    <div class="divide-y divide-white/[0.05]">
                        <?php foreach ($daftarLagu as $indeks => $lagu): ?>
                            <?php
                            $gambarLagu = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                            $punyaAudio = ! empty($lagu['has_full_audio']);
                            ?>
                            <div class="baris-trek grid grid-cols-12 gap-3 items-center px-3 sm:px-4 py-3 hover:bg-[#24242C] transition-colors" data-track-id="<?= esc((string) $lagu['track_id']) ?>">
                                <div class="col-span-2 sm:col-span-1 flex items-center justify-center gap-2">
                                    <span class="hidden lg:inline-block teks-nomor-trek text-[11px] text-stone-500 tabular-nums w-4 text-right"><?= $indeks + 1 ?></span>
                                    <span class="gelombang-aktif hidden" aria-hidden="true"><span></span><span></span><span></span></span>
                                    <?php if ($punyaAudio): ?>
                                        <button type="button"
                                            class="tombol-putar-soundtrack tombol-putar-baris w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] flex items-center justify-center shrink-0"
                                            data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                            data-track-slug="<?= esc($lagu['slug']) ?>"
                                            data-track-title="<?= esc($lagu['track_title']) ?>"
                                            data-media-title="<?= esc($karya['title']) ?>"
                                            data-cover-url="<?= esc($gambarLagu) ?>"
                                            aria-label="Putar <?= esc($lagu['track_title']) ?>">
                                            <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                        </button>
                                    <?php else: ?>
                                        <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="w-8 h-8 rounded-lg border border-white/10 bg-[#131317] text-stone-400 hover:text-white flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                        </a>
                                    <?php endif; ?>
                                </div>

                                <div class="col-span-10 sm:col-span-6 flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg bg-[#131317] overflow-hidden shrink-0">
                                        <?php if ($gambarLagu !== ''): ?>
                                            <img src="<?= esc($gambarLagu) ?>" alt="<?= esc($lagu['track_title']) ?>" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <a href="<?= base_url('soundtrack/' . esc($lagu['slug'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                            <?= esc($lagu['track_title']) ?>
                                        </a>
                                        <p class="text-xs text-stone-400 truncate">
                                            <?= ! empty($lagu['artists_credits']) ? esc($lagu['artists_credits']) : 'Penyanyi / kredit belum terdata' ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="hidden md:block md:col-span-2 text-xs text-stone-400 truncate">
                                    <?= esc($lagu['episode_context'] ?: $lagu['album_name'] ?: '-') ?>
                                </div>

                                <div class="hidden sm:flex sm:col-span-3 md:col-span-2 items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-white/10 text-[11px] font-semibold text-stone-200"><?= esc(labelKategoriLagu($lagu['usage_type'] ?? 'OST')) ?></span>
                                    <?php if ($punyaAudio): ?>
                                        <span class="px-2 py-0.5 rounded-md bg-[#F59E0B]/15 text-[11px] font-semibold text-[#FBBF24]"><?= $sudahLogin ? 'Audio' : 'Gated' ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="hidden sm:flex sm:col-span-2 md:col-span-1 items-center justify-end">
                                    <span class="text-xs text-stone-400 tabular-nums"><?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- INFORMASI KHUSUS FILM BIOSKOP (NontonYuk): JADWAL TAYANG (INFO ONLY) & REKOMENDASI -->
        <?php if ($isFilm): ?>
            <?php $daftarJadwal = is_array($karya['showtimes'] ?? null) ? $karya['showtimes'] : []; ?>
            <section class="space-y-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-white">Jadwal Tayang Bioskop</h2>
                    <p class="text-xs text-stone-400">Informasi jadwal penayangan langsung dari API NontonYuk (hanya informasi).</p>
                </div>

                <?php if (empty($daftarJadwal)): ?>
                    <p class="text-xs text-stone-400 rounded-xl border border-white/[0.08] bg-[#1B1B21]/60 p-4">Belum ada jadwal tayang aktif untuk film ini.</p>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <?php foreach ($daftarJadwal as $jadwal): ?>
                            <div class="rounded-xl border border-white/[0.08] bg-[#1B1B21]/60 p-4 text-xs space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-white"><?= esc($jadwal['cinema_name'] ?? '-') ?></span>
                                    <span class="px-2 py-0.5 rounded bg-[#E05A33]/15 text-[#E05A33] font-semibold"><?= esc($jadwal['studio_type'] ?? '-') ?></span>
                                </div>
                                <p class="text-stone-400"><?= esc($jadwal['studio_name'] ?? '-') ?> &middot; <?= esc($jadwal['kecamatan'] ?? '-') ?></p>
                                <div class="pt-1 flex items-center justify-between text-[#FBBF24] font-semibold tabular-nums">
                                    <span><?= esc($jadwal['show_date'] ?? '-') ?> &middot; <?= esc($jadwal['start_time'] ?? '-') ?> WIB</span>
                                    <?php if (! empty($jadwal['ticket_price'])): ?>
                                        <span>Rp <?= number_format((int) $jadwal['ticket_price'], 0, ',', '.') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <?php $rekomFilm = is_array($karya['recommendations'] ?? null) ? $karya['recommendations'] : []; ?>
            <?php if (! empty($rekomFilm)): ?>
                <section class="space-y-4">
                    <h2 class="font-display text-xl font-bold text-white">Rekomendasi Film Lainnya</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <?php foreach ($rekomFilm as $itemRekom): ?>
                            <a href="<?= tautanDetailKarya($itemRekom) ?>" class="group rounded-xl border border-white/[0.08] bg-[#1B1B21]/60 hover:bg-[#24242C] p-3 transition-colors">
                                <div class="aspect-[3/4] rounded-lg overflow-hidden bg-[#131317] mb-2">
                                    <?php if (! empty($itemRekom['poster_url'])): ?>
                                        <img src="<?= esc($itemRekom['poster_url']) ?>" alt="<?= esc($itemRekom['title']) ?>" loading="lazy" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <p class="text-xs font-bold text-white truncate group-hover:text-[#FBBF24]"><?= esc($itemRekom['title']) ?></p>
                                <p class="text-[11px] text-stone-400 tabular-nums"><?= esc((string) ($itemRekom['release_year'] ?? '-')) ?> &middot; Film</p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>

        <!-- INFORMASI KHUSUS ANIME (AniCine): KARAKTER, LINK TONTON LEGAL & REKOMENDASI -->
        <?php if (! $isFilm): ?>
            <?php $daftarKarakter = is_array($karya['characters'] ?? null) ? $karya['characters'] : []; ?>
            <?php if (! empty($daftarKarakter)): ?>
                <section class="space-y-4">
                    <h2 class="font-display text-xl font-bold text-white">Karakter &amp; Pengisi Suara</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <?php foreach (array_slice($daftarKarakter, 0, 6) as $kar): ?>
                            <div class="rounded-xl border border-white/[0.08] bg-[#1B1B21]/60 p-3 flex items-center gap-3 text-xs">
                                <?php if (! empty($kar['character_image_url'])): ?>
                                    <img src="<?= esc($kar['character_image_url']) ?>" alt="<?= esc($kar['character_name'] ?? '') ?>" loading="lazy" class="w-12 h-14 rounded-lg object-cover bg-[#131317] shrink-0">
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <p class="font-bold text-white truncate"><?= esc($kar['character_name'] ?? '-') ?></p>
                                    <p class="text-[11px] text-stone-400 truncate"><?= esc($kar['role'] ?? '') ?></p>
                                    <?php if (! empty($kar['va_name'])): ?>
                                        <p class="text-[11px] text-[#2DD4BF] truncate mt-0.5">VA: <?= esc($kar['va_name']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php $rekomAnime = is_array($karya['recommendations'] ?? null) ? $karya['recommendations'] : []; ?>
            <?php if (! empty($rekomAnime)): ?>
                <section class="space-y-4">
                    <h2 class="font-display text-xl font-bold text-white">Rekomendasi Anime Serupa</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                        <?php foreach (array_slice($rekomAnime, 0, 6) as $rec): ?>
                            <a href="<?= base_url('karya/anime/' . (int) ($rec['anime_id'] ?? 0)) ?>" class="group rounded-xl border border-white/[0.08] bg-[#1B1B21]/60 hover:bg-[#24242C] p-3 transition-colors">
                                <div class="aspect-[3/4] rounded-lg overflow-hidden bg-[#131317] mb-2">
                                    <?php if (! empty($rec['image_url'])): ?>
                                        <img src="<?= esc($rec['image_url']) ?>" alt="<?= esc($rec['title'] ?? '') ?>" loading="lazy" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <p class="text-xs font-bold text-white truncate group-hover:text-[#FBBF24]"><?= esc($rec['title'] ?? '-') ?></p>
                                <p class="text-[11px] text-stone-400 tabular-nums"><?= esc((string) ($rec['premiered_year'] ?? '-')) ?> &middot; Anime</p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
