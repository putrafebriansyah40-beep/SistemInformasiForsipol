# PRODUCT.md — FORSIPOL KM PNP

## Product Identity
**FORSIPOL KM PNP** (Forum Studi Islam Politeknik — Keluarga Mahasiswa Politeknik Negeri Padang) adalah platform resmi organisasi kemahasiswaan kerohanian Islam di Politeknik Negeri Padang (berdiri sejak 1998, slogan `#SatuMenyatukan`).

Aplikasi ini terdiri dari dua permukaan (*surface*) yang saling terhubung:

1. **Persuade Surface — Halaman Publik (`/`)**
   - Memperkenalkan jati diri FORSIPOL KM PNP kepada mahasiswa baru, civitas akademika, mitra, dan publik.
   - Menyajikan narasi kelembagaan: Identitas & Sejarah, Visi & Misi, Tujuan Organisasi, Struktur Kepengurusan (Presidium & 5 Departemen/Biro), 6 Program Kerja Unggulan, Galeri Dokumentasi Kegiatan, serta saluran Kontak & Lokasi Kampus Limau Manis.

2. **Operate Surface — Sistem Informasi FORSIPOL (`/login`, `/register`, `/dashboard`, `/admin/*`, `/bendahara/*`, `/member/*`, `/profile`)**
   - Mendukung operasional internal organisasi berbasis peran:
     - **`calon_anggota`**: Verifikasi OTP WhatsApp, akses tautan grup WA calon anggota, pantau progres kelulusan pengkaderan (`SIMBA`, `PANDA`, `IMT`, `Mukhayyam`), dan presensi sesi pengkaderan.
     - **`member` (Anggota Aktif)**: Rekap kehadiran rapat, input presensi kode unik, lihat rekening bendahara, unggah bukti pembayaran kas bulanan.
     - **`bendahara`**: Kelola rekening tujuan transfer, catat/edit/konfirmasi pembayaran uang kas bulanan anggota, dan verifikasi bukti transfer.
     - **`admin` (Presidium)**: Manajemen anggota penuh & calon anggota (termasuk export CSV), jadwal & presensi rapat, agenda kegiatan eksternal/internal, program pengkaderan & sesi, serta pengaturan open recruitment.

## Users & Operating Context
- **Pengguna Utama**: Mahasiswa Muslim Politeknik Negeri Padang (usia 18–23 tahun), pengurus departemen, bendahara, dan presidium.
- **Perangkat & Konektivitas**: Dominan mobile-first saat kegiatan kampus & presensi lapangan (layar 360px–430px), serta desktop/laptop untuk tugas administratif, tabel anggota, dan rekap kas.
- **Bahasa & Lokalisasi**: Bahasa Indonesia (`lang="id"`), format waktu WIB (`d M Y, H:i`), mata uang Rupiah (`Rp`), format nomor WhatsApp `+62`.

## Accessibility & Quality Commitments
- Kontras teks memenuhi WCAG AA (`>= 4.5:1` untuk teks isi dan label form; `>= 3:1` untuk teks display besar dan kontrol interaktif).
- Paritas penuh untuk `prefers-reduced-motion: reduce`: seluruh animasi scroll-driven dan transisi otomatis menonaktifkan gerakan dan menampilkan konten seketika tanpa jebakan `opacity: 0`.
- Navigasi keyboard yang jelas (`focus-visible`), target sentuh memadai di perangkat mobile, dan tabel responsif dengan scroll horizontal halus.
- Tidak ada konten atau elemen visual yang menutupi informasi penting di perangkat sentuh (caption galeri, detail departemen, dan status validasi selalu terbaca jelas).
