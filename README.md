# Vocabify Web App

Website edukasi belajar kosakata bahasa Inggris (**Kamus Tematik**, **Flashcard Cerdas**, **Quiz Pilihan Ganda**, dan **Melengkapi Kata Rumpang**) yang dibangun sesuai desain Figma **Vocabify** serta terhubung ke database relasional.

## Struktur Folder
- `index.php` — Halaman beranda utama (Landing Page + Demo Interaktif)
- `login.php` & `register.php` — Autentikasi pengguna (untuk menyimpan progres & riwayat nilai kuis)
- `beranda.php` — Dashboard utama Learning Space
- `setup.php` — Pengaturan sesi belajar (pilih kategori & tingkat kesulitan)
- `vocabulary.php` — Kamus tematik interaktif + pelafalan audio browser
- `flashcard.php` — Kartu belajar bolak-balik (Kata ↔ Arti & Contoh Kalimat)
- `quiz.php` — Kuis pilihan ganda interaktif + pembahasan
- `kata-rumpang.php` — Latihan melengkapi kata rumpang + validasi jawaban
- `hasil.php` — Ringkasan skor akhir, ulasan jawaban salah, & riwayat progres tersimpan
- `api/save_result.php` — Endpoint penyimpanan nilai ke `quiz_results` / `cloze_results`
- `config/database.php` — Koneksi PDO otomatis (MySQL `vocabify_db` -> fallback SQLite `database/vocabify.sqlite`)
- `database/vocabify_database.sql` — Skrip SQL lengkap untuk XAMPP / phpMyAdmin

## Cara Menjalankan
### Opsi 1 — PHP Built-in Server (Langsung Jalan)
```powershell
cd C:\Users\Hp\.gemini\antigravity\scratch\vocabify-web
C:\xampp\php\php.exe -S localhost:8080
```
Lalu buka `http://localhost:8080` di browser. Database SQLite (`database/vocabify.sqlite`) akan otomatis dibuat dan terisi data awal.

### Opsi 2 — XAMPP + MySQL (phpMyAdmin)
1. Jalankan Apache & MySQL di XAMPP Control Panel.
2. Import `database/vocabify_database.sql` melalui `http://localhost/phpmyadmin`.
3. Salin folder `vocabify-web` ke `C:\xampp\htdocs\vocabify-web` dan akses `http://localhost/vocabify-web`.

## Akun Demo
- **Username:** `nabilah`
- **Password:** `password123`
