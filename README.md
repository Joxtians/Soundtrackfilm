# BelakangLayar — Katalog Soundtrack Film & Anime (`db_soundtrack`)

Proyek **BelakangLayar** terdiri dari **dua aplikasi CodeIgniter 4 terpisah**:
1. **`backend/`** (port `8080`): Server REST API berbahasa PHP/CodeIgniter 4 yang terhubung ke PostgreSQL 16 (`db_soundtrack`).
2. **`frontend/`** (port `8081`): Aplikasi web **BelakangLayar** berbasis CodeIgniter 4 yang mengonsumsi Backend REST API melalui HTTP (`KlienApiSoundtrack`) dengan *Cinema Audio Player*, antrean putar, halaman integrasi mitra (`/mitra`), dan *Gated Audio Player*.

---

## 1. Konfigurasi Environment (`.env`)

Seluruh kredensial database dan rahasia token dibaca dari `.env` (jangan pernah di-hardcode di kode):

### `backend/.env`
Salin dari `backend/.env.example` dan sesuaikan nilainya:
```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''

database.default.hostname = localhost
database.default.database = db_soundtrack
database.default.username = postgres
database.default.password = <password_postgres>
database.default.DBDriver = Postgre
database.default.port = 5432
database.default.schema = public
database.default.charset = utf8

AUTH_TOKEN_SECRET = <string_acak_minimal_32_karakter>
AUTH_ACCESS_TTL = 3600
AUTH_REFRESH_TTL = 604800
CORS_ALLOWED_ORIGINS = 'http://localhost:8081,http://127.0.0.1:8081'
```

### `frontend/.env`
Salin dari `frontend/.env.example`:
```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8081/'
app.indexPage = ''
API_BASE_URL = 'http://localhost:8080/api'
```

---

## 2. Deploy Database ke VM Baru (Migrations & Seeds)

Jika Anda men-deploy proyek ke VM baru dengan PostgreSQL kosong:

1. Buat database kosong `db_soundtrack` di PostgreSQL 16 VM:
   ```sql
   CREATE DATABASE db_soundtrack;
   ```
2. Pastikan `backend/.env` sudah diisi kredensial PostgreSQL VM tersebut.
3. Jalankan migration untuk membuat seluruh tabel, constraint, index, ekstensi `pgcrypto`, dan view `v_soundtracks_detail`, lalu jalankan seeder untuk mengisi seluruh 15.669 baris data katalog:
   ```bash
   cd backend
   php spark migrate
   php spark db:seed SoundtrackDatabaseSeeder
   php spark db:test-all
   ```
   *(Catatan: Migration dan seeder bersifat idempoten sehingga aman dijalankan ulang tanpa menduplikasi data.)*

---

## 3. Menjalankan Aplikasi

Uji koneksi database PostgreSQL `db_soundtrack` dari folder `backend/`:
```bash
cd backend
php spark db:test-all
```

Jalankan server Backend dan Frontend di dua terminal terpisah:
```bash
# Terminal 1 (Backend REST API - http://localhost:8080)
cd backend
php spark serve --port 8080

# Terminal 2 (Frontend Web CI4 - http://localhost:8081)
cd frontend
php spark serve --port 8081
```

---

## 4. Daftar Endpoint Backend REST API

### Katalog Publik (Bebas Diakses Guest — Tanpa `audio_url` / `preview_url`)
- `GET /api/soundtracks` — Pagination (`page`, `limit`), pencarian (`q`), filter `media_type` (`ANIME`/`FILM`), `usage_type` (`OPENING`, `ENDING`, `BGM`, `INSERT_SONG`, `THEME_SONG`, `SCORE_COMPOSER`, `OST_ALBUM`, `OST_TRACK`), `partner_source` (`ANITRACK`/`BIOSKOP`), `partner_media_id`, `has_audio`.
- `GET /api/soundtracks/{slugOrId}` — Detail lengkap lagu dari `v_soundtracks_detail`, metadata `media_work`, daftar profil artis (`artists_json` berisi `photo_url` & `short_description`), dan daftar `scene_appearances` dari `track_scene_appearances`.
- `GET /api/artists` — Daftar artis/komposer dengan filter `q`, `has_photo`, dan pagination.
- `GET /api/artists/{id}` — Profil artis beserta daftar soundtrack terkait.
- `GET /api/works` — Katalog film & anime dengan filter `q`, `media_type`, `partner_source`, `release_year`.
- `GET /api/works/{id}` — Detail karya (`media_works`) beserta daftar soundtrack terkait.

### Integrasi Partner
- `GET /api/soundtracks?media_type=ANIME&partner_media_id=16498`
- `GET /api/partners/{partnerSource}/{mediaType}/{partnerMediaId}/soundtracks`
  - Contoh Anime (`ANITRACK`): `/api/partners/ANITRACK/ANIME/16498/soundtracks`
  - Contoh Film (`BIOSKOP`): `/api/partners/BIOSKOP/FILM/1423191/soundtracks`

### Autentikasi & Pemutar Audio Terproteksi
- `POST /api/auth/register` — Registrasi akun (`users`) + membuat sesi (`user_sessions`).
- `POST /api/auth/login` — Login (`identifier`/`email`/`username` + `password`), memperbarui `users.last_login_at`, dan menyimpan refresh token hash di `user_sessions`.
- `POST /api/auth/refresh` — Rotasi access token & refresh token.
- `POST /api/auth/logout` — Mencabut sesi (`revoked_at`) pada `user_sessions`.
- `GET /api/auth/me` *(Bearer Token)* — Profil pengguna aktif dan ringkasan riwayat pemutaran.
- `GET /api/soundtracks/{slugOrId}/audio` *(Bearer Token)* — Mengembalikan `401` jika guest; jika terautentikasi, mencatat log ke `audio_play_logs` dan mengembalikan `audio_url` serta `audio_mime_type`.
