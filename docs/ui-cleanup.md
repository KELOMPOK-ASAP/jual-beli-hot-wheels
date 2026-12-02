# Perapian tampilan DnT STORE

Dokumen ini mencatat perubahan tampilan pada katalog dan halaman admin DnT STORE. Perubahan dikerjakan dengan mode antislop: elemen yang tidak punya fungsi dibuang, kontrol yang dipakai orang dibuat jelas dan bisa dijangkau dengan keyboard.

## Ruang lingkup

Halaman yang berubah:

- `resources/views/welcome.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/diecast/index.blade.php`
- `resources/views/diecast/create.blade.php`
- `resources/views/diecast/edit.blade.php`
- `resources/views/kategori/index.blade.php`
- `tests/Feature/DiecastTest.php`

`resources/css/app.css` tidak disentuh. Gaya tetap ditulis di dalam setiap file Blade supaya risiko regresi kecil.

## Aturan visual

Permukaan memakai warna solid. Efek gradasi, glow, kaca, dan emoji dekoratif dihapus dari semua halaman di atas. Badge kecil di atas judul juga dihapus karena tidak menyampaikan informasi.

Warna utama tetap merah identitas toko, dipasangkan dengan netral. Token yang dipakai antara lain teks `#14171c`, teks sekunder `#5b6472`, merah `#d21f2b`, merah gelap `#7f1d1d`, dan kertas `#faf9f7`. Border kontrol memakai `#7b7f87` supaya batas input tetap terlihat. Status memakai `#166534` untuk berhasil, `#b45309` untuk peringatan, dan `#b42318` untuk galat.

Nama toko diseragamkan menjadi DnT STORE di semua halaman. Teks "Mint On Card" dan "100% Original Mattel" dihapus karena tidak ada bukti yang mendukung klaim tersebut di aplikasi. Tombol WhatsApp kini memakai nomor dan pesan default yang sama di seluruh tampilan.

## Aksesibilitas

Kontrol yang tadinya berupa elemen dekoratif kini memakai elemen dan atribut yang tepat:

- Kolom pencarian punya `aria-label="Cari diecast"`.
- Pengalih tampilan kartu dan tabel memakai `aria-pressed`, tombol visualisasi memakai `aria-expanded`.
- Modal detail memakai `role="dialog"`, `aria-modal="true"`, dan `aria-labelledby`.
- Pilihan akun demo di halaman login adalah tombol, bukan teks biasa, dan dikelompokkan dengan `role="group"`.
- Input file tetap bisa difokuskan lewat keyboard. Area unggah menunjukkan `focus-within` saat input menerima fokus.

`outline: none` dihapus dari seluruh view. Fokus keyboard memakai `:focus-visible` dengan garis luar yang terlihat. Modal memindahkan fokus ke tombol tutup saat dibuka, bisa ditutup dengan Escape atau klik di luar, lalu mengembalikan fokus ke elemen yang membukanya.

Kontras warna dicek dengan skrip `contrast-check.py` dari skill antislop-human. Teks sekunder `#5b6472` di atas putih berbanding 5,98:1, merah `#d21f2b` di atas putih 5,29:1, dan teks utama `#14171c` di atas `#faf9f7` 17,07:1. Semua melewati ambang 4,5:1 untuk teks biasa.

## Tata letak mobile

Header tidak lagi melekat di atas saat layar sempit. Grid katalog, formulir, dan halaman kategori turun ke satu kolom. Tombol navigasi, filter, pilihan kategori, dan aksi pada kartu mendapat tinggi minimal 44px supaya mudah disentuh. Ringkasan hasil bisa membungkus ketika lebarnya tidak cukup.

Urutan animasi mengikuti `prefers-reduced-motion` supaya pengguna yang memilih pengurangan gerak tidak melihat transisi berlebihan.

## Verifikasi

Perintah yang dijalankan setelah perubahan:

```bash
vendor/bin/pint --dirty --format agent
php artisan test --compact
php artisan view:cache
php artisan view:clear
node --check /tmp/index.js
```

Hasil test: 15 test lulus dengan 53 assertion. Halaman `/`, `/diecast`, dan `/login` mengembalikan status 200. Pencarian regex tidak menemukan emoji, `outline: none`, gradasi, `DiecastHub`, "Mint On Card", maupun "100% Original" di `resources/views`.

Akun demo hanya tampil ketika `APP_ENV=local`. Jalankan aplikasi dengan `php artisan serve --host=127.0.0.1 --port=8000`.

## Utang teknis

Modal belum memiliki focus trap, jadi Tab masih bisa keluar dari dialog sebelum ditutup. Ini perlu dikerjakan jika modal dipakai intensif dengan keyboard.

Gaya CSS masih duplikat di tiap file Blade. Memindahkannya ke satu file bersama bisa dilakukan setelah ada test visual yang menutup semua halaman.
