<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?= view('admin/_nav', ['judulHalaman' => $judulHalaman, 'tabAktif' => $tabAktif]) ?>

<?php
$aksiForm = ! empty($modeEdit)
    ? base_url('admin/soundtrack/perbarui/' . (int) ($lagu['track_id'] ?? 0))
    : base_url('admin/soundtrack/simpan');

$daftarKategori = ['OPENING', 'ENDING', 'BGM', 'INSERT_SONG', 'THEME_SONG', 'SCORE_COMPOSER', 'OST_TRACK', 'OST_ALBUM'];
$daftarPeran    = ['VOCALIST', 'COMPOSER', 'PERFORMER', 'ARRANGER', 'LYRICIST', 'MUSIC_DIRECTOR'];
$ytAwal         = trim((string) (old('youtube_video_id') ?? ($lagu['youtube_video_id'] ?? '')));
?>

<div class="px-4 sm:px-8 py-6 max-w-6xl">
    <form method="post" action="<?= $aksiForm ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start" data-tanpa-pjax="true">
        <!-- KOLOM KIRI: METADATA KARYA, LAGU & ARTIS -->
        <section class="lg:col-span-7 rounded-2xl border border-white/[0.08] bg-[#14141A] p-5 sm:p-6 space-y-4">
            <h2 class="font-display text-lg font-bold text-white">Metadata Lagu &amp; Koneksi Mitra</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="f-track-title" class="block text-xs font-semibold text-stone-300 mb-1">Judul Soundtrack *</label>
                    <input id="f-track-title" type="text" name="track_title" value="<?= esc(old('track_title') ?? ($lagu['track_title'] ?? '')) ?>" required class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                </div>
                <div>
                    <label for="f-usage" class="block text-xs font-semibold text-stone-300 mb-1">Kategori *</label>
                    <select id="f-usage" name="usage_type" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                        <?php $katPilih = strtoupper((string) (old('usage_type') ?? ($lagu['usage_type'] ?? 'OST_TRACK'))); ?>
                        <?php foreach ($daftarKategori as $kat): ?>
                            <option value="<?= $kat ?>" <?= $katPilih === $kat ? 'selected' : '' ?>><?= esc(labelKategoriLagu($kat)) ?> (<?= $kat ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="f-media-type" class="block text-xs font-semibold text-stone-300 mb-1">Tipe Media *</label>
                    <?php $mediaPilih = strtoupper((string) (old('media_type') ?? ($lagu['media_type'] ?? 'ANIME'))); ?>
                    <select id="f-media-type" name="media_type" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                        <option value="ANIME" <?= $mediaPilih === 'ANIME' ? 'selected' : '' ?>>ANIME</option>
                        <option value="FILM" <?= $mediaPilih === 'FILM' ? 'selected' : '' ?>>FILM</option>
                    </select>
                </div>
                <div>
                    <label for="f-partner-src" class="block text-xs font-semibold text-stone-300 mb-1">Sumber Mitra *</label>
                    <?php $srcPilih = strtoupper((string) (old('partner_source') ?? ($lagu['partner_source'] ?? 'ANITRACK'))); ?>
                    <select id="f-partner-src" name="partner_source" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                        <option value="ANITRACK" <?= $srcPilih === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK (MAL ID)</option>
                        <option value="BIOSKOP" <?= $srcPilih === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP (NontonYuk ID)</option>
                    </select>
                </div>
                <div>
                    <label for="f-partner-id" class="block text-xs font-semibold text-stone-300 mb-1">ID Mitra *</label>
                    <input id="f-partner-id" type="text" name="partner_media_id" value="<?= esc(old('partner_media_id') ?? ($lagu['partner_media_id'] ?? '')) ?>" required placeholder="contoh: 16498 atau 1" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white tabular-nums focus:outline-none focus:border-[#F59E0B]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="f-media-title" class="block text-xs font-semibold text-stone-300 mb-1">Judul Anime / Film *</label>
                    <input id="f-media-title" type="text" name="media_title" value="<?= esc(old('media_title') ?? ($lagu['media_title'] ?? '')) ?>" required class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                </div>
                <div>
                    <label for="f-year" class="block text-xs font-semibold text-stone-300 mb-1">Tahun Rilis</label>
                    <input id="f-year" type="number" name="release_year" value="<?= esc((string) (old('release_year') ?? ($lagu['release_year'] ?? ''))) ?>" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white tabular-nums focus:outline-none focus:border-[#F59E0B]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="f-artist" class="block text-xs font-semibold text-stone-300 mb-1">Nama Artis / Komponis Utama</label>
                    <input id="f-artist" type="text" name="artist_name" value="<?= esc(old('artist_name') ?? ($lagu['artist_name'] ?? '')) ?>" placeholder="contoh: Hans Zimmer / Linked Horizon" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                </div>
                <div>
                    <label for="f-role" class="block text-xs font-semibold text-stone-300 mb-1">Peran Kredit</label>
                    <?php $peranPilih = strtoupper((string) (old('credit_role') ?? ($lagu['credit_role'] ?? 'PERFORMER'))); ?>
                    <select id="f-role" name="credit_role" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                        <?php foreach ($daftarPeran as $pr): ?>
                            <option value="<?= $pr ?>" <?= $peranPilih === $pr ? 'selected' : '' ?>><?= esc(labelPeranArtis($pr)) ?> (<?= $pr ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="f-album" class="block text-xs font-semibold text-stone-300 mb-1">Nama Album</label>
                    <input id="f-album" type="text" name="album_name" value="<?= esc(old('album_name') ?? ($lagu['album_name'] ?? '')) ?>" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]">
                </div>
                <div>
                    <label for="f-durasi" class="block text-xs font-semibold text-stone-300 mb-1">Durasi (ms)</label>
                    <input id="f-durasi" type="number" name="duration_ms" value="<?= esc((string) (old('duration_ms') ?? ($lagu['duration_ms'] ?? ''))) ?>" placeholder="contoh: 262000" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white tabular-nums focus:outline-none focus:border-[#F59E0B]">
                </div>
            </div>

            <div>
                <label for="f-desc" class="block text-xs font-semibold text-stone-300 mb-1">Deskripsi Lagu (Bahasa Indonesia)</label>
                <textarea id="f-desc" name="description" rows="3" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-[#F59E0B]"><?= esc(old('description') ?? ($lagu['description'] ?? '')) ?></textarea>
            </div>
        </section>

        <!-- KOLOM KANAN: KONFIGURASI SUMBER PEMUTAR YOUTUBE & SAMPUL -->
        <aside class="lg:col-span-5 rounded-2xl border border-white/[0.08] bg-[#14141A] p-5 sm:p-6 space-y-4">
            <h2 class="font-display text-lg font-bold text-white">Sumber Audio &amp; YouTube</h2>
            <p class="text-xs text-stone-400">Masukkan ID video YouTube (11 karakter dari <code class="text-stone-300">?v=XXXXXXXXXXX</code>) agar pengguna dapat memutar lagu dalam durasi penuh.</p>

            <div>
                <label for="f-yt-id" class="block text-xs font-semibold text-stone-300 mb-1">YouTube Video ID (11 karakter)</label>
                <input id="f-yt-id" type="text" name="youtube_video_id" data-preview-yt="img-preview-yt-admin" value="<?= esc($ytAwal) ?>" maxlength="20" placeholder="contoh: igtwOdqboT0" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs sm:text-sm font-mono text-[#2DD4BF] focus:outline-none focus:border-[#2DD4BF]">
            </div>

            <div class="rounded-xl border border-white/[0.08] bg-[#09090B] overflow-hidden aspect-video flex items-center justify-center">
                <img id="img-preview-yt-admin"
                     src="<?= strlen($ytAwal) === 11 ? 'https://i.ytimg.com/vi/' . esc($ytAwal) . '/hqdefault.jpg' : '' ?>"
                     alt="Pratinjau Thumbnail YouTube"
                     class="w-full h-full object-cover <?= strlen($ytAwal) === 11 ? '' : 'hidden' ?>">
                <span id="teks-kosong-yt-admin" class="text-xs text-stone-500 <?= strlen($ytAwal) === 11 ? 'hidden' : '' ?>">Pratinjau thumbnail YouTube muncul saat ID 11 karakter diisi</span>
            </div>

            <div>
                <label for="f-audio-url" class="block text-xs font-semibold text-stone-300 mb-1">URL Audio Cadangan (Opsional)</label>
                <input id="f-audio-url" type="url" name="audio_url" value="<?= esc(old('audio_url') ?? ($lagu['audio_url'] ?? '')) ?>" placeholder="https://..." class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
            </div>

            <div>
                <label for="f-cover-url" class="block text-xs font-semibold text-stone-300 mb-1">URL Sampul Lagu (Opsional)</label>
                <input id="f-cover-url" type="url" name="cover_image_url" value="<?= esc(old('cover_image_url') ?? ($lagu['cover_image_url'] ?? '')) ?>" placeholder="https://..." class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3.5 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
            </div>

            <label class="flex items-center gap-2.5 text-xs text-stone-200 cursor-pointer pt-1">
                <input type="checkbox" name="is_audio_gated" value="1" <?= ! empty($lagu['is_audio_gated']) ? 'checked' : '' ?> class="rounded border-white/30 bg-[#09090B] text-[#F59E0B] focus:ring-[#F59E0B]">
                <span>Kunci pemutar audio untuk tamu (wajib login akun)</span>
            </label>

            <div class="pt-3 border-t border-white/[0.08] flex flex-col sm:flex-row gap-2.5">
                <button type="submit" class="flex-1 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] px-5 py-2.5 text-xs sm:text-sm font-bold text-[#09090B] transition-colors">
                    <?= ! empty($modeEdit) ? 'Simpan Perubahan' : 'Tambahkan ke Katalog' ?>
                </button>
                <a href="<?= base_url('admin/soundtrack') ?>" class="text-center rounded-xl border border-white/15 hover:border-white/40 px-4 py-2.5 text-xs sm:text-sm font-semibold text-stone-300 hover:text-white transition-colors">
                    Batal
                </a>
            </div>
        </aside>
    </form>
</div>
<?= $this->endSection() ?>
