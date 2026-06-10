# MotorSpare — Inventory Sparepart Motor

Sistem manajemen inventory sparepart motor berbasis **Laravel**, **SQLite**, dan **Tailwind CSS**.

## Branch

| Branch | Laravel | PHP | Keterangan |
|--------|---------|-----|------------|
| `main` | 13.x | 8.3+ | Versi utama (laptop/PC modern) |
| `laravel-11-php82` | 11.x | **8.2+** | Untuk PC kampus PHP 8.2 |

Clone branch kampus:
```bash
git clone -b laravel-11-php82 https://github.com/SEHANDIKITRIANSYAH12/motorspare.git
```

## Fitur

- **Dashboard** — Total sparepart, total stok, barang masuk/keluar hari ini
- **Data Sparepart** — CRUD kode, nama, kategori, supplier, harga, stok
- **Barang Masuk / Keluar** — Pencatatan transaksi dengan update stok otomatis
- **Laporan** — Stok saat ini, riwayat masuk/keluar, cetak PDF
- **User** — Login, logout, kelola user (admin)

## Instalasi

```bash
composer install
cp .env.example .env   # jika belum ada
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
# atau reset ulang data demo:
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Buka http://localhost:8000

## Akun Demo

| Role  | Email                  | Password |
|-------|------------------------|----------|
| Admin | admin@motorspare.id    | password |
| Staff | staff@motorspare.id    | password |
| Staff | andi@motorspare.id     | password |

## Data Demo (Seeder)

Setelah `migrate:fresh --seed`, sistem terisi otomatis:

| Data | Jumlah |
|------|--------|
| Sparepart | 25 item |
| Kategori | 9 kategori |
| Supplier | 5 supplier |
| Barang Masuk (riwayat) | 25 transaksi |
| Barang Keluar (riwayat) | 23 transaksi |
| Barang Masuk Hari Ini | 123 unit |
| Barang Keluar Hari Ini | 23 unit |
| Stok Rendah (≤5) | 3 item |

Reset data demo kapan saja:

```bash
php artisan migrate:fresh --seed
```

## Struktur Navigasi

```
Dashboard
├── Total Sparepart
├── Total Stok
├── Barang Masuk Hari Ini
└── Barang Keluar Hari Ini

Data Sparepart
Barang Masuk
Barang Keluar

Laporan
├── Data Stok Saat Ini
├── Riwayat Barang Masuk
├── Riwayat Barang Keluar
└── Cetak PDF

User (Admin)
├── Login / Logout
└── Kelola User
```
