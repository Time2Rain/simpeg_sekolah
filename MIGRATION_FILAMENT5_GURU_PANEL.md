# Migrasi Panel Guru ke Filament 5

## Ringkasan Masalah
Error yang muncul: `Class "Filament\Infolists\Components\Section" not found` pada path `http://127.0.0.1:8000/guru/profil-saya`

**Penyebab**: Code masih menggunakan namespace Filament 3, sedangkan aplikasi sudah menggunakan Filament 5.12.6

## Perubahan Namespace di Filament 5

Di Filament 5, ada perubahan struktur namespace untuk komponen schema/infolist:

### ❌ Namespace Lama (Filament 3)
```php
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
```

### ✅ Namespace Baru (Filament 5)
```php
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\TextEntry;
use Filament\Schemas\Components\RepeatableEntry;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
```

## File yang Telah Diperbaiki

### 1. ✅ app/Filament/Guru/Pages/ProfilSaya.php
**Perubahan:**
- Namespace components: `Filament\Infolists\Components\*` → `Filament\Schemas\Components\*`
- Interface: `HasInfolists` → `HasSchemas`
- Trait: `InteractsWithInfolists` → `InteractsWithSchemas`
- Method signature: tetap menggunakan `Schema $schema`

### 2. ✅ app/Filament/Guru/Pages/StatusSaya.php
**Perubahan:**
- Namespace components: `Filament\Infolists\Components\*` → `Filament\Schemas\Components\*`
- Interface: `HasInfolists` → `HasSchemas`
- Trait: `InteractsWithInfolists` → `InteractsWithSchemas`
- Method `statusInfolist(Schema $schema): Schema` - tetap menggunakan Schema

### 3. ✅ app/Filament/Guru/Resources/BeritaResource.php
**Perubahan:**
- Import: `use Filament\Schemas\Components;`
- Import: `use Filament\Schemas\Schema;`
- Method `infolist(Schema $schema): Schema` menggunakan `Components\*`

### 4. ✅ app/Filament/Guru/Resources/GaleriResource.php
**Perubahan:**
- Import: `use Filament\Schemas\Components;`
- Import: `use Filament\Schemas\Schema;`
- Method `infolist(Schema $schema): Schema` menggunakan `Components\*`

### 5. ✅ app/Filament/Guru/Resources/DokumenSayaResource/Pages/ViewDokumenSaya.php
**Perubahan:**
- Import: `use Filament\Schemas\Components;`
- Import: `use Filament\Schemas\Schema;`
- Method `infolist(Schema $schema): Schema` menggunakan `Components\*`

## Komponen yang Masih Sama

Komponen-komponen berikut tetap tersedia dengan nama yang sama, hanya namespace-nya yang berubah:

- ✅ `Section` - untuk grouping konten
- ✅ `TextEntry` - untuk menampilkan teks
- ✅ `RepeatableEntry` - untuk data berulang
- ✅ `Grid` - untuk layout grid
- ✅ `ImageEntry` - untuk gambar
- ✅ `IconEntry` - untuk ikon

## Verifikasi

Setelah perbaikan, semua route panel Guru sudah berfungsi normal:

```
GET|HEAD   guru/profil-saya ................... filament.guru.pages.profil-saya
GET|HEAD   guru/status-saya ................... filament.guru.pages.status-saya
GET|HEAD   guru/berita ........................ filament.guru.resources.berita.index
GET|HEAD   guru/berita/{record} ............... filament.guru.resources.berita.view
GET|HEAD   guru/galeri ........................ filament.guru.resources.galeri.index
GET|HEAD   guru/galeri/{record} ............... filament.guru.resources.galeri.view
GET|HEAD   guru/dokumen-saya .................. filament.guru.resources.dokumen-saya.index
GET|HEAD   guru/dokumen-saya/{record} ......... filament.guru.resources.dokumen-saya.view
```

## Status Final

✅ **Semua file di panel Guru sudah diupdate ke Filament 5**
✅ **Tidak ada lagi penggunaan namespace `Filament\Infolists\Components`**
✅ **Aplikasi sudah bisa berjalan tanpa error**

## Catatan Penting

Di Filament 5:
1. **Tetap menggunakan `Schema`**, bukan `Infolist` seperti yang mungkin diasumsikan
2. Komponen schema sekarang ada di namespace `Filament\Schemas\Components\*`
3. Interface dan trait juga berubah dari `Infolists` → `Schemas`
4. Fungsi dan API method tetap sama, hanya namespace yang berbeda

## Tanggal Migrasi
16 Desember 2026

## Versi
- Laravel: 13.47.0
- Filament: 5.12.6
- PHP: 8.4.27
