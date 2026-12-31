<p align="center">
  <img src="docs/banner.svg" width="100%" alt="Ruang Belajar, tema Moodle untuk pelatihan karyawan: halaman masuk, kuis, dan tugas tampil dengan warna brand kamu">
</p>

Karyawan yang baru pertama kali buka LMS sering bingung sebelum sempat belajar. Tema ini membuat Moodle terasa seperti masuk ke kedai sendiri: ada tenda di depan, nama brand di papan, dan petunjuk yang jelas sebelum, selama, dan sesudah kuis.

*A Boost child theme for Moodle 5.3, made for staff training: a storefront login page, clearer quizzes and assignments, and brand colours you change from the settings page.*

**[Tampilan](#tampilan)** · **[Fitur](#fitur)** · **[Pasang](#pasang)** · **[Ganti warna](#ganti-warna-dan-nama)** · **[Plugin pasangan](#plugin-pasangan)** · **[Batasannya](#batasannya)**

> Versi ini dibuat untuk portofolio. Semua brand, cabang, dan orang di dalamnya fiktif, dan logo serta gambarnya dibuat baru.

## Tampilan

![Halaman masuk, soal kuis, hasil kuis, dan tugas di layar HP](docs/hp.png)

| Halaman masuk | Hasil kuis |
|---|---|
| ![Halaman masuk dengan tenda dan meja kedai](docs/masuk.png) | ![Kartu hasil kuis dengan nilai 80 dan tombol pembahasan](docs/hasil.png) |

| Sebelum mulai kuis | Pamit sebelum keluar |
|---|---|
| ![Ringkasan jumlah soal, waktu, dan nilai lulus](docs/kuis.png) | ![Dialog konfirmasi keluar dengan maskot](docs/keluar.png) |

## Fitur

| Bagian | Yang berubah dari Boost |
|---|---|
| **Halaman masuk** | Tenda dan meja kedai digambar dengan CSS, jadi warnanya ikut brand |
| **Sebelum kuis** | Jumlah soal, waktu, nilai lulus, dan batas percobaan tampil sebagai label singkat |
| **Saat kuis** | Bilah kemajuan, sisa waktu, dan nomor soal ada di atas soal, tidak tersembunyi di panel samping |
| **Hasil kuis** | Nilai dalam cincin, jumlah benar dan salah, lalu tombol ke pembahasan atau mencoba lagi |
| **Tugas** | Status kirim, tenggat, dan nilai tampil sebagai label di atas instruksi |
| **Keluar** | Ditanya dulu lewat dialog, lalu disambut kartu pamit di halaman masuk |

Hal kecil yang ikut dijaga:

- **Salah tetap merah.** Tanda jawaban salah dan telat tidak ikut berubah walau warna brandnya hijau.
- **Animasi bisa diam.** Pengaturan kurangi gerakan di perangkat ikut dihormati.
- **Font disimpan sendiri.** Halaman tidak memanggil Google Fonts.
- **Dua bahasa.** Semua teks tersedia dalam Bahasa Indonesia dan Inggris.

## Pasang

Butuh **Moodle 5.3** atau lebih baru.

1. Salin isi repo ini ke `public/theme/ruangbelajar` di folder Moodle.
2. Buka **Site administration** sebagai admin, lalu ikuti proses pemasangan.
3. Pilih **Ruang Belajar** di **Site administration > Appearance > Themes**.

Pemasangan juga bisa diselesaikan lewat terminal:

```powershell
php admin/cli/upgrade.php
```

## Ganti warna dan nama

![Tema yang sama dengan nama dan warna Kopi Contoh dan Kelas Bakmi](docs/warna.png)

Semuanya ada di halaman pengaturan tema, tanpa menyentuh kode.

| Pengaturan | Dipakai untuk | Bawaan |
|---|---|---|
| Nama brand | Papan nama di samping logo, dua bagian | Akademi Contoh |
| Warna brand | Tombol, tautan, tenda, dan penanda | `#D9242A` |
| Warna gelap | Judul, menu aktif, dan footer | `#172E55` |
| Warna lembut | Latar halaman masuk, banner, dan dialog keluar | `#F1DDBD` |
| Warna aksen | Tepi meja di halaman masuk | `#F2A900` |
| Warna bilah atas | Bilah atas di HP dan tablet | `#FFFFFF` |
| Gambar halaman login | Foto di belakang panel halaman masuk | kosong |
| Teks footer | Bagian bawah setiap halaman | baris hak cipta |

Logo diambil dari **Compact logo** di **Appearance > Logos**. Maskot dan pola ada di folder `pix`, dan SCSS tambahan bisa ditulis di tab **Pengaturan lanjutan**.

## Plugin pasangan

Tema ini bisa dipakai sendiri. Kalau [Ruang Belajar versi plugin](https://github.com/Diptaaaa/moodle-local_ruangbelajar) ikut dipasang, keduanya saling mengenali:

- Halaman masuk menampilkan tombol daftar akun dari plugin.
- Tombol **Kembali ke Kelas** di hasil kuis menuju halaman kelas milik plugin.
- Nomor soal di atas kuis tetap bekerja saat mode ujian aktif.

## Batasannya

- Masih versi alpha, dan baru diuji di Moodle 5.3 dengan PHP 8.3, MySQL 8.4, dan Microsoft Edge.
- Halaman milik plugin memakai sebagian warnanya sendiri, jadi belum sepenuhnya ikut kalau warna brand diganti.
- Maskot dan logo bawaan tidak ikut berganti warna.
- Belum ada mode gelap.

## Isi repo

```text
scss/        warna, halaman masuk, menu, kuis, dan tugas
templates/   halaman masuk, bilah atas, footer, dan kartu kuis
classes/     renderer kuis, tugas, dan halaman masuk
amd/         dialog keluar
lang/        Bahasa Indonesia dan Inggris
fonts/       Chewy dan Open Sans beserta lisensinya
pix/         logo, maskot, dan pola
```

## Lisensi

[GNU GPL v3](LICENSE), mengikuti lisensi Moodle. Font [Chewy](fonts/LICENSE-Chewy-Apache2.txt) memakai Apache 2.0 dan [Open Sans](fonts/OFL-OpenSans.txt) memakai SIL Open Font License 1.1.
