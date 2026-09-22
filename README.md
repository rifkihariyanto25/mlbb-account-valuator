# MLBB Account Valuator

Sistem prediksi harga akun Mobile Legends menggunakan model Random Forest dengan akurasi **R² 0.92**, diintegrasikan ke aplikasi web Laravel untuk estimasi harga real-time berdasarkan rank, koleksi skin, dan statistik bermain.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Python](https://img.shields.io/badge/Python-3.x-3776AB?logo=python&logoColor=white)
![Scikit-learn](https://img.shields.io/badge/Scikit--learn-Random%20Forest-F7931E?logo=scikitlearn&logoColor=white)
![R2 Score](https://img.shields.io/badge/R%C2%B2%20Score-0.92-27ae60)

**Live Demo:** Belum tersedia — jalankan secara lokal via panduan instalasi di bawah.

---

## Screenshot

> Tambahkan screenshot setelah project berjalan di lokal.

| Halaman Katalog Akun                    | Halaman Prediksi Harga                    |
| --------------------------------------- | ----------------------------------------- |
| ![Katalog](docs/screenshot-katalog.png) | ![Prediksi](docs/screenshot-prediksi.png) |

---

## Fitur

- Katalog akun Mobile Legends yang tersedia dengan filter dan tampilan detail
- Form tambah akun dengan input rank, highest rank, win rate, total pertandingan, hero, dan skin
- Daftar hero Mobile Legends dengan pagination dan pencarian berdasarkan nama
- Halaman detail hero beserta koleksi skin-nya
- Prediksi harga akun berbasis machine learning (Random Forest, R² 0.92) secara real-time
- REST API lengkap untuk operasi CRUD data akun
- Perhitungan skor fitur otomatis via `ScoreHelper` sebelum data dikirim ke model Python

---

## Machine Learning

Model dilatih menggunakan **1.500 data akun** hasil web scraping dari platform jual beli akun Mobile Legends.

| Detail               | Nilai                         |
| -------------------- | ----------------------------- |
| Algoritma            | Random Forest Regressor       |
| R² Score (test set)  | **0.92**                      |
| Jumlah data training | 1.500 baris                   |
| Framework            | scikit-learn + pandas + NumPy |

**Fitur input prediksi:**

| Fitur         | Keterangan                                 |
| ------------- | ------------------------------------------ |
| `rank`        | Rank saat ini (Warrior s/d Mythical Glory) |
| `koleksi`     | Level koleksi skin (opsional)              |
| `jumlah_skin` | Total skin yang dimiliki                   |
| `winrate`     | Win rate dalam rentang 0–100               |
| `total_match` | Total pertandingan yang dimainkan          |

Skor turunan dihitung otomatis oleh `app/Helpers/ScoreHelper.php` sebelum dikirim ke script Python.

**File model tersimpan di folder `machinelearning/`:**

```
machinelearning/
  rf_model.pkl           Model Random Forest terlatih
  encoders.pkl           Encoder untuk fitur kategorikal
  model_metadata.json    Daftar fitur, rank, dan level koleksi
  predict_v2.py          Script prediksi (input/output JSON)
  train_model_v2.py      Script training ulang model
  final_1500_cleaned.csv Dataset training
```

Laravel memanggil `predict_v2.py` melalui endpoint `POST /prediction/predict`.

---

## Teknologi

- **Backend:** PHP 8.2+, Laravel 12, Laravel Eloquent
- **Frontend:** Blade, Tailwind CSS 4, Vite
- **Machine Learning:** Python 3, scikit-learn, pandas, NumPy
- **Database:** MySQL / SQLite

---

## Persyaratan

Pastikan perangkat sudah memiliki:

- PHP 8.2+ dengan Composer
- Node.js dan npm
- Python 3 yang dapat dipanggil via perintah `python`
- Database yang sudah dikonfigurasi di `.env`

---

## Instalasi

1. Clone repository dan masuk ke folder project:

    ```bash
    git clone https://github.com/USERNAME/mlbb-account-valuator.git
    cd mlbb-account-valuator
    ```

2. Install dependency PHP:

    ```bash
    composer install
    ```

3. Buat file environment dan generate application key:

    ```bash
    # Windows
    copy .env.example .env

    # macOS / Linux
    cp .env.example .env

    php artisan key:generate
    ```

4. Atur koneksi database di `.env`, lalu jalankan migration:

    ```bash
    php artisan migrate
    ```

5. Install dependency frontend dan build asset:

    ```bash
    npm install
    npm run build
    ```

6. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

    Buka `http://127.0.0.1:8000` di browser.

---

## Pengembangan

Jalankan server Laravel, queue listener, log viewer, dan Vite sekaligus:

```bash
composer run dev
```

Atau jalankan Vite secara terpisah:

```bash
npm run dev
```

---

## Route Web

| Method | URL                         | Keterangan                          |
| ------ | --------------------------- | ----------------------------------- |
| GET    | `/`                         | Beranda katalog akun                |
| GET    | `/accounts`                 | Daftar akun                         |
| GET    | `/accounts/create`          | Form tambah akun                    |
| POST   | `/accounts`                 | Menyimpan akun baru                 |
| GET    | `/heroes`                   | Daftar hero                         |
| GET    | `/heroes/search?search=...` | Mencari hero berdasarkan nama       |
| GET    | `/heroes/{id}`              | Detail hero dan skin                |
| GET    | `/prediction`               | Form prediksi harga                 |
| POST   | `/prediction/predict`       | Menghasilkan prediksi harga         |
| GET    | `/prediction/options`       | Opsi rank dan koleksi dari metadata |

## REST API

Semua endpoint API menggunakan prefix `/api`.

| Method | URL                  | Keterangan       |
| ------ | -------------------- | ---------------- |
| GET    | `/api/test`          | Cek status API   |
| GET    | `/api/accounts`      | Ambil semua akun |
| POST   | `/api/accounts`      | Buat akun baru   |
| GET    | `/api/accounts/{id}` | Ambil satu akun  |
| PUT    | `/api/accounts/{id}` | Update akun      |
| DELETE | `/api/accounts/{id}` | Hapus akun       |

---

## Struktur Folder

```
app/
  Helpers/                  ScoreHelper dan ImageHelper
  Http/Controllers/         Controller akun, hero, dan prediksi
  Models/                   Model Account, Hero, Skin, User
database/migrations/        Struktur tabel database
machinelearning/            Dataset, model .pkl, encoder, script Python
resources/views/            Template Blade
resources/css/              Stylesheet aplikasi
resources/js/               Entry point Vite
routes/web.php              Route halaman web
routes/api.php              Route REST API
```

---

## Catatan

- Prediksi harga bersifat estimasi berdasarkan model dan dataset yang tersedia, bukan harga transaksi yang dijamin.
- Data rank fallback tersedia di halaman prediksi apabila `storage/app/data/mlbb_ranks.json` belum ada.
- Jangan commit file `.env` atau credential apapun ke repository.

---

## Lisensi

MIT License — bebas digunakan dan dimodifikasi.
