# PRD: Auto-Kategori Gambar AI di Admin Daily Jurnal

Draf v1 · 29 Desember 2026

## Latar Belakang

Saat ini admin perlu menentukan kategori dan menulis keterangan gambar sendiri. Fitur ini memakai AI untuk menyarankan kategori, judul, caption, dan tag. Keputusan akhir tetap di tangan admin.

## Tujuan dan Ukuran Keberhasilan

Angka berikut adalah usulan awal dan perlu disepakati tim.

- Saran kategori diterima tanpa diubah minimal 80%.
- Hasil analisis muncul dalam 10 detik untuk 95% upload.
- Upload tetap bisa diselesaikan secara manual saat AI gagal.

## Ruang Lingkup

**Termasuk:** upload satu gambar per proses, saran dari AI, form yang bisa diedit, dan penyimpanan ke database.

**Tidak termasuk (tahap berikutnya):** upload massal, pencarian pintar, input suara, dan pembuatan kategori baru oleh AI.

## Alur Pengguna

1. Admin login lalu mengunggah gambar.
2. Backend memvalidasi file, lalu mengirim salinan yang diperkecil beserta daftar kategori ke AI.
3. AI membalas kategori, judul, caption, dan tag.
4. Form terisi otomatis. Admin memeriksa atau mengubahnya.
5. Admin menekan Simpan.

## Kebutuhan Fungsional

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| F1 | Upload JPG, PNG, atau WebP maksimal 5 MB | Wajib |
| F2 | AI memilih satu kategori dari daftar di database | Wajib |
| F3 | AI membuat judul, caption, dan maksimal 5 tag | Wajib |
| F4 | Semua hasil AI bisa diedit sebelum disimpan | Wajib |
| F5 | Jika AI gagal, form tetap bisa diisi manual | Wajib |
| F6 | Tombol analisis ulang | Opsional |
| F7 | Catat apakah saran kategori diterima atau diubah | Wajib |

## Kebutuhan Non-Fungsional

- API key hanya disimpan di server.
- Endpoint upload dan analisis hanya untuk admin yang login, dengan pembatasan jumlah permintaan.
- Gambar diperkecil (sisi terpanjang sekitar 1024 px) sebelum dikirim ke AI. File asli tetap disimpan.
- Perlu diputuskan apakah boleh memakai free tier, karena data yang dikirim dapat dipakai Google untuk meningkatkan produknya.

## Pembagian Tim

### Front End

- Halaman upload dengan pratinjau gambar.
- Status loading, sukses, dan gagal.
- Form hasil AI yang bisa diedit, dengan dropdown kategori.
- Validasi tipe dan ukuran file di browser.

**Hasil:** halaman admin yang terhubung ke API backend.

### Back End

- Endpoint `POST /admin/images/analyze` dan `POST /admin/images`.
- Autentikasi, validasi file, dan penyimpanan gambar.
- Tabel gambar, kategori, tag, dan log saran AI.
- Memanggil modul AI, mengatur batas waktu dan penanganan error.

**Hasil:** API terdokumentasi beserta skema database.

### AI Engineer

- Memilih model, misalnya `gemini-3.8-flash`, dan menyusun prompt.
- Menetapkan format JSON: `kategori`, `judul`, `caption`, `tags`.
- Memastikan kategori di luar daftar ditolak.
- Menguji akurasi dengan minimal 50 gambar berlabel.
- Memantau biaya dan batas pemakaian.

**Hasil:** modul analisis gambar dan laporan akurasi.

### QC

- Uji alur normal dari upload sampai tersimpan.
- Uji file salah format, terlalu besar, atau rusak.
- Uji saat AI lambat, error, atau kena limit.
- Uji akses tanpa login.
- Verifikasi ukuran keberhasilan di atas.

**Hasil:** daftar skenario uji, laporan bug, dan persetujuan rilis.

## Kontrak Data

Contoh respons endpoint analisis, disepakati sebelum FE, BE, dan AI mulai bekerja:

```json
{
  "kategori": "Liburan",
  "judul": "Sore di Pantai",
  "caption": "Menikmati matahari terbenam di tepi pantai.",
  "tags": ["pantai", "senja"]
}
```

## Kriteria Penerimaan

- Semua kebutuhan berprioritas Wajib berjalan.
- Tidak ada bug kritis yang masih terbuka.
- API key tidak terlihat di browser.
- Data hanya tersimpan setelah admin menekan Simpan.

## Rencana Kerja

Estimasi awal untuk tim kecil, sesuaikan dengan kapasitas.

| Minggu | Kegiatan | Tim |
| --- | --- | --- |
| 1 | Sepakati kontrak data, desain halaman, skema database, uji prompt | Semua |
| 2 | Pengembangan halaman, API, dan modul AI | FE, BE, AI |
| 3 | Integrasi dan pengujian | Semua |
| 4 | Perbaikan bug dan rilis | Semua |

## Risiko

- **Saran kategori salah:** admin selalu mengecek sebelum menyimpan.
- **AI tidak tersedia:** gunakan pengisian manual.
- **Foto pribadi:** tetapkan kebijakan data sebelum rilis.

## Pertanyaan Terbuka

- Framework dan database apa yang dipakai website saat ini?
- Siapa penanggung jawab tiap tim?
- Berapa anggaran bulanan untuk AI?

## Tiket Git

Setiap tiket dibuat sebagai satu Issue, dikerjakan di satu branch, lalu digabung lewat satu Pull Request ke `develop`. Nomor tiket di bawah adalah kode internal, bukan nomor Issue otomatis.

**Aturan:** PR direview minimal satu orang. Format commit: `feat(BE-02): validasi file upload`. Merge ke `main` hanya setelah QC menyetujui.

### Front End

| Tiket | Tugas | Branch | Selesai jika | Menunggu |
| --- | --- | --- | --- | --- |
| FE-01 | Halaman upload dan pratinjau | `feature/FE-01-upload-page` | Gambar terpilih tampil sebelum dikirim | - |
| FE-02 | Validasi file di browser | `feature/FE-02-file-validation` | Format salah atau lebih dari 5 MB ditolak | FE-01 |
| FE-03 | Form hasil AI yang bisa diedit | `feature/FE-03-result-form` | Semua field bisa diubah dengan data contoh | FE-01, AI-01 |
| FE-04 | Integrasi API dan status loading/error | `feature/FE-04-api-integration` | Alur analisis dan simpan berjalan | FE-02, FE-03, BE-03, BE-04 |

### Back End

| Tiket | Tugas | Branch | Selesai jika | Menunggu |
| --- | --- | --- | --- | --- |
| BE-01 | Skema tabel gambar, kategori, tag, log AI | `feature/BE-01-database` | Migrasi berjalan tanpa error | - |
| BE-02 | Upload, validasi file, autentikasi admin | `feature/BE-02-upload-auth` | Akses tanpa login ditolak | BE-01 |
| BE-03 | Endpoint analisis, timeout, rate limit | `feature/BE-03-analyze-endpoint` | Mengembalikan JSON sesuai kontrak atau error yang jelas | BE-02, AI-03 |
| BE-04 | Endpoint simpan dan catatan saran AI | `feature/BE-04-save-image` | Data tersimpan beserta status diterima/diubah | BE-02 |

### AI Engineer

| Tiket | Tugas | Branch | Selesai jika | Menunggu |
| --- | --- | --- | --- | --- |
| AI-01 | Kontrak JSON dan prompt | `feature/AI-01-prompt` | Disetujui FE dan BE | - |
| AI-02 | Siapkan 50 gambar berlabel | `feature/AI-02-test-dataset` | Tiap kategori punya contoh | - |
| AI-03 | Modul panggil AI dan perkecil gambar | `feature/AI-03-ai-module` | Kategori di luar daftar ditolak | AI-01 |
| AI-04 | Uji akurasi dan biaya | `feature/AI-04-evaluation` | Laporan akurasi dan biaya tersedia | AI-02, AI-03 |

### QC

| Tiket | Tugas | Branch | Selesai jika | Menunggu |
| --- | --- | --- | --- | --- |
| QC-01 | Tulis skenario uji | `test/QC-01-test-cases` | Semua kebutuhan wajib tercakup | AI-01 |
| QC-02 | Uji alur normal | `test/QC-02-happy-path` | Upload sampai tersimpan lolos | QC-01, FE-04 |
| QC-03 | Uji error dan keamanan | `test/QC-03-negative-test` | File salah, AI gagal, tanpa login sudah diuji | QC-01, FE-04 |
| QC-04 | Regresi dan persetujuan rilis | `test/QC-04-release` | Tidak ada bug kritis terbuka | QC-02, QC-03, AI-04 |
