# DESIGN.md - SSO UIN SAIZU

Dial: ENERGY 1 / RHYTHM 2 / MOTION 1

## Identitas & Palet Warna
- **Brand Core 1 (Hijau Hutan UIN SAIZU):** `#136f3a` (hover `#0e5a2e`, soft `#e8f5ee`)
- **Brand Core 2 (Teal UIN SAIZU):** `#0f766e` (soft `#e6f4f3`)
- **Aksen Tunggal (Emas UIN SAIZU):** `#d99b1e` (tombol warning `#f4c44e`, teks gelap `#1e3a5f`)
- **Tipografi Navy (DILARANG teks hitam `#000`/`#000000`):**
  - Heading & nilai utama: `#1e3a5f`
  - Isi teks: `#2b486b`
  - Label & metadata: `#4a6482`
- **Permukaan:** Kanvas `#f4f8f5`, kartu `#ffffff`, border `#d5e3da` / `#b8cfc1`.
- **Tipografi:** `Plus Jakarta Sans` (di-host lokal di `public/vendor/fonts/`), `tabular-nums` untuk NIP, NIM, UUID, dan waktu WIB.

## Standar Tombol & Ikon (Bootstrap Icons Lokal)
| Aksi | Kelas CSS | Warna | Ikon |
| :--- | :--- | :--- | :--- |
| Tambah / Daftarkan / Simpan / Aktifkan | `.btn-primary` | Hijau SSO `#136f3a`, teks putih | `bi-plus-lg` (tambah) |
| Terapkan (Filter) / Detail | `.btn-navy` | Navy `#1e3a5f`, teks putih | `bi-eye` (detail) |
| Ubah / Edit | `.btn-warning` | Emas `#f4c44e`, teks navy `#1e3a5f` | `bi-pencil-square` |
| Nonaktifkan / Tangguhkan / Hapus / Keluar | `.btn-danger-outline` / `.sso-sidebar-logout` | Merah `#b91c1c` | `bi-slash-circle` / `bi-box-arrow-right` |
| Reset / Kembali / Batal / Rotasi Secret | `.btn-secondary` | Putih border `#b8cfc1`, teks navy | `bi-key` (rotasi) |

## Standar Tata Letak & Responsivitas
- **Toolbar Filter:** tinggi seragam `38px` (desktop `>= 768px`) dan `44px` (HP `< 768px`) untuk input, select, dan tombol.
- **Kolom Aksi Tabel Desktop:** rata kanan (`text-align: right` + `justify-content: flex-end`), tombol `.btn-table` tinggi `32px` (desktop) dan `44px` (HP).
- **Mobile (`< 768px`):** tabel berubah menjadi kartu khusus mobile (`.mobile-list`), zero horizontal scroll, tap target minimal `44px`.
- **Tanggal & Bahasa:** seluruh tanggal memakai locale Indonesia + WIB (`d M Y, H:i WIB`), istilah resmi `Single Sign-On`, tanpa jargon teknis di layar pengguna umum, tanpa em dash.
