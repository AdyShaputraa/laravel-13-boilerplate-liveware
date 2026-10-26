# Dokumentasi Penggunaan Ulang Modul CRUD (Items)

Modul `Items` ini disediakan sebagai **referensi** yang dapat disalin dan disesuaikan secara manual untuk entitas lain di proyek ini. Bukan CRUD generator otomatis.

## Struktur File Modul Items

| Tipe | Path | Keterangan |
|---|---|---|
| Migration | `database/migrations/*_create_items_table.php` | Skema tabel `items` |
| Model | `app/Models/Item.php` | Model Eloquent dengan `$fillable` dan cast `is_active` |
| Factory | `database/factories/ItemFactory.php` | Factory untuk testing/seeding |
| Routes | `routes/web.php` | Full-page Livewire routes di dalam group `auth`, `verified` |
| Views/Components | `resources/views/pages/items/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php` | Komponen full-page Livewire (file view berisi class inline) menggunakan Flux UI |
| Navigasi | `resources/views/layouts/app/sidebar.blade.php`, `resources/views/layouts/app/header.blade.php` | Menu `Items` ditambahkan ke sidebar dan header |

## Hubungan

1. Migration mendefinisikan tabel `items`
2. Model `Item` digunakan oleh komponen Livewire
3. Route `Route::livewire()` mengarahkan ke komponen di namespace `pages::items.*`
4. Komponen merender view full-page dengan layout aplikasi yang ada

## Cara Menyalin Modul untuk Entitas Baru

Misalnya entitas `Products`:

1. **Buat migration** baru untuk tabel `products` (ikuti pola konvensi timestamp)
2. **Buat model** `app/Models/Product.php` dengan `$fillable` dan casts yang sesuai
3. **Buat factory** `database/factories/ProductFactory.php` jika dibutuhkan untuk test
4. **Buat direktori view** `resources/views/pages/products/`
5. **Salin dan sesuaikan** file `index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`:
   - Ganti nama model (`Item` -> `Product`)
   - Sesuaikan field, validasi, dan tampilan tabel/form
   - Sesuaikan route name (`items.*` -> `products.*`)
6. **Tambahkan route** di `routes/web.php` dengan pola yang sama
7. **Tambahkan menu** di sidebar dan header
8. **Buat test** di `tests/Feature/Products/` mengikuti pola test Items

## Cara Mengganti Nama Model dan Tabel

- Ubah nama class model dan `$table` jika perlu (default mengikuti plural)
- Sesuaikan referensi di migration, factory, komponen, dan test
- Pastikan foreign key/relasi ikut disesuaikan

## Cara Menyesuaikan Field dan Validasi

- **Create**: tambahkan aturan validasi di method `save()`
- **Update**: gunakan `Rule::unique('table', 'column')->ignore($model->id)` untuk field unik (seperti contoh `code`)
- **Tabel**: tambahkan kolom di `flux:table.columns` dan `flux:table.row`
- **Form**: tambahkan input/field Flux UI yang sesuai

## Cara Menambahkan Menu Sidebar

Tambahkan `flux:sidebar.item` di `resources/views/layouts/app/sidebar.blade.php` (dan bisa juga di header untuk desktop/mobile sesuai pola yang ada). Gunakan `:current="request()->routeIs('products.*')"` agar menu aktif saat berada di modul terkait.

## Cara Menggunakan Search, Filter, dan Pagination

Contoh pola yang digunakan di `index`:

- `WithPagination` trait
- Property `$search` dan `$status` dengan `updatingSearch()` / `updatingStatus()` memanggil `$this->resetPage()`
- Query dibangun dengan `where` untuk search (multi-kolom) dan filter
- `->paginate(10)` dan render `{{ $items->links() }}`

## Cara Menulis Test untuk Modul Baru

Ikuti pola `tests/Feature/Items/ItemCrudTest.php`:

- Gunakan `RefreshDatabase`
- Buat user dengan factory dan `actingAs()`
- Test akses guest (redirect ke login)
- Test index/create/update/delete
- Test validasi wajib dan unique
- Test unique saat update (kode tidak berubah harus diizinkan)
- Test search, filter, pagination
- Test record tidak ditemukan (404)
- Untuk komponen Livewire, bisa pakai `Livewire::test(...)` atau test melalui HTTP sesuai pola yang konsisten

## Cara Menjalankan Migration dan Test melalui Sail

Karena PHP lokal di Windows bisa lebih rendah dari requirement project, disarankan menggunakan Docker Sail.

```bash
# Build/start services (jika belum)
./vendor/bin/sail up -d

# Jalankan migration
./vendor/bin/sail artisan migrate

# Jalankan test
./vendor/bin/sail artisan test
# atau
./vendor/bin/sail test
```

## Catatan

- Modul ini adalah **referensi yang disalin dan disesuaikan secara manual**, bukan CRUD generator otomatis.
- Selalu gunakan validasi server-side dan pastikan output Blade di-escape dengan benar.
- Gunakan konfirmasi (`wire:confirm`) untuk aksi destruktif.
- Terapkan middleware `auth` dan `verified` sesuai kebutuhan halaman.
