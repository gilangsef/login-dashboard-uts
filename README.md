# 🚀 Tugas UTS Pemrograman Web

Repositori ini berisi *source code* untuk ujian tengah semester (UTS) mata kuliah Pemrograman Web. Proyek ini adalah sebuah aplikasi web sederhana yang menerapkan sistem autentikasi (Login) dengan pengelolaan *session* PHP dan antarmuka *Dashboard* yang responsif.

## 👨‍🎓 Identitas Mahasiswa
- **Nama:** Gilang Septia Firmansyah
- **NIM:** 2303010106
- **Instansi:** Universitas Muhammadiyah Lamongan (UMLA)

---

## ✨ Fitur Utama
1. **Sistem Autentikasi Aman:** Menggunakan `PHP Session` untuk melindungi halaman dashboard. Pengguna yang belum login tidak dapat mengakses halaman utama.
2. **Modern Glassmorphism UI:** Desain halaman login menggunakan efek blur (glassmorphism) yang kekinian.
3. **Responsive Sidebar:** Dashboard dilengkapi dengan navigasi sidebar yang interaktif. Pada perangkat *mobile*, sidebar dapat disembunyikan dan dimunculkan menggunakan tombol *hamburger menu*.
4. **Interactive Alerts:** Menggunakan SweetAlert2 untuk menampilkan *pop-up* error yang elegan saat pengguna memasukkan kredensial yang salah.

---

## 🛠️ Tech Stack & Tools
Proyek ini dibangun tanpa *framework* backend (PHP Native) namun menggunakan beberapa pustaka frontend modern untuk antarmuka:
- **Backend:** PHP Native (Versi 8.x direkomendasikan)
- **CSS Framework:** Tailwind CSS v4 (via CDN)
- **Frontend Logic:** Alpine.js (via CDN)
- **Pop-up Alerts:** SweetAlert2 (via CDN)
- **Icons:** FontAwesome 6

---

## 📂 Struktur Proyek
Sistem dirancang dengan memisahkan halaman tampilan (*View*) dan pemrosesan logika (*Logic*).
```text
project-uts/
├── index.php         # Halaman form login (Pintu masuk aplikasi)
├── auth.php          # Logika pemrosesan dan validasi kredensial login
├── dashboard.php     # Halaman utama aplikasi (Dilindungi session)
└── logout.php        # Skrip untuk menghapus session dan mengakhiri sesi
