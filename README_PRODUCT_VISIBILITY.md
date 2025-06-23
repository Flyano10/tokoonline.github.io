# Fitur Product Visibility

## Deskripsi
Fitur ini memungkinkan admin untuk mengontrol visibility product berdasarkan status login user. User yang belum login hanya dapat melihat product yang ditandai sebagai "public", sedangkan user yang sudah login dapat melihat semua product.

## Perubahan yang Dibuat

### 1. Database Migration
- Menambahkan field `is_public` (boolean) ke tabel `shop_products`
- Field ini memiliki default value `true`

### 2. Model Product
- Menambahkan `is_public` ke fillable array di `Modules/Shop/Entities/Product.php`

### 3. ProductRepository
- Memodifikasi method `findAll()` untuk filter product berdasarkan status login
- Memodifikasi method `findBySKU()` dan `findByID()` untuk filter product berdasarkan status login
- Jika user belum login: hanya tampilkan product dengan `is_public = true`
- Jika user sudah login: tampilkan semua product

### 4. ProductController
- Menambahkan informasi status login (`isLoggedIn`) ke data yang dikirim ke view
- Menambahkan informasi jumlah product (`totalProducts`) ke data yang dikirim ke view

### 5. Views
- **Product Index**: Menambahkan pesan informasi tentang status login dan jumlah product
- **Product Category**: Menambahkan pesan informasi tentang status login untuk kategori tertentu
- **Admin Product Create**: Menambahkan checkbox untuk mengatur visibility product
- **Admin Product Update**: Menambahkan checkbox untuk mengatur visibility product
- **Admin Product Index**: Menambahkan kolom Visibility dengan badge Public/Private

### 6. Seeder
- Membuat `ProductVisibilitySeeder` untuk mengatur visibility product secara otomatis
- 70% product akan ditandai sebagai public (untuk user yang belum login)
- 30% product akan ditandai sebagai private (hanya untuk user yang login)

## Cara Penggunaan

### Untuk Admin
1. **Membuat Product Baru**: 
   - Centang checkbox "Tampilkan untuk user yang belum login (Public)" jika ingin product terlihat oleh semua pengunjung
   - Jika tidak dicentang, product hanya akan terlihat oleh user yang login

2. **Mengedit Product**:
   - Di halaman edit product, admin dapat mengubah visibility product
   - Perubahan akan langsung berlaku

3. **Melihat Status Visibility**:
   - Di halaman list product, kolom "Visibility" akan menampilkan badge "Public" atau "Private"

### Untuk User
1. **User yang Belum Login**:
   - Hanya dapat melihat product yang ditandai sebagai public
   - Akan melihat pesan informasi yang mengajak untuk login
   - Jumlah product yang ditampilkan terbatas

2. **User yang Sudah Login**:
   - Dapat melihat semua product (public dan private)
   - Akan melihat pesan selamat datang
   - Jumlah product yang ditampilkan lengkap

## Pesan Informasi

### Untuk User yang Belum Login
```
Info: Anda melihat X produk yang tersedia untuk umum. Login untuk melihat semua produk.
```

### Untuk User yang Sudah Login
```
Selamat datang! Anda dapat melihat semua X produk yang tersedia.
```

## File yang Dimodifikasi
1. `database/migrations/2025_06_23_043902_add_is_public_to_shop_products_table.php`
2. `Modules/Shop/Entities/Product.php`
3. `Modules/Shop/Repositories/Front/ProductRepository.php`
4. `Modules/Shop/Http/Controllers/ProductController.php`
5. `resources/views/themes/indotoko/products/index.blade.php`
6. `resources/views/themes/indotoko/products/category.blade.php`
7. `app/Livewire/Admin/Product/ProductCreate.php`
8. `resources/views/livewire/admin/product/product-create.blade.php`
9. `app/Livewire/Admin/Product/ProductUpdate.php`
10. `resources/views/livewire/admin/product/product-update.blade.php`
11. `resources/views/livewire/admin/product/product-index.blade.php`
12. `database/seeders/ProductVisibilitySeeder.php`
13. `database/seeders/DatabaseSeeder.php`

## Menjalankan Migration dan Seeder
```bash
php artisan migrate
php artisan db:seed --class=ProductVisibilitySeeder
```

## Catatan
- Fitur ini tidak mempengaruhi product yang sudah ada jika migration belum dijalankan
- Semua product yang sudah ada akan otomatis ditandai sebagai public (is_public = true)
- Seeder akan mengatur ulang visibility product sesuai dengan aturan 70% public, 30% private 