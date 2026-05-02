# Testing Nights Calculation Fix

## Perubahan yang Dilakukan

### 1. **show.blade.php - Ensure format tanggal konsisten**
- Updated button click handler untuk ensure tanggal dikirim dalam format ISO (YYYY-MM-DD)
- Added `toISOString()` conversion supaya tidak tergantung browser locale
- Added console.log untuk debugging saat redirect

### 2. **RoomController.payment() - Improve date parsing**
- Changed dari `Carbon::parse()` ke `Carbon::createFromFormat('Y-m-d', $checkIn)`
- Added fallback untuk compatibility dengan berbagai format
- Added `->startOfDay()` untuk normalize waktu ke midnight
- Improved debug logging untuk track perhitungan nights

### 3. **RoomController.storePayment() - Add logging untuk save**
- Added logging SEBELUM create booking untuk track data yang dikirim
- Added logging SESUDAH create booking untuk verify nights tersimpan

## Langkah Testing

### Step 1: Buka aplikasi dan login
- Buka hotel-online (pastikan sudah login)

### Step 2: Cari kamar
- Buka halaman search/list kamar
- Pilih room yang ingin dipesan

### Step 3: Pesan kamar dengan tanggal spesifik
- Pilih Check-in: **2026-04-05**
- Pilih Check-out: **2026-04-10**
- Verifikasi display menunjukkan "Jumlah malam: 5"
- Click "Pesan Sekarang"

### Step 4: Cek payment page
- Verifikasi bahwa nights di payment page menunjukkan "5"
- Verifikasi total price = harga per malam × 5

### Step 5: Lanjutkan ke checkout
- Pilih payment method (cash)
- Submit form

### Step 6: Cek database
Buka command prompt dan jalankan MySQL query:
```sql
SELECT id, check_in, check_out, nights, total_price, status 
FROM bookings 
ORDER BY id DESC 
LIMIT 1;
```

Pastikan bahwa **nights column menunjukkan 5**, bukan 1.

### Step 7: Cek bookings page
- Login dengan user yang sama
- Buka "Pesanan Saya" atau My Bookings page
- Verifikasi bahwa nights menunjukkan nilai yang benar (5)

## Debug Logs

Jika ada masalah, cek file: `storage/logs/laravel.log`

Log akan menunjukkan:
- Raw check_in dan check_out values
- Parsed dates dalam format Y-m-d H:i:s
- Hasil perhitungan nights (sebelum dan sesudah max(1, nights))
- Data yang dikirim saat create booking
- Nilai nights yang tersimpan di database

### Contoh Log Output yang Benar:
```
[2026-04-XX 12:34:56] local.INFO: Night Calculation Debug {"raw_checkIn":"2026-04-05","raw_checkOut":"2026-04-10","checkInDate_parsed":"2026-04-05 00:00:00","checkOutDate_parsed":"2026-04-10 00:00:00","nights_before_max":5,"nights_calculation":"diffInDays result","nights_after_max":5}

[2026-04-XX 12:34:57] local.INFO: Creating booking with data: {"room_id":1,"check_in":"2026-04-05","check_out":"2026-04-10","total_price":500000,"nights":5,"payment_method":"cash"}

[2026-04-XX 12:34:57] local.INFO: Booking created successfully: {"booking_id":123,"nights":5}
```

## Jika Masih Menunjukkan 1

Kemungkinan penyebab:
1. **Tanggal tidak dikirim dengan benar** - Cek console.log di browser (F12 > Console)
2. **Date format mismatch** - Pastikan format selalu YYYY-MM-DD
3. **Validation gagal** - Cek laravel.log untuk error message
4. **Database column issue** - Jika nights column belum ada, jalankan: `php artisan migrate`
5. **Model fillable missing** - Pastikan Booking model memiliki 'nights' di fillable array

## Rollback (jika diperlukan)

Jika ada error, jalankan:
```bash
php artisan migrate:rollback
# Cek dan perbaiki migration
php artisan migrate
php artisan cache:clear
```

## Selesai!

Setelah testing berhasil, nights calculation seharusnya bekerja dengan benar untuk semua pemesanan yang dibuat mulai sekarang.
