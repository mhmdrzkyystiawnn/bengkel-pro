# Task List - Bengkel Motor Pro Website

## Fase 1 - Bug Kritis (Critical Fixes)
- [x] 1. Fix layout error di booking/index.blade.php (layouts.main -> layouts.app)
- [x] 2. Add $fillable ke Service model
- [x] 3. Add service selection dropdown ke booking form

## Fase 2 - Fitur Booking
- [x] 4. Lindungi route booking (wajib login)
- [x] 5. Buat halaman riwayat booking user
- [x] 6. Tambah fitur lacak status booking

## Fase 3 - Tampilan Professional
- [x] 7. Perbaiki navigasi
- [x] 8. Tingkatkan welcome page (hero section)
- [x] 9. Tambah info kontak & jam buka
- [x] 10. Konsistensi warna & desain

## Fase 4 - Backend
- [x] 11. Add relationship User-Booking
- [x] 12. Perbaiki Service model

## Langkah Selanjutnya (Setup Database)
Jalankan perintah ini di terminal:
```
php artisan migrate
php artisan db:seed --class=ServiceSeeder
```
