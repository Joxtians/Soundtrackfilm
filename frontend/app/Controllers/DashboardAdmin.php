<?php

namespace App\Controllers;

use App\Libraries\KlienApiSoundtrack;
use CodeIgniter\HTTP\RedirectResponse;

class DashboardAdmin extends BaseController
{
    public function index()
    {
        $this->setHeaderAntiCache();

        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/admin/ringkasan');

        if ($respons['status_http'] === 401) {
            return redirect()->to('/masuk?kembali=/admin')->with('kesalahan', 'Sesi admin berakhir. Silakan masuk kembali.');
        }

        return view('admin/dashboard', [
            'judulHalaman' => 'Dashboard Administrator',
            'tabAktif'     => 'ringkasan',
            'ringkasan'    => $respons['isi']['data'] ?? [],
            'kesalahanApi' => $respons['status_http'] >= 400 ? ($respons['isi']['message'] ?? 'Gagal memuat ringkasan.') : null,
        ]);
    }

    public function soundtrack()
    {
        $this->setHeaderAntiCache();

        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $filter = [
            'page'              => max(1, (int) ($this->request->getGet('page') ?? 1)),
            'limit'             => 20,
            'q'                 => trim((string) ($this->request->getGet('q') ?? '')),
            'media_type'        => trim((string) ($this->request->getGet('media_type') ?? '')),
            'partner_source'    => trim((string) ($this->request->getGet('partner_source') ?? '')),
            'playback_provider' => trim((string) ($this->request->getGet('playback_provider') ?? '')),
        ];

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/admin/soundtracks', $filter);

        if ($respons['status_http'] === 401) {
            return redirect()->to('/masuk?kembali=/admin/soundtrack')->with('kesalahan', 'Sesi admin berakhir.');
        }

        return view('admin/soundtrack', [
            'judulHalaman' => 'Kelola Katalog Soundtrack',
            'tabAktif'     => 'soundtrack',
            'daftarLagu'   => $respons['isi']['data'] ?? [],
            'pagination'   => $respons['isi']['pagination'] ?? ['page' => 1, 'limit' => 20, 'total' => 0, 'total_pages' => 1],
            'filterAktif'  => $filter,
        ]);
    }

    public function formTambahSoundtrack()
    {
        $this->setHeaderAntiCache();

        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        return view('admin/soundtrack_form', [
            'judulHalaman' => 'Tambah Soundtrack Baru',
            'tabAktif'     => 'soundtrack',
            'modeEdit'     => false,
            'lagu'         => [
                'media_type'       => 'ANIME',
                'partner_source'   => 'ANITRACK',
                'usage_type'       => 'OPENING',
                'credit_role'      => 'VOCALIST',
                'is_audio_gated'   => true,
            ],
        ]);
    }

    public function simpanSoundtrack()
    {
        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $payload  = $this->ambilPayloadFormSoundtrack();
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimDenganToken('POST', '/admin/soundtracks', $payload);

        if ($respons['status_http'] !== 201) {
            $pesan = $respons['isi']['messages'] ?? $respons['isi']['message'] ?? 'Gagal menambahkan soundtrack.';
            if (is_array($pesan)) {
                $pesan = implode(' ', array_values($pesan));
            }
            return redirect()->back()->withInput()->with('kesalahan', (string) $pesan);
        }

        return redirect()->to('/admin/soundtrack')->with('sukses', 'Soundtrack baru berhasil ditambahkan ke katalog.');
    }

    public function formEditSoundtrack($id)
    {
        $this->setHeaderAntiCache();

        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/admin/soundtracks/' . (int) $id);

        if ($respons['status_http'] !== 200 || empty($respons['isi']['data'])) {
            return redirect()->to('/admin/soundtrack')->with('kesalahan', 'Soundtrack tidak ditemukan.');
        }

        return view('admin/soundtrack_form', [
            'judulHalaman' => 'Edit Soundtrack — ' . ($respons['isi']['data']['track_title'] ?? ''),
            'tabAktif'     => 'soundtrack',
            'modeEdit'     => true,
            'lagu'         => $respons['isi']['data'],
        ]);
    }

    public function perbaruiSoundtrack($id)
    {
        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $payload  = $this->ambilPayloadFormSoundtrack();
        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimDenganToken('PUT', '/admin/soundtracks/' . (int) $id, $payload);

        if ($respons['status_http'] !== 200) {
            $pesan = $respons['isi']['messages'] ?? $respons['isi']['message'] ?? 'Gagal memperbarui soundtrack.';
            if (is_array($pesan)) {
                $pesan = implode(' ', array_values($pesan));
            }
            return redirect()->back()->withInput()->with('kesalahan', (string) $pesan);
        }

        return redirect()->to('/admin/soundtrack')->with('sukses', 'Perubahan data soundtrack berhasil disimpan.');
    }

    public function hapusSoundtrack($id)
    {
        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimDenganToken('DELETE', '/admin/soundtracks/' . (int) $id);

        if ($respons['status_http'] !== 200) {
            $pesan = $respons['isi']['message'] ?? 'Gagal menghapus soundtrack.';
            return redirect()->to('/admin/soundtrack')->with('kesalahan', (string) $pesan);
        }

        return redirect()->to('/admin/soundtrack')->with('sukses', 'Soundtrack berhasil dihapus dari katalog.');
    }

    public function pengguna()
    {
        $this->setHeaderAntiCache();

        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $filter = [
            'page'   => max(1, (int) ($this->request->getGet('page') ?? 1)),
            'limit'  => 20,
            'q'      => trim((string) ($this->request->getGet('q') ?? '')),
            'role'   => trim((string) ($this->request->getGet('role') ?? '')),
            'status' => trim((string) ($this->request->getGet('status') ?? '')),
        ];

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/admin/pengguna', $filter);

        return view('admin/pengguna', [
            'judulHalaman'   => 'Kelola Pengguna',
            'tabAktif'       => 'pengguna',
            'daftarPengguna' => $respons['isi']['data'] ?? [],
            'pagination'     => $respons['isi']['pagination'] ?? ['page' => 1, 'limit' => 20, 'total' => 0, 'total_pages' => 1],
            'filterAktif'    => $filter,
        ]);
    }

    public function ubahStatusPengguna($id)
    {
        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $statusBaru = $this->request->getPost('is_active') === '1';
        $klienApi   = new KlienApiSoundtrack();
        $respons    = $klienApi->kirimDenganToken('PATCH', '/admin/pengguna/' . (int) $id, [
            'is_active' => $statusBaru,
        ]);

        if ($respons['status_http'] !== 200) {
            $pesan = $respons['isi']['message'] ?? 'Gagal mengubah status pengguna.';
            return redirect()->to('/admin/pengguna')->with('kesalahan', (string) $pesan);
        }

        return redirect()->to('/admin/pengguna')->with('sukses', (string) ($respons['isi']['message'] ?? 'Status pengguna diperbarui.'));
    }

    public function logPutar()
    {
        $this->setHeaderAntiCache();

        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $filter = [
            'page'       => max(1, (int) ($this->request->getGet('page') ?? 1)),
            'limit'      => 25,
            'q'          => trim((string) ($this->request->getGet('q') ?? '')),
            'media_type' => trim((string) ($this->request->getGet('media_type') ?? '')),
        ];

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/admin/log-putar', $filter);

        return view('admin/log_putar', [
            'judulHalaman' => 'Audit Log Pemutaran',
            'tabAktif'     => 'log-putar',
            'daftarLog'    => $respons['isi']['data'] ?? [],
            'pagination'   => $respons['isi']['pagination'] ?? ['page' => 1, 'limit' => 25, 'total' => 0, 'total_pages' => 1],
            'filterAktif'  => $filter,
        ]);
    }

    public function akun()
    {
        $this->setHeaderAntiCache();

        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->ambilDenganToken('/auth/me');
        $isi      = $respons['isi'] ?? [];

        if (! empty($isi['user'])) {
            $this->session->set('pengguna', $isi['user']);
        }

        return view('admin/akun', [
            'judulHalaman' => 'Akun & Keamanan Admin',
            'tabAktif'     => 'akun',
            'pengguna'     => $isi['user'] ?? ($this->session->get('pengguna') ?? []),
            'sesiAktif'    => (int) ($isi['sesi_aktif'] ?? 1),
            'totalDiputar' => (int) ($isi['total_diputar'] ?? 0),
        ]);
    }

    public function perbaruiProfilAdmin()
    {
        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $namaLengkap = trim((string) $this->request->getPost('full_name'));
        $klienApi    = new KlienApiSoundtrack();
        $respons     = $klienApi->kirimDenganToken('PUT', '/auth/profil', [
            'full_name' => $namaLengkap,
        ]);

        if ($respons['status_http'] !== 200) {
            $pesan = $respons['isi']['messages'] ?? $respons['isi']['message'] ?? 'Gagal memperbarui nama admin.';
            if (is_array($pesan)) {
                $pesan = implode(' ', array_values($pesan));
            }
            return redirect()->to('/admin/akun')->with('kesalahan', (string) $pesan);
        }

        if (! empty($respons['isi']['user'])) {
            $this->session->set('pengguna', $respons['isi']['user']);
        }

        return redirect()->to('/admin/akun')->with('sukses', 'Nama profil administrator berhasil diperbarui.');
    }

    public function gantiSandiAdmin()
    {
        if ($alihkan = $this->wajibAdmin()) {
            return $alihkan;
        }

        $sandiSaatIni    = (string) $this->request->getPost('current_password');
        $sandiBaru       = (string) $this->request->getPost('new_password');
        $konfirmasiSandi = (string) $this->request->getPost('new_password_confirm');

        if ($sandiBaru !== $konfirmasiSandi) {
            return redirect()->to('/admin/akun')->with('kesalahan', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        $klienApi = new KlienApiSoundtrack();
        $respons  = $klienApi->kirimDenganToken('PUT', '/auth/sandi', [
            'current_password'     => $sandiSaatIni,
            'new_password'         => $sandiBaru,
            'new_password_confirm' => $konfirmasiSandi,
        ]);

        if ($respons['status_http'] !== 200) {
            $pesan = $respons['isi']['messages'] ?? $respons['isi']['message'] ?? 'Gagal mengganti kata sandi admin.';
            if (is_array($pesan)) {
                $pesan = implode(' ', array_values($pesan));
            }
            return redirect()->to('/admin/akun')->with('kesalahan', (string) $pesan);
        }

        return redirect()->to('/admin/akun')->with('sukses', 'Kata sandi administrator berhasil diperbarui. Sesi perangkat lain telah dicabut.');
    }

    /**
     * Memastikan pengguna sudah login dan memiliki peran ADMIN tunggal.
     */
    private function wajibAdmin(): ?RedirectResponse
    {
        if (! $this->session->get('access_token')) {
            return redirect()->to('/masuk?kembali=/' . ltrim((string) uri_string(), '/'))
                ->with('kesalahan', 'Silakan masuk sebagai administrator terlebih dahulu.');
        }

        $pengguna = $this->session->get('pengguna') ?? [];
        if (strtoupper(trim((string) ($pengguna['role'] ?? ''))) !== 'ADMIN') {
            return redirect()->to('/dashboard')
                ->with('kesalahan', 'Akses ditolak. Halaman ini khusus administrator BelakangLayar.');
        }

        return null;
    }

    private function ambilPayloadFormSoundtrack(): array
    {
        return [
            'track_title'      => trim((string) $this->request->getPost('track_title')),
            'media_title'      => trim((string) $this->request->getPost('media_title')),
            'media_type'       => trim((string) $this->request->getPost('media_type')),
            'partner_source'   => trim((string) $this->request->getPost('partner_source')),
            'partner_media_id' => trim((string) $this->request->getPost('partner_media_id')),
            'usage_type'       => trim((string) $this->request->getPost('usage_type')),
            'release_year'     => trim((string) $this->request->getPost('release_year')),
            'sequence_number'  => trim((string) $this->request->getPost('sequence_number')),
            'duration_ms'      => trim((string) $this->request->getPost('duration_ms')),
            'album_name'       => trim((string) $this->request->getPost('album_name')),
            'artist_name'      => trim((string) $this->request->getPost('artist_name')),
            'credit_role'      => trim((string) $this->request->getPost('credit_role')),
            'youtube_video_id' => trim((string) $this->request->getPost('youtube_video_id')),
            'audio_url'        => trim((string) $this->request->getPost('audio_url')),
            'cover_image_url'  => trim((string) $this->request->getPost('cover_image_url')),
            'poster_url'       => trim((string) $this->request->getPost('poster_url')),
            'description'      => trim((string) $this->request->getPost('description')),
            'episode_context'  => trim((string) $this->request->getPost('episode_context')),
            'scene_timestamp'  => trim((string) $this->request->getPost('scene_timestamp')),
            'scene_context'    => trim((string) $this->request->getPost('scene_context')),
            'is_audio_gated'   => $this->request->getPost('is_audio_gated') === '1',
        ];
    }
}
