# 9teenclothes

Website katalog untuk brand fesyen wanita lokal 9teenclothes. Dibuat dengan Laravel, MySQL, Tailwind CSS, dan Blade.

## Isi

- Katalog publik: beranda, daftar produk, filter seri, pencarian, detail produk, Tentang Kami.
- Panel admin: login, dashboard stok, tambah, lihat, edit, dan hapus produk.
- Status produk aktif atau nonaktif, unggah gambar, dan pengelolaan stok.
- Tampilan responsif untuk HP dan desktop.

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- MySQL 8
- Node.js dan npm

## Instalasi

```powershell
composer install
copy .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=9teenclothes_katalog
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun admin

```
Email: admin@9teenclothes.com
Password: password
```

Panel admin ada di `http://127.0.0.1:8000/admin`.

## Struktur data

- `series`: nama, slug, deskripsi.
- `products`: seri, nama, slug, deskripsi, harga, stok, gambar, status aktif.

Seeder membuat 4 seri, 10 produk contoh, dan satu akun admin.

## Pengujian

```powershell
php artisan test --compact
```

## Dokumen

- `DESIGN.md`: arah desain, palet, tipografi, dan aturan tampilan.
- `DELIVERY-GATE-FINAL.md`: hasil pengujian dan laporan Delivery Gate.
