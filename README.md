# Sistem Penyewaan Alat Camping
 
> **Sistem Penyewaan Alat Camping** adalah REST API yang dibangun dengan framework Laravel 13 dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola katalog alat camping, data pelanggan, serta proses penyewaan mulai dari pemesanan, pengambilan, sampai pengembalian lengkap dengan perhitungan denda. Semua respons berupa JSON, tanpa tampilan web.
 
---
 
## Penjelasan Project
 
**Aplikasi apa:** Sistem penyewaan alat camping. Data yang dikelola: **alat** (tenda, sleeping bag, cooking set, lengkap dengan stok dan harga sewa harian), **pelanggan**, dan **penyewaan** beserta item-itemnya, status, dan biaya.
 
**Untuk siapa:** Pemilik atau admin usaha persewaan alat camping, atau aplikasi front-end (web atau mobile) yang membutuhkan backend untuk mencatat dan memantau penyewaan.
 
**Fitur utama:**
 
- Katalog alat camping dengan stok yang berkurang otomatis saat disewa dan kembali saat dikembalikan atau dibatalkan.
- Pencatatan pelanggan dan riwayat sewa per pelanggan.
- Siklus penyewaan lengkap: `pending` → `active` → `returned`, atau `cancelled`.
- Perhitungan biaya otomatis: diskon sewa mingguan, denda keterlambatan, dan denda kerusakan atau kehilangan.
 
**Aturan bisnis yang dijaga:**
 
1. Stok alat tidak boleh kurang dari jumlah yang diminta, jika tidak `EquipmentNotAvailableException` (HTTP 409).
2. Satu penyewaan maksimal 10 unit, jika tidak `RentalLimitExceededException` (HTTP 422).
3. Tanggal selesai harus setelah tanggal mulai, jika tidak `InvalidRentalPeriodException` (HTTP 422).
4. Status hanya boleh berpindah sesuai alur (`pending` ke `active` atau `cancelled`, `active` ke `returned`), jika tidak `InvalidStatusTransitionException` (HTTP 422).
5. Pelanggan, alat, atau penyewaan yang dirujuk harus ada, jika tidak `EntityNotFoundException` (HTTP 404).
6. Sewa 7 hari atau lebih mendapat diskon 10%.
7. Keterlambatan didenda 50% dari tarif harian untuk setiap hari terlambat.
8. Denda kerusakan = harga harian × jumlah × pengali kondisi (rusak ringan 1×, rusak berat 3×, hilang 10×). Alat rusak berat atau hilang tidak kembali ke stok.
 
### Pemenuhan Syarat Teknis
 
| No | Syarat | Wujud di project |
| -- | ------ | ---------------- |
| 1 | Minimal 8 class, satu tanggung jawab | Lebih dari 25 class dalam beberapa lapisan: Controller (`app/Http/Controllers`: `ApiController`, `EquipmentController`, `CustomerController`, `RentalController`), Service (`app/Services/RentalService`), Repository (`app/Repositories`), Domain (`app/Domain`: `Equipment`, `Rental`, `RentalItem`, `Customer`), Pricing (`app/Pricing`), Exception (`app/Exceptions`) |
| 2 | Inheritance dan composition | Inheritance: `Equipment` (abstract) diturunkan ke `Tent`, `SleepingBag`, `CookingSet`; `RentalDomainException` diturunkan ke lima exception. Composition: `Rental` membuat dan memiliki `RentalItem` lewat `addItem()` |
| 3 | Interface dengan minimal 2 implementasi | `PricingStrategy` (`app/Contracts`) diimplementasikan `StandardPricing` dan `WeeklyDiscountPricing`. Setiap `*RepositoryInterface` juga punya implementasi `Database` dan `InMemory` |
| 4 | Enum dengan behavior | `RentalStatus` (`allowedTransitions()`, `canTransitionTo()`, `isFinal()`, `label()`) dan `EquipmentCondition` (`feeMultiplier()`, `damageFee()`, `isRestockable()`) di `app/Enums` |
| 5 | Minimal 3 custom exception yang membawa data | `EquipmentNotAvailableException` (id alat, nama, diminta, tersedia), `InvalidStatusTransitionException` (status asal dan tujuan), `RentalLimitExceededException` (batas, diminta), `InvalidRentalPeriodException` (tanggal mulai dan selesai), `EntityNotFoundException` (entitas, id) |
| 6 | Repository pattern dan DI lewat constructor | Binding interface ke implementasi di `app/Providers/RentalServiceProvider.php` (didaftarkan di `bootstrap/providers.php`). `RentalService` dan controller menerima interface lewat constructor |
| 7 | Minimal 8 unit test lulus | 24 unit test di `tests/Unit` (`EnumTest`, `PricingTest`, `EquipmentTest`, `RentalTest`, `RentalServiceTest`) |
| 8 | Class diagram (PlantUML) dan ERD | `docs/diagram/` (berkas `.puml` dan gambar ERD serta class diagram) |
 
---
 
## Instalasi
 
### Prasyarat
 
Sebelum memulai, pastikan perangkat sudah memiliki:
 
- **PHP** >= 8.4
- **Composer**
- **MySQL** (melalui Laragon atau XAMPP, nyalakan dulu MySQL-nya)
- **Git**
- **Thunder Client** (ekstensi VS Code) atau **Postman** untuk mencoba endpoint
 
### 1. Clone Repository
 
```bash
git clone https://github.com/[username]/[nama-repository].git
cd [nama-repository]
```
 
### 2. Install Dependensi
 
```bash
composer install
```
 
### 3. Konfigurasi Environment (.env)
 
Untuk Windows (CMD):
 
```bash
copy .env.example .env
```
 
Untuk Mac, Linux, Git Bash, atau PowerShell:
 
```bash
cp .env.example .env
```
 
Buat dulu database kosong bernama `rentalcamping` (misalnya lewat phpMyAdmin), lalu sesuaikan koneksi database di file `.env`:
 
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rentalcamping
DB_USERNAME=root
DB_PASSWORD=
```
 
### 4. Generate Application Key
 
```bash
php artisan key:generate
```
 
### 5. Setup Database
 
Buat tabel sekaligus isi data dummy (7 alat dan 3 pelanggan):
 
```bash
php artisan migrate --seed --seeder=CampingSeeder
```
 
Untuk mengosongkan database dan mengisi ulang dari awal:
 
```bash
php artisan migrate:fresh --seed --seeder=CampingSeeder
```
 
### 6. Jalankan Server
 
```bash
php artisan serve
```
 
API dapat diakses di `http://localhost:8000/api/...`.
 
### 7. Jalankan Unit Test
 
```bash
php artisan test
```
 
### 8. Import Collection API
 
Import file `docs/collection/Camping_Rental_API.postman_collection.json` ke Thunder Client atau Postman, lalu jalankan request secara berurutan.
 
---
 
## Alur Penggunaan
 
1. Lihat katalog alat beserta stok dan harga lewat `GET /api/equipment`.
2. Daftarkan pelanggan baru lewat `POST /api/customers` (atau pakai pelanggan dari data dummy).
3. Buat penyewaan lewat `POST /api/rentals`. Stok alat berkurang otomatis dan status menjadi `pending`.
4. Saat pelanggan mengambil alat, ubah status lewat `PATCH /api/rentals/{id}/pickup` (menjadi `active`).
5. Saat alat dikembalikan, catat lewat `PATCH /api/rentals/{id}/return` beserta kondisi alat. Denda keterlambatan dan kerusakan dihitung, dan alat yang layak kembali ke stok.
6. Jika pelanggan batal sebelum mengambil alat, gunakan `PATCH /api/rentals/{id}/cancel` (stok dikembalikan).
7. Lihat riwayat sewa pelanggan lewat `GET /api/customers/{id}/rentals` atau detail satu sewa lewat `GET /api/rentals/{id}`.
 
---
 
## Endpoint
 
Semua request memakai header `Accept: application/json`.
 
| Method | URL | Deskripsi | Hasil |
| ------ | --- | --------- | ----- |
| GET | `http://localhost:8000/api/equipment` | Menampilkan semua alat (contoh: satu item) | **200** `{"data":[{"id":1,"category":"tent","name":"Tenda Dome Rimba 2P","daily_price":45000,"stock":6,"specs":{"capacity":2}}]}` |
| GET | `http://localhost:8000/api/equipment/1` | Menampilkan satu alat berdasarkan ID | **200** `{"data":{"id":1,"category":"tent","name":"Tenda Dome Rimba 2P","daily_price":45000,"stock":6,"specs":{"capacity":2}}}` |
| POST | `http://localhost:8000/api/equipment` | Menambahkan alat baru<br>Body: `{"category":"tent","name":"Tenda Dome Rimba 3P","daily_price":60000,"stock":3,"specs":{"capacity":3}}` | **201** `{"data":{"id":8,"category":"tent","name":"Tenda Dome Rimba 3P","daily_price":60000,"stock":3,"specs":{"capacity":3}}}` |
| GET | `http://localhost:8000/api/customers` | Menampilkan semua pelanggan (contoh: satu item) | **200** `{"data":[{"id":1,"name":"Raka Pratama","phone":"081234560001","email":"raka@example.com"}]}` |
| GET | `http://localhost:8000/api/customers/1` | Menampilkan satu pelanggan berdasarkan ID | **200** `{"data":{"id":1,"name":"Raka Pratama","phone":"081234560001","email":"raka@example.com"}}` |
| POST | `http://localhost:8000/api/customers` | Menambahkan pelanggan baru<br>Body: `{"name":"Dewi Lestari","phone":"081234560004","email":"dewi@example.com"}` | **201** `{"data":{"id":4,"name":"Dewi Lestari","phone":"081234560004","email":"dewi@example.com"}}` |
| GET | `http://localhost:8000/api/customers/1/rentals` | Menampilkan riwayat sewa seorang pelanggan | **200** `{"data":[{"id":1,"customer_id":1,"status":"pending","status_label":"Menunggu pengambilan","start_date":"2026-12-10","end_date":"2026-12-13","days":3,"pricing":"standard","items":[{"equipment_id":1,"equipment_name":"Tenda Dome Rimba 2P","quantity":2,"daily_price":45000},{"equipment_id":4,"equipment_name":"Sleeping Bag Dacron Hangat","quantity":2,"daily_price":15000}],"subtotal":360000,"damage_fee":0,"late_fee":0,"grand_total":360000,"returned_at":null}]}` |
| GET | `http://localhost:8000/api/rentals` | Menampilkan semua penyewaan (contoh: satu item) | **200** `{"data":[{"id":1,"customer_id":1,"status":"pending","status_label":"Menunggu pengambilan","start_date":"2026-12-10","end_date":"2026-12-13","days":3,"pricing":"standard","items":[{"equipment_id":1,"equipment_name":"Tenda Dome Rimba 2P","quantity":2,"daily_price":45000},{"equipment_id":4,"equipment_name":"Sleeping Bag Dacron Hangat","quantity":2,"daily_price":15000}],"subtotal":360000,"damage_fee":0,"late_fee":0,"grand_total":360000,"returned_at":null}]}` |
| GET | `http://localhost:8000/api/rentals/1` | Menampilkan satu penyewaan berdasarkan ID | **200** `{"data":{"id":1,"customer_id":1,"status":"pending","status_label":"Menunggu pengambilan","start_date":"2026-12-10","end_date":"2026-12-13","days":3,"pricing":"standard","items":[{"equipment_id":1,"equipment_name":"Tenda Dome Rimba 2P","quantity":2,"daily_price":45000},{"equipment_id":4,"equipment_name":"Sleeping Bag Dacron Hangat","quantity":2,"daily_price":15000}],"subtotal":360000,"damage_fee":0,"late_fee":0,"grand_total":360000,"returned_at":null}}` |
| POST | `http://localhost:8000/api/rentals` | Membuat penyewaan, stok langsung dikurangi, status `pending`<br>Body: `{"customer_id":1,"start_date":"2026-12-10","end_date":"2026-12-13","items":[{"equipment_id":1,"quantity":2},{"equipment_id":4,"quantity":2}]}` | **201** `{"data":{"id":1,"customer_id":1,"status":"pending","status_label":"Menunggu pengambilan","start_date":"2026-12-10","end_date":"2026-12-13","days":3,"pricing":"standard","items":[{"equipment_id":1,"equipment_name":"Tenda Dome Rimba 2P","quantity":2,"daily_price":45000},{"equipment_id":4,"equipment_name":"Sleeping Bag Dacron Hangat","quantity":2,"daily_price":15000}],"subtotal":360000,"damage_fee":0,"late_fee":0,"grand_total":360000,"returned_at":null}}` |
| PATCH | `http://localhost:8000/api/rentals/1/pickup` | Alat diambil pelanggan (`pending` menjadi `active`) | **200** `{"data":{"id":1,"customer_id":1,"status":"active","status_label":"Sedang disewa","start_date":"2026-12-10","end_date":"2026-12-13","days":3,"pricing":"standard","items":[{"equipment_id":1,"equipment_name":"Tenda Dome Rimba 2P","quantity":2,"daily_price":45000},{"equipment_id":4,"equipment_name":"Sleeping Bag Dacron Hangat","quantity":2,"daily_price":15000}],"subtotal":360000,"damage_fee":0,"late_fee":0,"grand_total":360000,"returned_at":null}}` |
| PATCH | `http://localhost:8000/api/rentals/1/return` | Alat dikembalikan (`active` menjadi `returned`), denda dihitung, stok alat yang layak kembali<br>Body (opsional): `{"returned_at":"2026-12-15","conditions":[{"equipment_id":1,"condition":"minor_damage"}]}` | **200** `{"data":{"id":1,"customer_id":1,"status":"returned","status_label":"Sudah dikembalikan","start_date":"2026-12-10","end_date":"2026-12-13","days":3,"pricing":"standard","items":[{"equipment_id":1,"equipment_name":"Tenda Dome Rimba 2P","quantity":2,"daily_price":45000},{"equipment_id":4,"equipment_name":"Sleeping Bag Dacron Hangat","quantity":2,"daily_price":15000}],"subtotal":360000,"damage_fee":90000,"late_fee":120000,"grand_total":570000,"returned_at":"2026-12-15"}}` |
| PATCH | `http://localhost:8000/api/rentals/2/cancel` | Membatalkan penyewaan (hanya dari `pending`), stok dikembalikan | **200** `{"data":{"id":2,"customer_id":2,"status":"cancelled","status_label":"Dibatalkan","start_date":"2026-12-20","end_date":"2026-12-22","days":2,"pricing":"standard","items":[{"equipment_id":6,"equipment_name":"Kompor Lipat + Nesting Gas","quantity":1,"daily_price":20000}],"subtotal":40000,"damage_fee":0,"late_fee":0,"grand_total":40000,"returned_at":null}}` |
 
### Contoh Respons Error
 
| Kondisi | Method dan URL | Hasil |
| ------- | -------------- | ----- |
| Data tidak ditemukan (`EntityNotFoundException`) | GET `http://localhost:8000/api/rentals/999` | **404** `{"error":{"type":"EntityNotFoundException","message":"Penyewaan dengan id 999 tidak ditemukan.","details":{"entity":"Penyewaan","id":999}}}` |
| Stok tidak cukup (`EquipmentNotAvailableException`) | POST `http://localhost:8000/api/rentals`<br>Body: `{"customer_id":1,"start_date":"2026-12-10","end_date":"2026-12-13","items":[{"equipment_id":1,"quantity":9}]}` | **409** `{"error":{"type":"EquipmentNotAvailableException","message":"Stok Tenda Dome Rimba 2P tidak cukup: diminta 9, tersedia 6.","details":{"equipment_id":1,"equipment_name":"Tenda Dome Rimba 2P","requested":9,"available":6}}}` |
| Melebihi batas 10 unit (`RentalLimitExceededException`) | POST `http://localhost:8000/api/rentals`<br>Body: `{"customer_id":1,"start_date":"2026-12-10","end_date":"2026-12-13","items":[{"equipment_id":4,"quantity":11}]}` | **422** `{"error":{"type":"RentalLimitExceededException","message":"Jumlah unit melebihi batas per penyewaan: maksimal 10, diminta 11.","details":{"limit":10,"requested":11}}}` |
| Periode sewa tidak valid (`InvalidRentalPeriodException`) | POST `http://localhost:8000/api/rentals`<br>Body: `{"customer_id":1,"start_date":"2026-12-13","end_date":"2026-12-10","items":[{"equipment_id":1,"quantity":1}]}` | **422** `{"error":{"type":"InvalidRentalPeriodException","message":"Tanggal selesai (2026-12-10) harus setelah tanggal mulai (2026-12-13).","details":{"start_date":"2026-12-13","end_date":"2026-12-10"}}}` |
| Status tidak boleh berpindah (`InvalidStatusTransitionException`) | PATCH `http://localhost:8000/api/rentals/3/return` (sewa 3 masih `pending`) | **422** `{"error":{"type":"InvalidStatusTransitionException","message":"Status penyewaan tidak boleh berubah dari 'pending' ke 'returned'.","details":{"from":"pending","to":"returned","allowed":["active","cancelled"]}}}` |
| Validasi gagal | POST `http://localhost:8000/api/customers`<br>Body: `{}` | **422** `{"error":{"type":"ValidationException","message":"Data yang dikirim tidak valid.","details":{"name":["The name field is required."],"phone":["The phone field is required."],"email":["The email field is required."]}}}` |
 
---
 
## ERD
 
![ERD](docs/diagram/ERD_Camping_Rental.png)
 
---
 
## Class Diagram
 
Domain dan harga:
 
![Class Diagram Domain](docs/diagram/Class_A.png)
 
Controller, service, dan repository:
 
![Class Diagram Aplikasi](docs/diagram/Class_B.png)
 
Exception:
 
![Class Diagram Exception](docs/diagram/Class_C.png)
 
Sumber PlantUML: `docs/diagram/class-diagram.puml`, `docs/diagram/sequence-create-rental.puml`, `docs/diagram/sequence-return-rental.puml`.
 
---
 
## Tim Pengembang
 
| Nama | NPM | Kontribusi |
| ---- | --- | ---------- |
| [Nur Wahyu Muhtiin Haniv] | [4525210078] | Domain dan data: hierarki Equipment, Rental dan RentalItem, enum, exception, migrasi, seeder, repository database |
| [Uziel Askarillah Saputra] | [4525210075] | Logika dan API: RentalService, strategi harga, controller dan route, unit test, diagram, dokumentasi |