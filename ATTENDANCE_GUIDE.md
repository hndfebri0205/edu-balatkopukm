# Panduan Penggunaan Fitur Absensi (Presensi)

## Daftar Isi
1. [Ringkasan](#ringkasan)
2. [Untuk Mentor](#untuk-mentor)
3. [Untuk Peserta](#untuk-peserta)
4. [Troubleshooting](#troubleshooting)

---

## Ringkasan

Fitur absensi memungkinkan mentor membuat sesi presensi dan peserta melakukan konfirmasi kehadiran. Sistem ini dirancang untuk:
- Mentor membuat sesi presensi dengan waktu mulai, selesai, dan deadline
- Peserta mengkonfirmasi kehadiran mereka selama jendela presensi terbuka
- Mentor dapat menyetujui, menolak, atau menandai hadir secara manual

---

## Untuk Mentor

### 1. Membuat Sesi Presensi Melalui Web Interface

#### Langkah-langkah:
1. Login sebagai mentor
2. Pergi ke menu **Mentor > Presensi** atau **Mentor > Absensi**
3. Klik tombol **"Buat Sesi Presensi"** atau **"Create Attendance Session"**
4. Isi form:
   - **Pilih Kelas**: Pilih salah satu kelas Anda
   - **Pertemuan Ke**: Masukkan nomor pertemuan (contoh: 1, 2, 3, dst)
   - **Deskripsi (Opsional)**: Masukkan topik atau catatan sesi
   - **Waktu Mulai**: Kapan sesi presensi dimulai
   - **Waktu Selesai**: Kapan sesi presensi ditutup
   - **Deadline Presensi**: Jam terakhir peserta bisa submit presensi (format: HH:MM)
   - **Status**: Pilih "Aktif" agar peserta bisa langsung submit

5. Klik **"Buat Sesi"**
6. Sesi presensi berhasil dibuat! Peserta akan melihat sesi ini di halaman mereka.

### 2. Membuat Sesi Presensi Melalui Terminal (Command)

Anda juga bisa membuat sesi presensi menggunakan command:

```bash
php artisan attendance:create
```

Opsi yang tersedia:
- `--class=ID`: ID kelas (jika tidak disediakan, akan ditampilkan daftar)
- `--pertemuan=N`: Nomor pertemuan (default: 1)
- `--deskripsi="..."`: Deskripsi sesi
- `--hours-open=N`: Durasi presensi dalam jam (default: 2)

**Contoh:**
```bash
php artisan attendance:create --class=1 --pertemuan=1 --deskripsi="Intro to Leadership" --hours-open=3
```

### 3. Mengelola Sesi Presensi

Dari halaman **Mentor > Presensi**, Anda dapat:
- **Lihat Sesi**: Klik sesi untuk melihat daftar peserta yang sudah/belum submit
- **Edit Sesi**: Perbarui waktu atau detail sesi
- **Hapus Sesi**: Hapus sesi yang tidak diperlukan
- **Setujui Presensi**: Klik tombol "Setujui" untuk menerima presensi peserta
- **Tolak Presensi**: Tolak presensi jika ada alasan
- **Tandai Hadir Manual**: Setelah deadline, Anda bisa menandai peserta hadir secara manual

---

## Untuk Peserta

### 1. Melihat Sesi Presensi

1. Login sebagai peserta (mahasiswa/siswa)
2. Pergi ke menu **Peserta > Presensi** atau **Peserta > Absensi**
3. Anda akan melihat daftar sesi presensi untuk kelas yang Anda ikuti

### 2. Melakukan Presensi

#### Persyaratan:
- Anda sudah terdaftar (enrolled) di kelas tersebut
- Waktu sekarang berada dalam jendela presensi (mulai sampai selesai)
- Anda belum melakukan presensi untuk sesi ini sebelumnya

#### Langkah-langkah:
1. Dari daftar sesi presensi, pilih sesi yang ingin Anda submit
2. Klik tombol **"Submit Presensi"** atau **"Saya Hadir"**
3. Jika dalam jendela presensi, form akan terbuka
4. Klik **"Konfirmasi"** atau **"Saya Hadir"** untuk submit presensi
5. Presensi Anda akan dicatat sebagai "pending" (menunggu persetujuan mentor)

### 3. Status Presensi

Presensi Anda dapat memiliki status:
- **Pending**: Menunggu persetujuan dari mentor
- **Approved**: Mentor telah menyetujui presensi Anda ✓
- **Rejected**: Mentor menolak presensi Anda ✗

---

## Troubleshooting

### "Mengapa saya tidak bisa absen?"

#### 1. Tidak ada sesi presensi
- **Penyebab**: Mentor belum membuat sesi presensi
- **Solusi**: Hubungi mentor Anda untuk membuat sesi presensi

#### 2. Sesi presensi sudah ditutup
- **Penyebab**: Waktu sekarang sudah melebihi deadline/waktu selesai
- **Solusi**: Tunggu sesi presensi berikutnya, atau hubungi mentor untuk menandai hadir secara manual

#### 3. Sudah pernah submit presensi
- **Penyebab**: Anda sudah melakukan presensi untuk sesi ini
- **Solusi**: Tidak perlu submit lagi, presensi Anda sudah tercatat

#### 4. Belum terdaftar di kelas
- **Penyebab**: Anda belum enroll/terdaftar di kelas tersebut
- **Solusi**: Daftar ke kelas terlebih dahulu melalui kode kelas

### "Bagaimana jika data presensi saya hilang?"

Hubungi admin atau mentor untuk:
1. Reset data presensi Anda di database
2. Membuat sesi presensi kembali

### "Bisa tidak presensi lewat foto/screenshot?"

Fitur absensi dengan bukti foto (image proof) **sedang dalam pengembangan**. Saat ini, presensi hanya berupa konfirmasi kehadiran text-based.

---

## Informasi Teknis

### Model Database
- **absensis** (Absensi): Menyimpan sesi presensi
- **absensi_details** (AbsensiDetail): Menyimpan data presensi individual peserta
- **kelas**: Kelas yang menjadi referensi sesi presensi
- **kelas_enrollments**: Peserta yang terdaftar di kelas

### Validasi Sistem
- Peserta hanya bisa submit presensi jika **enrolled** di kelas
- Presensi hanya bisa submit dalam **jendela waktu** (mulai - selesai)
- **Satu presensi per sesi** - peserta tidak bisa submit 2x untuk sesi yang sama
- Mentor bisa **mark present secara manual** setelah deadline

### Timeline Presensi
```
[Mulai Sesi] ← Jendela Submit Terbuka → [Selesai Sesi]
                                         ↓
                                   [Deadline untuk Manual Mark]
```

---

## Tips & Trik

1. **Untuk Mentor**:
   - Buat sesi presensi sebelum kelas dimulai
   - Set deadline setidaknya 15-30 menit setelah kelas selesai untuk toleransi
   - Gunakan deskripsi yang jelas untuk membedakan pertemuan

2. **Untuk Peserta**:
   - Submit presensi lebih awal, jangan tunggu akhir deadline
   - Pastikan Anda sudah enroll di kelas yang benar
   - Cek status presensi Anda setelah submit

---

## Dukungan

Jika mengalami masalah atau punya pertanyaan:
1. Baca dokumentasi ini kembali
2. Hubungi mentor atau admin Anda
3. Laporkan bug ke tim development
