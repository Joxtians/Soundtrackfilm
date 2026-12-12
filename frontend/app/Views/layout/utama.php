<?php
$sesiAktif     = session();
$penggunaLogin = $sesiAktif->get('pengguna');
$sudahLogin    = ! empty($sesiAktif->get('access_token')) && is_array($penggunaLogin);
$pathSekarang  = '/' . ltrim((string) uri_string(), '/');
$queryString   = $_SERVER['QUERY_STRING'] ?? '';
$urlKembali    = $pathSekarang . ($queryString !== '' ? '?' . $queryString : '');
$pesanSukses   = $sesiAktif->getFlashdata('sukses');
$pesanError    = $sesiAktif->getFlashdata('kesalahan');
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($judulHalaman ?? 'Katalog Soundtrack') ?> — Arsip Nada Layar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Fraunces', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        alabaster: '#FAF8F5',
                        pine: {
                            800: '#21523E',
                            900: '#1B4332',
                            950: '#122D21',
                        },
                        terracotta: {
                            600: '#D94E14',
                            700: '#C2410C',
                        },
                    },
                },
            },
        };
    </script>
</head>
<body class="min-h-screen bg-[#FAF8F5] text-stone-900 font-sans antialiased overflow-x-hidden flex flex-col">

    <!-- Navigasi Utama -->
    <header class="sticky top-0 z-40 border-b border-stone-200/80 bg-[#FAF8F5]/95 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8 min-w-0">
                <a href="<?= base_url('/') ?>" class="flex items-center gap-2.5 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4332] rounded-lg px-1 py-0.5">
                    <span class="w-9 h-9 rounded-xl bg-[#1B4332] text-[#FAF8F5] flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <circle cx="12" cy="12" r="2.5" />
                            <path d="M12 3v3" />
                        </svg>
                    </span>
                    <div class="leading-tight truncate">
                        <span class="font-display font-semibold text-lg tracking-tight text-stone-900 block">Arsip Nada Layar</span>
                        <span class="text-[11px] uppercase tracking-wider text-stone-500 hidden sm:block">Katalog Soundtrack Film &amp; Anime</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium" aria-label="Navigasi utama">
                    <a href="<?= base_url('/') ?>" class="px-3 py-2 rounded-lg transition-colors <?= $pathSekarang === '/' ? 'bg-stone-200/70 text-stone-900' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-200/40' ?>">
                        Katalog Soundtrack
                    </a>
                    <a href="<?= base_url('karya') ?>" class="px-3 py-2 rounded-lg transition-colors <?= str_starts_with($pathSekarang, '/karya') ? 'bg-stone-200/70 text-stone-900' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-200/40' ?>">
                        Film &amp; Anime
                    </a>
                    <a href="<?= base_url('artis') ?>" class="px-3 py-2 rounded-lg transition-colors <?= str_starts_with($pathSekarang, '/artis') ? 'bg-stone-200/70 text-stone-900' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-200/40' ?>">
                        Artis &amp; Komposer
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <?php if ($sudahLogin): ?>
                    <a href="<?= base_url('profil') ?>" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-stone-300 bg-white text-sm font-medium text-stone-800 hover:bg-stone-100 transition-colors focus-visible:ring-2 focus-visible:ring-[#1B4332]">
                        <span class="w-6 h-6 rounded-full bg-[#1B4332] text-white text-xs font-semibold flex items-center justify-center">
                            <?= esc(ambilInisialNama($penggunaLogin['full_name'] ?? $penggunaLogin['username'] ?? 'U')) ?>
                        </span>
                        <span class="hidden sm:inline max-w-[120px] truncate"><?= esc($penggunaLogin['username'] ?? 'Profil') ?></span>
                    </a>
                    <form method="post" action="<?= base_url('keluar') ?>" class="inline">
                        <button type="submit" class="px-3 py-2 rounded-lg text-sm font-medium text-stone-700 hover:text-stone-900 hover:bg-stone-200/60 transition-colors">
                            Keluar
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?= base_url('masuk?kembali=' . urlencode($urlKembali)) ?>" class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-sm font-medium text-stone-800 hover:bg-stone-100 transition-colors">
                        Masuk
                    </a>
                    <a href="<?= base_url('daftar?kembali=' . urlencode($urlKembali)) ?>" class="px-3.5 py-2 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21] transition-colors">
                        Daftar
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Navigasi Sekunder Mobile -->
        <div class="md:hidden border-t border-stone-200/70 px-4 py-2 flex items-center gap-2 overflow-x-auto text-xs font-medium">
            <a href="<?= base_url('/') ?>" class="px-3 py-1.5 rounded-lg whitespace-nowrap <?= $pathSekarang === '/' ? 'bg-[#1B4332] text-white' : 'bg-white border border-stone-200 text-stone-700' ?>">Soundtrack</a>
            <a href="<?= base_url('karya') ?>" class="px-3 py-1.5 rounded-lg whitespace-nowrap <?= str_starts_with($pathSekarang, '/karya') ? 'bg-[#1B4332] text-white' : 'bg-white border border-stone-200 text-stone-700' ?>">Film &amp; Anime</a>
            <a href="<?= base_url('artis') ?>" class="px-3 py-1.5 rounded-lg whitespace-nowrap <?= str_starts_with($pathSekarang, '/artis') ? 'bg-[#1B4332] text-white' : 'bg-white border border-stone-200 text-stone-700' ?>">Artis &amp; Komposer</a>
        </div>
    </header>

    <!-- Notifikasi Flash -->
    <?php if ($pesanSukses || $pesanError): ?>
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <?php if ($pesanSukses): ?>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 flex items-center justify-between gap-3">
                    <span><?= esc($pesanSukses) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($pesanError): ?>
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 flex items-center justify-between gap-3">
                    <span><?= esc($pesanError) ?></span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Konten Utama -->
    <main class="flex-1 pb-28">
        <?= $this->renderSection('konten') ?>
    </main>

    <!-- Footer -->
    <footer class="border-t border-stone-200/80 bg-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-stone-500">
            <div>
                <p class="font-display text-sm font-semibold text-stone-800">Arsip Nada Layar</p>
                <p class="mt-0.5">Katalog soundtrack film, anime, BGM, kredit komposer, dan kemunculan adegan berbasis PostgreSQL (<code class="text-stone-700">db_soundtrack</code>).</p>
            </div>
            <div class="flex items-center gap-4 tabular-nums">
                <span>Arsitektur 2 Aplikasi CI4</span>
                <span>Partner: ANITRACK &amp; BIOSKOP</span>
            </div>
        </div>
    </footer>

    <!-- Pemutar Audio Sticky (Aktif saat pengguna memutar trek) -->
    <div id="bilah-pemutar-audio" class="hidden fixed bottom-0 inset-x-0 z-50 border-t border-stone-300 bg-white/95 backdrop-blur-md shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-3 min-w-0 sm:w-72">
                <img id="pemutar-sampul" src="" alt="Sampul lagu" class="w-11 h-11 rounded-lg object-cover bg-stone-200 shrink-0 hidden">
                <div class="min-w-0">
                    <p id="pemutar-judul" class="text-sm font-semibold text-stone-900 truncate">Memuat lagu...</p>
                    <p id="pemutar-karya" class="text-xs text-stone-500 truncate"></p>
                </div>
            </div>

            <div class="flex-1 flex items-center gap-3">
                <audio id="elemen-audio-utama" controls class="w-full h-9" preload="none"></audio>
                <button type="button" id="tombol-tutup-pemutar" class="p-2 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-100 shrink-0" aria-label="Tutup pemutar audio">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Wajib Login untuk Gated Audio Player -->
    <div id="modal-wajib-login" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/60 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="judul-modal-login">
        <div class="w-full max-w-md rounded-2xl border border-stone-200 bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-[#C2410C] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </div>
                <button type="button" id="tombol-tutup-modal-login" class="p-1.5 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-100" aria-label="Tutup dialog">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <h2 id="judul-modal-login" class="mt-4 font-display text-xl font-semibold text-stone-900">Masuk untuk Memutar Audio</h2>
            <p class="mt-2 text-sm text-stone-600 leading-relaxed">
                Katalog, profil artis, dan konteks adegan dapat dilihat bebas oleh pengunjung. Untuk mendengarkan pratinjau audio soundtrack (<span id="nama-lagu-terkunci" class="font-medium text-stone-900"></span>), silakan masuk ke akun Anda terlebih dahulu.
            </p>

            <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <a id="tautan-modal-masuk" href="<?= base_url('masuk?kembali=' . urlencode($urlKembali)) ?>" class="flex-1 text-center px-4 py-2.5 rounded-lg bg-[#1B4332] text-white text-sm font-medium hover:bg-[#122D21] transition-colors">
                    Masuk ke Akun
                </a>
                <a id="tautan-modal-daftar" href="<?= base_url('daftar?kembali=' . urlencode($urlKembali)) ?>" class="flex-1 text-center px-4 py-2.5 rounded-lg border border-stone-300 bg-white text-stone-800 text-sm font-medium hover:bg-stone-100 transition-colors">
                    Daftar Baru
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const statusSudahLogin = <?= $sudahLogin ? 'true' : 'false' ?>;
            const urlDasarPutar    = '<?= rtrim(base_url('putar-audio'), '/') ?>';
            const urlDasarMasuk    = '<?= base_url('masuk') ?>';
            const urlDasarDaftar   = '<?= base_url('daftar') ?>';

            const bilahPemutar     = document.getElementById('bilah-pemutar-audio');
            const elemenAudio      = document.getElementById('elemen-audio-utama');
            const pemutarJudul     = document.getElementById('pemutar-judul');
            const pemutarKarya     = document.getElementById('pemutar-karya');
            const pemutarSampul    = document.getElementById('pemutar-sampul');
            const tombolTutupBar   = document.getElementById('tombol-tutup-pemutar');

            const modalLogin       = document.getElementById('modal-wajib-login');
            const namaLaguTerkunci = document.getElementById('nama-lagu-terkunci');
            const tautanModalMasuk = document.getElementById('tautan-modal-masuk');
            const tautanModalDaftar= document.getElementById('tautan-modal-daftar');
            const tombolTutupModal = document.getElementById('tombol-tutup-modal-login');

            function bukaModalWajibLogin(judulLagu) {
                const pathSaatIni = window.location.pathname + window.location.search;
                namaLaguTerkunci.textContent = judulLagu || 'trek ini';
                tautanModalMasuk.href  = urlDasarMasuk + '?kembali=' + encodeURIComponent(pathSaatIni);
                tautanModalDaftar.href = urlDasarDaftar + '?kembali=' + encodeURIComponent(pathSaatIni);
                modalLogin.classList.remove('hidden');
            }

            if (tombolTutupModal) {
                tombolTutupModal.addEventListener('click', function () {
                    modalLogin.classList.add('hidden');
                });
            }

            if (modalLogin) {
                modalLogin.addEventListener('click', function (e) {
                    if (e.target === modalLogin) {
                        modalLogin.classList.add('hidden');
                    }
                });
            }

            if (tombolTutupBar) {
                tombolTutupBar.addEventListener('click', function () {
                    elemenAudio.pause();
                    elemenAudio.removeAttribute('src');
                    bilahPemutar.classList.add('hidden');
                });
            }

            async function putarSoundtrack(tombol) {
                const trackId    = tombol.getAttribute('data-track-id');
                const judulLagu  = tombol.getAttribute('data-track-title') || 'Soundtrack';
                const judulKarya = tombol.getAttribute('data-media-title') || '';
                const urlSampul  = tombol.getAttribute('data-cover-url') || '';

                if (!statusSudahLogin) {
                    bukaModalWajibLogin(judulLagu);
                    return;
                }

                const teksAwal = tombol.innerHTML;
                tombol.disabled = true;
                tombol.classList.add('opacity-70');

                try {
                    const respons = await fetch(urlDasarPutar + '/' + encodeURIComponent(trackId), {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (respons.status === 401) {
                        bukaModalWajibLogin(judulLagu);
                        return;
                    }

                    const hasil = await respons.json();
                    if (!respons.ok || !hasil.data || !hasil.data.audio_url) {
                        alert(hasil.message || 'Audio soundtrack tidak tersedia.');
                        return;
                    }

                    pemutarJudul.textContent = hasil.data.track_title || judulLagu;
                    pemutarKarya.textContent = judulKarya;

                    if (urlSampul !== '') {
                        pemutarSampul.src = urlSampul;
                        pemutarSampul.classList.remove('hidden');
                    } else {
                        pemutarSampul.classList.add('hidden');
                    }

                    elemenAudio.src = hasil.data.audio_url;
                    bilahPemutar.classList.remove('hidden');
                    await elemenAudio.play();

                    // Perbarui ringkasan status pemutaran jika tersedia di halaman detail
                    const infoStatusAudio = document.getElementById('status-pemutaran-detail');
                    if (infoStatusAudio) {
                        infoStatusAudio.textContent = 'Sedang diputar — tercatat ke riwayat putar akun Anda.';
                    }
                } catch (err) {
                    alert('Gagal memutar audio. Periksa koneksi server API.');
                } finally {
                    tombol.disabled = false;
                    tombol.classList.remove('opacity-70');
                    tombol.innerHTML = teksAwal;
                }
            }

            document.addEventListener('click', function (e) {
                const tombol = e.target.closest('.tombol-putar-soundtrack');
                if (tombol) {
                    e.preventDefault();
                    putarSoundtrack(tombol);
                }
            });
        })();
    </script>
</body>
</html>
