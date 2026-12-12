<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?php
$sesiAktif  = session();
$sudahLogin = ! empty($sesiAktif->get('access_token'));
?>

<div class="px-4 sm:px-6 lg:px-8 pt-6 space-y-8">
    <!-- Header & Form Uji Lookup Mitra -->
    <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-6 sm:p-8 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#FBBF24]">Konektor API Eksternal</p>
                <h1 class="mt-2 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">Integrasi Mitra Anime &amp; Bioskop</h1>
                <p class="mt-2 text-xs sm:text-sm text-stone-400 max-w-3xl leading-relaxed">
                    Halaman ini menghubungkan <span class="text-white font-semibold">BelakangLayar</span> dengan sistem mitra
                    <span class="text-[#2DD4BF] font-semibold">ANITRACK</span> (berbasis MAL ID) dan
                    <span class="text-[#E05A33] font-semibold">BIOSKOP</span> (berbasis TMDB ID) melalui endpoint
                    <code class="text-stone-200">/api/partners/{partnerSource}/{mediaType}/{partnerMediaId}/soundtracks</code>.
                </p>
            </div>

            <div class="flex flex-wrap gap-2 text-xs">
                <a href="<?= base_url('mitra?partner_source=ANITRACK&media_type=ANIME&partner_media_id=16498') ?>" class="px-3.5 py-2 rounded-xl border border-[#2DD4BF]/35 bg-[#2DD4BF]/10 text-[#2DD4BF] font-semibold hover:bg-[#2DD4BF]/20 transition-colors">
                    Coba ANITRACK #16498
                </a>
                <a href="<?= base_url('mitra?partner_source=BIOSKOP&media_type=FILM&partner_media_id=1423191') ?>" class="px-3.5 py-2 rounded-xl border border-[#E05A33]/35 bg-[#E05A33]/10 text-[#E05A33] font-semibold hover:bg-[#E05A33]/20 transition-colors">
                    Coba BIOSKOP #1423191
                </a>
            </div>
        </div>

        <form method="get" action="<?= base_url('mitra') ?>" class="rounded-xl border border-white/10 bg-[#131317] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-3">
                <label for="mitra-source" class="block text-[11px] font-semibold text-stone-400 mb-1">Sumber Mitra (`partner_source`)</label>
                <select id="mitra-source" name="partner_source" class="w-full rounded-lg border border-white/15 bg-[#1B1B21] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                    <option value="ANITRACK" <?= $sumberPartner === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK (MAL ID)</option>
                    <option value="BIOSKOP" <?= $sumberPartner === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP (TMDB ID)</option>
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="mitra-media" class="block text-[11px] font-semibold text-stone-400 mb-1">Tipe Media (`media_type`)</label>
                <select id="mitra-media" name="media_type" class="w-full rounded-lg border border-white/15 bg-[#1B1B21] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                    <option value="ANIME" <?= $tipeMedia === 'ANIME' ? 'selected' : '' ?>>ANIME</option>
                    <option value="FILM" <?= $tipeMedia === 'FILM' ? 'selected' : '' ?>>FILM</option>
                </select>
            </div>

            <div class="lg:col-span-4">
                <label for="mitra-id" class="block text-[11px] font-semibold text-stone-400 mb-1">ID Media Mitra (`partner_media_id`)</label>
                <input id="mitra-id" type="text" name="partner_media_id" value="<?= esc($idPartner) ?>" placeholder="Contoh: 16498 atau 1423191" required class="w-full rounded-lg border border-white/15 bg-[#1B1B21] px-3 py-2 text-xs text-white placeholder:text-stone-500 focus:outline-none focus:border-[#F59E0B] tabular-nums">
            </div>

            <div class="lg:col-span-2 flex items-end">
                <button type="submit" class="w-full rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] px-4 py-2 text-xs font-bold text-[#0B0B0D] transition-colors">
                    Cari Soundtrack
                </button>
            </div>
        </form>
    </section>

    <!-- Hasil Lookup Mitra -->
    <?php if ($sedangLookup): ?>
        <?php if (! empty($pesanLookup)): ?>
            <div class="rounded-2xl border border-[#E05A33]/50 bg-[#E05A33]/15 p-5 text-sm text-white">
                <?= esc($pesanLookup) ?>
            </div>
        <?php elseif (! empty($hasilLookup)): ?>
            <?php
            $karyaMitra = $hasilLookup['work'];
            $trekMitra  = $hasilLookup['soundtracks'] ?? [];
            $isAnime    = strtoupper((string) ($karyaMitra['media_type'] ?? '')) === 'ANIME';
            ?>
            <section class="rounded-2xl border border-[#F59E0B]/30 bg-[#1B1B21] p-6 space-y-5">
                <div class="flex flex-col sm:flex-row gap-5 items-start">
                    <?php if (! empty($karyaMitra['poster_url'])): ?>
                        <img src="<?= esc($karyaMitra['poster_url']) ?>" alt="<?= esc($karyaMitra['title']) ?>" class="w-24 aspect-[3/4] rounded-xl object-cover border border-white/10 shrink-0">
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                            <span class="px-2.5 py-0.5 rounded-md bg-black/50 <?= $isAnime ? 'text-[#2DD4BF]' : 'text-[#E05A33]' ?>">
                                <?= esc($karyaMitra['partner_source']) ?> #<?= esc((string) $karyaMitra['partner_media_id']) ?>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md bg-white/10 text-stone-200"><?= esc($karyaMitra['media_type']) ?></span>
                            <span class="px-2.5 py-0.5 rounded-md bg-[#F59E0B]/15 text-[#FBBF24] tabular-nums"><?= (int) ($hasilLookup['total'] ?? 0) ?> soundtrack ditemukan</span>
                        </div>
                        <h2 class="mt-2 font-display text-2xl font-bold text-white">
                            <a href="<?= base_url('karya/' . (int) $karyaMitra['work_id']) ?>" class="hover:text-[#FBBF24]"><?= esc($karyaMitra['title']) ?></a>
                        </h2>
                        <p class="mt-1 text-xs text-stone-400">
                            <?= esc((string) ($karyaMitra['release_year'] ?? '-')) ?> &middot; <?= esc($karyaMitra['country'] ?? '-') ?> &middot; <?= esc($karyaMitra['format_or_genre'] ?: '-') ?>
                        </p>
                    </div>
                </div>

                <?php if (! empty($trekMitra)): ?>
                    <div class="divide-y divide-white/[0.06] border-t border-white/10 pt-3">
                        <?php foreach ($trekMitra as $trek): ?>
                            <?php
                            $gambarTrek = $trek['cover_image_url'] ?: ($trek['poster_url'] ?? '');
                            $punyaAudio = ! empty($trek['has_full_audio']);
                            ?>
                            <div class="baris-trek py-2.5 flex items-center justify-between gap-3" data-track-id="<?= esc((string) $trek['track_id']) ?>">
                                <div class="flex items-center gap-3 min-w-0">
                                    <?php if ($punyaAudio): ?>
                                        <button type="button"
                                            class="tombol-putar-soundtrack w-8 h-8 rounded-lg bg-[#F59E0B] hover:bg-[#FBBF24] text-[#0B0B0D] flex items-center justify-center shrink-0"
                                            data-track-id="<?= esc((string) $trek['track_id']) ?>"
                                            data-track-slug="<?= esc($trek['slug']) ?>"
                                            data-track-title="<?= esc($trek['track_title']) ?>"
                                            data-media-title="<?= esc($karyaMitra['title']) ?>"
                                            data-cover-url="<?= esc($gambarTrek) ?>"
                                            aria-label="Putar <?= esc($trek['track_title']) ?>">
                                            <svg class="w-3.5 h-3.5 ml-0.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                        </button>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <a href="<?= base_url('soundtrack/' . esc($trek['slug'])) ?>" class="judul-trek-baris text-sm font-semibold text-white hover:text-[#FBBF24] block truncate">
                                            <?= esc($trek['track_title']) ?>
                                        </a>
                                        <p class="text-xs text-stone-400 truncate">
                                            <?= esc(labelKategoriLagu($trek['usage_type'] ?? '')) ?> &middot; <?= esc($trek['artists_credits'] ?: '-') ?>
                                        </p>
                                    </div>
                                </div>
                                <span class="text-xs text-stone-400 tabular-nums shrink-0"><?= esc(formatDurasiMs($trek['duration_ms'] ?? null)) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Etalase 2 Mitra: ANITRACK & BIOSKOP -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- ANITRACK -->
        <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 sm:p-6 space-y-4">
            <div class="flex items-baseline justify-between gap-2 pb-3 border-b border-white/[0.08]">
                <div>
                    <h2 class="font-display text-lg font-bold text-[#2DD4BF]">Mitra ANITRACK (Anime)</h2>
                    <p class="text-xs text-stone-400 tabular-nums"><?= number_format($totalAnitrack, 0, ',', '.') ?> anime terhubung melalui MAL ID</p>
                </div>
                <a href="<?= base_url('karya?partner_source=ANITRACK') ?>" class="text-xs font-semibold text-stone-300 hover:text-white">Lihat semua &rarr;</a>
            </div>

            <div class="divide-y divide-white/[0.06]">
                <?php foreach ($karyaAnitrack as $item): ?>
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="<?= base_url('karya/' . (int) $item['work_id']) ?>" class="text-sm font-semibold text-white hover:text-[#FBBF24] block truncate"><?= esc($item['title']) ?></a>
                            <p class="text-[11px] text-stone-400 tabular-nums">MAL ID #<?= esc((string) $item['partner_media_id']) ?> &middot; <?= (int) ($item['total_tracks'] ?? 0) ?> trek</p>
                        </div>
                        <a href="<?= base_url('mitra?partner_source=ANITRACK&media_type=ANIME&partner_media_id=' . urlencode((string) $item['partner_media_id'])) ?>" class="px-3 py-1.5 rounded-lg bg-[#24242C] hover:bg-[#2DD4BF] text-xs font-semibold text-stone-200 hover:text-[#0B0B0D] shrink-0 transition-colors">
                            Lookup
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- BIOSKOP -->
        <section class="rounded-2xl border border-white/[0.08] bg-[#1B1B21] p-5 sm:p-6 space-y-4">
            <div class="flex items-baseline justify-between gap-2 pb-3 border-b border-white/[0.08]">
                <div>
                    <h2 class="font-display text-lg font-bold text-[#E05A33]">Mitra BIOSKOP (Film)</h2>
                    <p class="text-xs text-stone-400 tabular-nums"><?= number_format($totalBioskop, 0, ',', '.') ?> film terhubung melalui TMDB ID</p>
                </div>
                <a href="<?= base_url('karya?partner_source=BIOSKOP') ?>" class="text-xs font-semibold text-stone-300 hover:text-white">Lihat semua &rarr;</a>
            </div>

            <div class="divide-y divide-white/[0.06]">
                <?php foreach ($karyaBioskop as $item): ?>
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="<?= base_url('karya/' . (int) $item['work_id']) ?>" class="text-sm font-semibold text-white hover:text-[#FBBF24] block truncate"><?= esc($item['title']) ?></a>
                            <p class="text-[11px] text-stone-400 tabular-nums">TMDB ID #<?= esc((string) $item['partner_media_id']) ?> &middot; <?= (int) ($item['total_tracks'] ?? 0) ?> trek</p>
                        </div>
                        <a href="<?= base_url('mitra?partner_source=BIOSKOP&media_type=FILM&partner_media_id=' . urlencode((string) $item['partner_media_id'])) ?>" class="px-3 py-1.5 rounded-lg bg-[#24242C] hover:bg-[#E05A33] text-xs font-semibold text-stone-200 hover:text-white shrink-0 transition-colors">
                            Lookup
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
