# FORSIPOL KM PNP — Website Resmi & Sistem Informasi

Website resmi dan portal sistem informasi **FORSIPOL (Forum Studi Islam Politeknik) KM PNP**, Unit Kegiatan Mahasiswa (UKM) Kerohanian Islam di Politeknik Negeri Padang.

Website ini menggabungkan dua pengalaman terpadu:
1. **Halaman Publik (`/`)** — Profil organisasi dengan gaya *Chaptered Editorial* bertenaga **Scroll-Craft**.
2. **Portal Sistem Informasi (`/login`, `/dashboard`, `/admin/*`, `/bendahara/*`, `/member/*`)** — Antarmuka operasional berbasis peran yang bersih dan konsisten sesuai spesifikasi **Impeccable**.

---

## Fitur Utama

### 1. Halaman Publik (`/`)
- **Multi-Plane Hero (`#hero`)**: Tata letak asimetris dengan kedalaman berlapis (`data-sc-depth`), judul kinetik, tombol magnetik (`data-sc-magnet`), dan indeks lompat bab.
- **Tentang & Statistik (`#tentang`, `#stats`)**: *Split sticky editorial* mengenai sejarah FORSIPOL sejak 1998, 4 pilar pembinaan, serta pita statistik dengan angka *tabular*.
- **Visi, Misi & Tujuan (`#visi-misi`)**: Alur *pinned chapter* (`sc-track` + `sc-pin--sticky`) dengan indikator progres `Fokus Bab` yang tersinkronisasi saat halaman digulir.
- **Struktur Organisasi (`#struktur`)**: Hierarki Presidium dan 5 Departemen/Biro lengkap dengan akordion rincian tugas yang aksesibel.
- **Program Kerja (`#program`)**: Enam program kerja unggulan dengan sorotan interaktif (`data-sc-spotlight`).
- **Galeri Kegiatan (`#galeri`)**: Dokumentasi foto kegiatan dengan *caption* persisten yang terbaca di desktop maupun perangkat sentuh, dilengkapi modal pratinjau *Lightbox*.
- **Kontak & Lokasi (`#kontak`)**: Informasi sekretariat kampus Limau Manis, formulir kirim pesan AJAX (`POST /contact/send`), dan peta lokasi Politeknik Negeri Padang.

### 2. Sistem Informasi & Portal Peran
- **Autentikasi & Open Recruitment**:
  - Login menggunakan NIM dan password.
  - Pendaftaran calon anggota dengan pilihan jurusan & program studi PNP yang dinamis serta verifikasi kode OTP WhatsApp.
  - Kontrol buka/tutup pendaftaran oleh Presidium (`register` / `register-closed`).
- **Calon Anggota (`calon_anggota`)**: Memantau progres kelulusan pengkaderan (`SIMBA`, `PANDA`, `IMT`, `Mukhayyam`), tautan grup WhatsApp, dan presensi sesi pengkaderan.
- **Anggota Aktif (`member`)**: Rekap persentase kehadiran rapat, input kode presensi kegiatan/rapat, serta pengiriman bukti transfer uang kas bulanan.
- **Bendahara (`bendahara`)**: Pengaturan rekening tujuan transfer, pencatatan/pembaruan kas bulanan anggota, dan persetujuan (*approve*) bukti transfer.
- **Admin / Presidium (`admin`)**: Manajemen data anggota & export CSV, pengelolaan kegiatan & rapat beserta kode presensi otomatis, manajemen program pengkaderan & sesi, serta pengaturan Open Recruitment.

---

## Sistem Desain & Mesin Scroll-Driven

Proyek ini menerapkan prinsip dari [`pbakaus/impeccable`](https://github.com/pbakaus/impeccable) dan [`nateherkai/scroll-craft`](https://github.com/nateherkai/scroll-craft):

- **[`PRODUCT.md`](PRODUCT.md)** — Konteks produk, peran pengguna, kebutuhan perangkat mobile-first, serta standar aksesibilitas.
- **[`DESIGN.md`](DESIGN.md)** — Spesifikasi sistem desain 8 bagian kanonik: palet `oklch()` Biru Langit (`primary-*`), Emas Hangat (`secondary-*`), dan netral slate bertinta (`ink-*`), tipografi **Bricolage Grotesque**, **Plus Jakarta Sans**, dan **JetBrains Mono**, serta pedoman *Persuade* vs *Operate* mode.
- **[`resources/css/scrollcraft.css`](resources/css/scrollcraft.css)** & **[`resources/js/scrollcraft.js`](resources/js/scrollcraft.js)** — Mesin scroll-driven terisolasi yang menyediakan:
  - Pelacakan progres scroll halaman (`--sc-page-p`) & per bab (`--sc-p`)
  - Reveal elemen & teks kinetik (`data-sc-cue`, `data-sc-kinetic="lines"`) dengan fallback otomatis untuk lompatan *anchor*
  - Tahap ter-pin (`sc-track`, `sc-pin--sticky`) & *depth parallax* (`data-sc-depth`)
  - Interaksi pointer desktop (`data-sc-magnet`, `data-sc-tilt`, `data-sc-spotlight`)
  - Paritas penuh `prefers-reduced-motion: reduce`

---

## Tech Stack

- **Backend**: PHP `^8.3`, Laravel `^13.8`, Laravel Breeze `^2.4`
- **Frontend**: Blade, Alpine.js `^3.4`, Tailwind CSS `^4.3` (`@tailwindcss/vite`, `@tailwindcss/forms`)
- **Build Tool**: Vite `^8.0` (`laravel-vite-plugin`)
- **Testing & Quality**: PHPUnit `^12.5`, Laravel Pint `^1.27`

---

## Menjalankan Secara Lokal

### Prasyarat
- PHP >= 8.3 & Composer
- Node.js & npm
- Database (SQLite / MySQL / PostgreSQL sesuai konfigurasi `.env`)

### Instalasi

```bash
# 1. Clone repository
git clone https://github.com/putrafebriansyah40-beep/SistemInformasiForsipol.git
cd SistemInformasiForsipol

# 2. Install dependensi PHP & Node, salin .env, generate key, migrasi & build aset
composer run setup
```

Atau secara manual:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

### Mode Pengembangan

```bash
# Jalankan server Laravel & Vite dev bersamaan
composer run dev
```

Atau jalankan terpisah di dua terminal:

```bash
php artisan serve
npm run dev
```

---

## Struktur Direktori Penting

```text
├── DESIGN.md                     # Spesifikasi sistem desain (Impeccable)
├── PRODUCT.md                    # Dokumen konteks produk & pengguna
├── app/
│   ├── Http/Controllers/         # Controller Admin, Bendahara, Member, Auth & Kontak
│   ├── Models/                   # User, Event, Meeting, Attendance, CashPayment, Pengkaderan, Setting
│   └── Services/FonnteService.php # Integrasi pengiriman OTP WhatsApp
├── resources/
│   ├── css/
│   │   ├── app.css               # Konfigurasi Tailwind v4 & token desain OKLCH
│   │   └── scrollcraft.css       # Stylesheet mesin Scroll-Craft
│   ├── js/
│   │   ├── app.js                # Entry point Alpine.js & inisialisasi Scroll-Craft
│   │   └── scrollcraft.js        # Runtime timeline & interaksi Scroll-Craft
│   └── views/
│       ├── sections/             # 6 bab landing page (hero, tentang, visi-misi, struktur, program, galeri, kontak)
│       ├── components/           # Navbar, Footer, dan komponen UI bersama
│       ├── layouts/              # landing, guest, app, dan navigation
│       ├── auth/                 # Login, register, OTP, reset password
│       ├── admin/                # Manajemen anggota, kegiatan, rapat, pengkaderan, pengaturan
│       ├── bendahara/            # Manajemen uang kas & rekening bendahara
│       └── member/               # Presensi & pembayaran kas anggota
├── public/
│   ├── build/                    # Hasil build produksi Vite (aset statis)
│   └── images/                   # Logo & dokumentasi kegiatan FORSIPOL
├── routes/web.php                # Definisi rute publik dan portal peran
└── vercel.json                   # Konfigurasi deployment Vercel (region sin1)
```

---

## Deployment

Repository ini sudah menyertakan konfigurasi siap pakai untuk beberapa target deployment:
- **Vercel**: [`vercel.json`](vercel.json) & [`api/index.php`](api/index.php) (pastikan menjalankan `npm run build` sebelum push agar `public/build/` selalu mutakhir).
- **Docker / Railway**: [`Dockerfile`](Dockerfile) & [`railway.toml`](railway.toml).

---

## Lisensi

Hak cipta &copy; FORSIPOL KM PNP — Politeknik Negeri Padang. Dibangun di atas kerangka kerja [Laravel](https://laravel.com) berlisensi MIT.
