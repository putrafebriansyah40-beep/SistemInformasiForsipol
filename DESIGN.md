---
name: forsipol-km-pnp
brand: FORSIPOL KM PNP
palette:
  primary: "#0284c7"
  primary_oklch: "oklch(0.57 0.16 234)"
  secondary: "#c47b27"
  secondary_oklch: "oklch(0.64 0.14 68)"
  ink: "oklch(0.21 0.025 238)"
  surface: "oklch(0.988 0.006 234)"
  surface_elevated: "#ffffff"
  border: "oklch(0.89 0.012 234)"
typography:
  display: "Bricolage Grotesque"
  sans: "Plus Jakarta Sans"
  mono: "JetBrains Mono"
motion:
  engine: "scrollcraft"
  grammar: "chaptered-editorial"
---

# DESIGN.md — FORSIPOL KM PNP

## Overview
Sistem desain FORSIPOL KM PNP menggabungkan dua karakter pengalaman yang terpadu dalam satu identitas visual **Biru Langit & Emas Hangat**:
- **Persuade Mode (Landing Page `/`)**: Menggunakan tata letak *Chaptered Editorial* bertenaga mesin `scrollcraft` (`--sc-p`, `data-sc-cue`, `data-sc-kinetic`, `data-sc-depth`, dan `sc-pin`). Alur halaman disusun sebagai bab cerita yang bernapas, asimetris secara terukur, bebas dari klise *AI slop* (tanpa bola blur bercahaya, tanpa teks gradien pada setiap judul, dan tanpa kartu kaca berulang di semua elemen).
- **Operate Mode (Auth, Dashboard, Admin, Bendahara, Member)**: Mengutamakan kejelasan, ketenangan visual, konsistensi densitas, pemindaian cepat untuk tabel dan metrik, serta keterbacaan angka dengan `tabular-nums`.

## Colors
Palet mempertahankan warna merek FORSIPOL (Biru Langit & Emas) yang diredefinisi menggunakan ruang warna `oklch()` agar kontras dan keterbacaannya presisi pada latar terang:
- **Brand Primary (Biru Langit Akademis)**: `oklch(0.57 0.16 234)` (`#0284c7`) sebagai warna aksi utama, indikator aktif, dan aksen struktural; diperdalam menjadi `oklch(0.49 0.15 234)` (`#0369a1`) untuk hover/teks berukuran kecil agar kontras terhadap putih tetap di atas 4.5:1.
- **Brand Secondary (Emas Hangat)**: `oklch(0.64 0.14 68)` (`#c47b27`) untuk aksen kehormatan/visi, sorotan sejarah, dan detail penanda bab. Teks aksen emas pada permukaan terang menggunakan tingkat gelap `oklch(0.50 0.12 65)` agar tetap lolos rasio kontras.
- **Tinted Neutrals (Abu-abu Bernada Biru Slate)**: Seluruh netral memakai rona halus hue `234` (chroma `0.006`–`0.025`) alih-alih abu-abu dingin `#efefef`:
  - Kanvas halaman: `oklch(0.986 0.006 234)`
  - Permukaan kartu/panel: `#ffffff`
  - Permukaan sekunder halus: `oklch(0.965 0.009 234)`
  - Teks utama (Ink): `oklch(0.21 0.025 238)`
  - Teks sekunder (Muted): `oklch(0.46 0.022 238)`
  - Garis batas (Hairline): `oklch(0.89 0.012 234)`
- **Contrast Anchors (Navy Deep Slate)**: `oklch(0.22 0.045 238)` untuk pita statistik organisasi dan footer agar menciptakan jeda ritme visual yang tegas.
- **Semantic States**:
  - Sukses / Hadir / Lunas: Emerald (`#15803d` teks di atas `#f0fdf4` dengan border `#bbf7d0`).
  - Peringatan / Menunggu / Izin-Sakit: Amber (`#b45309` teks di atas `#fffbeb` dengan border `#fde68a`).
  - Bahaya / Alpa / Belum Lunas: Crimson (`#b91c1c` teks di atas `#fef2f2` dengan border `#fecaca`).
  - Informasi: Sky/Primary (`#0369a1` teks di atas `#f0f9ff` dengan border `#bae6fd`).

## Typography
- **Display (`--font-display`)**: *Bricolage Grotesque* (bobot 600–800, tracking `-0.025em`) untuk judul utama hero, judul bab editorial, angka statistik besar, dan tajuk halaman portal.
- **Body & UI (`--font-sans`)**: *Plus Jakarta Sans* (bobot 400–700) untuk paragraf, label navigasi, form, tabel data, dan keterbacaan teks Bahasa Indonesia yang optimal.
- **Monospace (`--font-mono`)**: *JetBrains Mono* untuk kode presensi (`kode_absen`), NIM, nomor rekening, dan penanda nomor bab (`01`, `02`, dst.) dengan `font-variant-numeric: tabular-nums`.
- **Reading Measure**: Paragraf narasi dibatasi antara 45 hingga 72 karakter (`max-w-prose` / `max-w-[65ch]`) agar mata pembaca nyaman saat menelusuri cerita.

## Layout
- **Landing Page (Chaptered Editorial)**:
  - Kontainer utama `max-w-7xl` (`1280px`) dengan padding horizontal adaptif (`16px` mobile, `24px` tablet, `32px` desktop).
  - Mengganti pola header seragam (lencana + judul tengah + garis gradien) dengan penanda bab bernomor editorial (`01`–`06`), komposisi grid asimetris (`12-column` split), dan bagian `Visi & Misi` yang menggunakan `sc-track` & `sc-pin` agar narasi bergerak bertahap mengikuti scroll.
  - Jarak antar bab lega (`py-20` hingga `py-32` pada desktop) dengan perbedaan tekstur latar antar bab (kanvas terang bersih, band navy kontras, dan garis geometris tipis).
- **Operate Mode (Portal & Dashboard)**:
  - Kontainer `max-w-7xl` untuk daftar & dasbor, `max-w-3xl` untuk form CRUD, dan `max-w-md`/`max-w-xl` untuk alur autentikasi.
  - Densitas konsisten: padding kartu `20px–24px`, jarak antar blok `24px`, tabel memiliki `overflow-x-auto` dan header lengket/rapi tanpa menyusutkan kolom aksi.

## Elevation & Depth
- Mengutamakan **ketajaman batas struktural (`1px` border)** di atas bayangan tebal atau bayangan berpendar warna (*colored glow*).
- **Kedalaman Hero Multi-Plane**: Hero landing page memisahkan latar pola geometris tipis, panggung tipografi utama, dan panel lambang/identitas organisasi pada lapisan kedalaman berbeda (`data-sc-depth`) yang bergerak halus saat digulir pada viewport desktop.
- Permukaan mengambang (navbar, dropdown, modal, lightbox galeri) menggunakan elevasi bersih `0 12px 32px -12px oklch(0.22 0.04 238 / 0.12)` dengan backdrop blur halus.

## Shapes
- Lengkungan sudut terstruktur (*radius scale*):
  - Kontrol input & tombol standar: `10px` (`rounded-[10px]` / `rounded-xl` ringan)
  - Kartu data & panel formulir: `16px` (`rounded-2xl`)
  - Panggung bab utama / foto unggulan: `24px` (`rounded-3xl`)
  - Lencana status & tombol CTA hero/navigasi: `9999px` (`rounded-full`)
- Hindari menempatkan kartu ber-shadow di dalam kartu ber-shadow (*nested card fatigue*); gunakan latar netral halus berbatas tipis untuk pengelompokan di dalam kartu.

## Components
- **Tombol Aksi**: Tombol primer menggunakan warna solid Biru Langit dengan kontras putih penuh (tanpa gradien biru-ke-emas dan tanpa bayangan berpendar). Tombol CTA utama landing page dapat menggunakan `data-sc-magnet` secara halus pada perangkat pointer.
- **Kartu Operasional (Operate Mode)**: Menggunakan latar putih dengan garis batas `1px` dan tajuk bersih (ikon + judul + aksi kanan), menggantikan tajuk blok gradien berwarna-warni di setiap kartu.
- **Kartu Galeri**: Keterangan foto selalu terlihat jelas di bagian bawah dengan *scrim* gelap yang terbaca baik di layar sentuh maupun desktop, serta mendukung pratinjau lightbox.
- **Progress & Scroll Engine (`scrollcraft`)**: File `resources/css/scrollcraft.css` dan `resources/js/scrollcraft.js` bersifat generik dan terisolasi dari tata letak halaman; dikendalikan melalui atribut `data-sc-act`, `data-sc-cue`, `data-sc-kinetic`, `data-sc-depth`, `data-sc-magnet`, `data-sc-tilt`, dan `data-sc-spotlight`.

## Do's and Don'ts
- **Do**: Gunakan warna netral bernada slate (`--color-ink-*` / `--color-surface-*`), `tabular-nums` untuk angka/statistik/nominal kas, teks tinggi kontras (`>= 4.5:1`), dan jaga seluruh elemen tetap dapat diakses tanpa hover maupun dengan `prefers-reduced-motion`.
- **Don't**: Jangan gunakan bola blur dekoratif (`blur-3xl`) di setiap section, jangan pakai teks gradien pada setiap `<h2>`/`<h3>`, jangan sisipkan emoji di label navigasi atau header manajemen, jangan pakai kelas utilitas Tailwind dinamis seperti `from-{{ $var }}-100`, dan jangan biarkan elemen animasi terjebak pada `opacity: 0`.
