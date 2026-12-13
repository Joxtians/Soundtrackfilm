<?= $this->extend('layout/utama') ?>

<?= $this->section('konten') ?>
<?= view('admin/_nav', ['judulHalaman' => $judulHalaman, 'tabAktif' => $tabAktif]) ?>

<?php
$halamanAktif = (int) ($pagination['page'] ?? 1);
$totalHalaman = max(1, (int) ($pagination['total_pages'] ?? 1));
$totalData    = (int) ($pagination['total'] ?? 0);
?>

<div class="px-4 sm:px-8 py-6 space-y-5">
    <!-- FORM FILTER ADMIN SOUNDTRACK -->
    <form method="get" action="<?= base_url('admin/soundtrack') ?>" class="rounded-2xl border border-white/[0.08] bg-[#14141A] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-4">
            <label for="adm-q" class="block text-[11px] font-semibold text-stone-400 mb-1">Cari Lagu / Karya / Artis</label>
            <input id="adm-q" type="text" name="q" value="<?= esc($filterAktif['q'] ?? '') ?>" placeholder="Kata kunci..." class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
        </div>

        <div class="lg:col-span-2">
            <label for="adm-media" class="block text-[11px] font-semibold text-stone-400 mb-1">Tipe Media</label>
            <select id="adm-media" name="media_type" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                <option value="">Semua Media</option>
                <option value="ANIME" <?= ($filterAktif['media_type'] ?? '') === 'ANIME' ? 'selected' : '' ?>>ANIME</option>
                <option value="FILM" <?= ($filterAktif['media_type'] ?? '') === 'FILM' ? 'selected' : '' ?>>FILM</option>
            </select>
        </div>

        <div class="lg:col-span-2">
            <label for="adm-partner" class="block text-[11px] font-semibold text-stone-400 mb-1">Sumber Mitra</label>
            <select id="adm-partner" name="partner_source" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                <option value="">Semua Mitra</option>
                <option value="ANITRACK" <?= ($filterAktif['partner_source'] ?? '') === 'ANITRACK' ? 'selected' : '' ?>>ANITRACK</option>
                <option value="BIOSKOP" <?= ($filterAktif['partner_source'] ?? '') === 'BIOSKOP' ? 'selected' : '' ?>>BIOSKOP</option>
            </select>
        </div>

        <div class="lg:col-span-2">
            <label for="adm-provider" class="block text-[11px] font-semibold text-stone-400 mb-1">Status Audio</label>
            <select id="adm-provider" name="playback_provider" class="w-full rounded-xl border border-white/15 bg-[#09090B] px-3 py-2 text-xs text-white focus:outline-none focus:border-[#F59E0B]">
                <option value="">Semua Status</option>
                <option value="YOUTUBE" <?= ($filterAktif['playback_provider'] ?? '') === 'YOUTUBE' ? 'selected' : '' ?>>YouTube Penuh</option>
                <option value="ITUNES_PREVIEW" <?= ($filterAktif['playback_provider'] ?? '') === 'ITUNES_PREVIEW' ? 'selected' : '' ?>>Pratinjau iTunes</option>
                <option value="NONE" <?= ($filterAktif['playback_provider'] ?? '') === 'NONE' ? 'selected' : '' ?>>Belum Ada Audio</option>
            </select>
        </div>

        <div class="lg:col-span-2 flex items-center gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] px-3 py-2 text-xs font-bold text-[#09090B] transition-colors">
                Terapkan
            </button>
            <a href="<?= base_url('admin/soundtrack') ?>" class="px-3 py-2 rounded-xl border border-white/15 text-xs font-semibold text-stone-300 hover:text-white">
                Reset
            </a>
        </div>
    </form>

    <div class="flex items-center justify-between text-xs text-stone-400 tabular-nums">
        <span>Menampilkan <strong class="text-white"><?= count($daftarLagu) ?></strong> dari <strong class="text-white"><?= number_format($totalData, 0, ',', '.') ?></strong> soundtrack</span>
        <span>Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
    </div>

    <!-- TABEL KELOLA SOUNDTRACK -->
    <div class="rounded-2xl border border-white/[0.08] bg-[#14141A] overflow-x-auto">
        <table class="w-full text-left text-xs min-w-[780px]">
            <thead class="border-b border-white/[0.08] text-[11px] uppercase tracking-wider text-stone-400">
                <tr>
                    <th class="py-3 px-4">Soundtrack &amp; Artis</th>
                    <th class="py-3 px-3">Karya Mitra</th>
                    <th class="py-3 px-3">Kategori</th>
                    <th class="py-3 px-3">Sumber Putar</th>
                    <th class="py-3 px-3 text-right">Durasi</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06]">
                <?php if (empty($daftarLagu)): ?>
                    <tr>
                        <td colspan="6" class="py-10 text-center text-stone-400">Tidak ada soundtrack yang sesuai dengan filter ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarLagu as $lagu): ?>
                        <?php
                        $sampul = $lagu['cover_image_url'] ?: ($lagu['poster_url'] ?? '');
                        $punyaYt = ! empty($lagu['youtube_video_id']);
                        $punyaUrl = ! empty($lagu['audio_url']);
                        $isFilm = strtoupper((string) ($lagu['media_type'] ?? '')) === 'FILM';
                        ?>
                        <tr class="baris-trek hover:bg-white/[0.03] transition-colors" data-track-id="<?= esc((string) $lagu['track_id']) ?>">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg bg-[#09090B] overflow-hidden shrink-0 border border-white/[0.08]">
                                        <?php if ($sampul !== ''): ?>
                                            <img src="<?= esc($sampul) ?>" alt="<?= esc($lagu['track_title']) ?>" loading="lazy" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="judul-trek-baris font-semibold text-white truncate max-w-[240px]"><?= esc($lagu['track_title']) ?></p>
                                        <p class="text-[11px] text-stone-400 truncate max-w-[240px]"><?= esc($lagu['artis_nama'] ?: 'Tanpa kredit artis') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <p class="font-medium text-stone-200 truncate max-w-[200px]"><?= esc($lagu['media_title']) ?></p>
                                <p class="text-[11px] tabular-nums">
                                    <span class="<?= $isFilm ? 'text-[#E05A33]' : 'text-[#2DD4BF]' ?> font-bold"><?= esc($lagu['partner_source'] ?? '-') ?></span>
                                    <span class="text-stone-500">#<?= esc((string) ($lagu['partner_media_id'] ?? '-')) ?></span>
                                </p>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded bg-white/[0.06] text-stone-200 font-semibold"><?= esc($lagu['usage_type'] ?? '-') ?></span>
                            </td>
                            <td class="py-3 px-3">
                                <?php if ($punyaYt): ?>
                                    <span class="px-2 py-0.5 rounded bg-[#2DD4BF]/15 text-[#2DD4BF] font-semibold">YouTube Full</span>
                                    <p class="mt-0.5 text-[10px] text-stone-500 font-mono"><?= esc($lagu['youtube_video_id']) ?></p>
                                <?php elseif ($punyaUrl): ?>
                                    <span class="px-2 py-0.5 rounded bg-[#F59E0B]/15 text-[#FBBF24] font-semibold">Pratinjau</span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 rounded bg-white/[0.05] text-stone-400 font-semibold">Metadata</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-3 text-right text-stone-300 tabular-nums">
                                <?= esc(formatDurasiMs($lagu['duration_ms'] ?? null)) ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <?php if ($punyaYt || $punyaUrl): ?>
                                        <button type="button"
                                            class="tombol-putar-soundtrack px-2.5 py-1.5 rounded-lg bg-[#F59E0B]/15 hover:bg-[#F59E0B] text-[#FBBF24] hover:text-[#09090B] font-semibold transition-colors"
                                            data-track-id="<?= esc((string) $lagu['track_id']) ?>"
                                            data-track-slug="<?= esc($lagu['slug']) ?>"
                                            data-track-title="<?= esc($lagu['track_title']) ?>"
                                            data-media-title="<?= esc($lagu['media_title']) ?>"
                                            data-cover-url="<?= esc($sampul) ?>">
                                            Putar
                                        </button>
                                    <?php endif; ?>
                                    <a href="<?= base_url('admin/soundtrack/edit/' . (int) $lagu['track_id']) ?>" class="px-2.5 py-1.5 rounded-lg border border-white/15 hover:border-white/40 text-stone-200 hover:text-white font-semibold transition-colors">
                                        Edit
                                    </a>
                                    <form method="post" action="<?= base_url('admin/soundtrack/hapus/' . (int) $lagu['track_id']) ?>" class="inline" data-tanpa-pjax="true" onsubmit="return confirm('Hapus soundtrack <?= esc(addslashes($lagu['track_title'])) ?>?');">
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-[#E05A33]/35 hover:bg-[#E05A33]/20 text-[#FDBA74] font-semibold transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalHalaman > 1): ?>
        <?php
        $queryDasar = array_filter([
            'q'                 => $filterAktif['q'] ?? '',
            'media_type'        => $filterAktif['media_type'] ?? '',
            'partner_source'    => $filterAktif['partner_source'] ?? '',
            'playback_provider' => $filterAktif['playback_provider'] ?? '',
        ], static fn ($v) => $v !== '');
        ?>
        <nav class="flex items-center justify-between text-xs pt-2" aria-label="Navigasi halaman soundtrack admin">
            <span class="text-stone-400 tabular-nums">Halaman <?= $halamanAktif ?> / <?= $totalHalaman ?></span>
            <div class="flex items-center gap-2">
                <?php if ($halamanAktif > 1): ?>
                    <a href="<?= base_url('admin/soundtrack?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif - 1]))) ?>" class="px-4 py-2 rounded-xl border border-white/15 text-white hover:border-white/40">Sebelumnya</a>
                <?php endif; ?>
                <?php if ($halamanAktif < $totalHalaman): ?>
                    <a href="<?= base_url('admin/soundtrack?' . http_build_query(array_merge($queryDasar, ['page' => $halamanAktif + 1]))) ?>" class="px-4 py-2 rounded-xl bg-[#F59E0B] text-[#09090B] font-bold hover:bg-[#FBBF24]">Berikutnya</a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
