# Functional Requirements - Sistem ATK Bank

Tanggal: 2026-04-22

Dokumen ini merapikan kebutuhan fitur dari stakeholder menjadi daftar requirement terstruktur dengan kriteria penerimaan dan status implementasi awal berdasarkan kode saat ini.

## FR-001 Login dan Logout
Deskripsi:
User, Admin, dan Atasan harus dapat masuk dan keluar dari sistem menggunakan akun resmi bank. Integrasi LDAP/SSO menjadi target lanjutan.

Kriteria penerimaan:
- Pengguna dapat login menggunakan email dan password yang valid.
- Pengguna diarahkan ke dashboard setelah login.
- Pengguna dapat logout dan sesi berakhir.
- Sistem menyiapkan ekstensi autentikasi untuk LDAP/SSO.

Status saat ini:
- Sebagian selesai (login/logout lokal berbasis database sudah ada).
- LDAP/SSO belum diimplementasikan.

## FR-002 Dashboard Stok Real-time
Deskripsi:
User dan Admin melihat ringkasan stok ATK sebelum membuat permintaan.

Kriteria penerimaan:
- Dashboard menampilkan total item ATK dan stok tersedia.
- Data berasal dari database, bukan angka statis.
- Informasi minimal memuat item hampir habis.

Status saat ini:
- Belum sesuai (dashboard masih menggunakan angka hardcoded).

## FR-003 Monitoring Penggunaan per Unit Kerja
Deskripsi:
Sistem memantau unit kerja dengan konsumsi ATK tertinggi untuk efisiensi biaya.

Kriteria penerimaan:
- Tersedia rekap penggunaan per unit kerja per periode.
- Dapat diurutkan dari konsumsi tertinggi.
- Data dapat difilter bulanan/tahunan.

Status saat ini:
- Sebagian selesai (dashboard sudah menampilkan rekap konsumsi per unit kerja dan ranking tertinggi berbasis periode minggu/bulan/tahun/custom).
- Monitoring sudah menampilkan total biaya (Rp) per unit kerja berdasarkan realisasi FIFO pada status Siap Diambil.
- Pengayaan lanjutan yang masih terbuka: breakdown biaya per kategori dan tren per bulan.

## FR-004 Input Permintaan ATK
Deskripsi:
User mengisi formulir permintaan digital dengan item, jumlah, dan keperluan.

Kriteria penerimaan:
- User dapat memilih barang.
- User dapat mengisi jumlah permintaan.
- User dapat mengisi keperluan.
- Permintaan tersimpan dengan status awal Menunggu.

Status saat ini:
- Sebagian selesai (input item, jumlah, dan keperluan sudah ada).

## FR-005 Tracking Status Permintaan
Deskripsi:
User memantau status pengajuan: Menunggu, Disetujui, Ditolak, Siap Diambil.

Kriteria penerimaan:
- User melihat status terbaru setiap permintaan.
- Transisi status terekam jelas.
- Status sesuai daftar standar proses.

Status saat ini:
- Sebagian selesai (status bisnis sudah ditampilkan sebagai Menunggu, Disetujui, Ditolak, Siap Diambil; internal DB masih mempertahankan kode status teknis).

## FR-006 Riwayat Pemesanan
Deskripsi:
User melihat daftar permintaan ATK sebelumnya.

Kriteria penerimaan:
- Menampilkan histori permintaan user login.
- Menampilkan tanggal, item, jumlah, dan status.

Status saat ini:
- Selesai untuk kebutuhan dasar (histori sudah menampilkan item, jumlah, keperluan, status, dan tanggal).

## FR-007 Manajemen Master Data Kategori
Deskripsi:
Admin menambah, mengubah, dan menghapus kategori ATK (contoh: Kertas, Alat Tulis, Tinta).

Kriteria penerimaan:
- CRUD kategori dapat dilakukan admin.
- Kategori terhubung dengan master barang.

Status saat ini:
- Sebagian selesai (model, migration, seeder kategori sudah ada).
- UI/route CRUD kategori belum tersedia.

## FR-008 Manajemen Stok (Inventory)
Deskripsi:
Admin input stok masuk dari vendor dan saldo stok otomatis bertambah.

Kriteria penerimaan:
- Admin dapat menambah master barang.
- Admin dapat mencatat stok masuk.
- Saldo stok terhitung otomatis.

Status saat ini:
- Sebagian selesai (stok masuk dan perhitungan saldo tersedia).

## FR-009 Verifikasi Permintaan oleh Admin
Deskripsi:
Admin menyetujui atau menolak permintaan dari unit kerja.

Kriteria penerimaan:
- Admin melihat daftar permintaan menunggu.
- Admin mengubah status menjadi Disetujui atau Ditolak.
- Aksi tercatat dengan waktu dan pelaku.

Status saat ini:
- Sebagian selesai (logika update status sudah berjalan ke database; audit pelaku/waktu detail masih perlu pengayaan).

## FR-010 Tracking Serah Terima (Disarankan)
Deskripsi:
Setelah permintaan disetujui dan barang siap, sistem menandai status Siap Diambil hingga selesai diserahkan.

Kriteria penerimaan:
- Admin dapat menandai Siap Diambil.
- User dapat melihat notifikasi status.

Status saat ini:
- Belum tersedia.

## FR-011 Pembuatan Laporan (PDF/Excel)
Deskripsi:
Admin mengunduh laporan bulanan dan tahunan dalam format PDF atau Excel.

Kriteria penerimaan:
- Tersedia filter periode.
- Tersedia tombol ekspor PDF.
- Tersedia tombol ekspor Excel.

Status saat ini:
- Belum tersedia.

## FR-012 Otorisasi Approval Bernilai Besar
Deskripsi:
Atasan menyetujui permintaan yang melebihi kuota atau nominal tertentu.

Kriteria penerimaan:
- Sistem memiliki aturan threshold approval atasan.
- Permintaan yang memenuhi kondisi muncul di antrian atasan.
- Keputusan atasan mengubah status akhir.

Status saat ini:
- Sebagian selesai (route/controller approval atasan sudah ada).
- Aturan threshold/kuota belum ada.

## FR-013 Monitoring Penggunaan (Duplikat FR-003)
Deskripsi:
Permintaan ini identik dengan FR-003 dan digabung sebagai satu modul monitoring.

Status saat ini:
- Digabung ke FR-003 dan sudah tersedia sebagai modul monitoring pada dashboard.

## Prioritas Implementasi
1. FR-009 verifikasi admin dengan update status nyata di database.
2. FR-002 dashboard real-time berbasis query data.
3. FR-007 CRUD kategori lengkap.
4. FR-011 laporan PDF/Excel.
5. FR-001 integrasi LDAP/SSO.
6. FR-003 monitoring penggunaan per unit kerja.
