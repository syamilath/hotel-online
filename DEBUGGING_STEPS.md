# Debugging Nights Calculation - Step-by-Step Guide

## 📋 Masalah
Nights menunjukkan **1 malam** padahal seharusnya menunjukkan jumlah hari yang benar (contoh: 2026-04-15 hingga 2026-04-28 = **13 malam**)

## 🔍 Debugging yang Sudah Ditambahkan

### 1. **JavaScript Console Logging** (show.blade.php)
- `updateTotal()` function sekarang log details tentang perhitungan nights
- Book button click handler sekarang log dates yang dikirim ke server
- Log juga termasuk client-side calculated nights untuk comparison

### 2. **PHP Server Logging** (RoomController.php)
- Log incoming request data (check_in, check_out, url)
- Log parsed dates dengan format lengkap
- Log nights calculation dengan dua methods: `diffInDays()` dan `diff().days`
- Log data sebelum dan sesudah create booking

### 3. **Debug Route** (routes/web.php)
- Route `/debug/nights` untuk test calculation secara independent
- Format: `http://localhost:8000/debug/nights`
- Menampilkan perhitungan untuk dates 2026-04-15 hingga 2026-04-28

## 🧪 Testing Steps

### Step 1: Buka Developer Tools
```
Tekan F12 di browser
Buka tab "Console"
```

### Step 2: Navigasi ke Room Detail Page
```
Buka halaman detail kamar
```

### Step 3: Pilih Tanggal Test
```
Check-in: 2026-04-15
Check-out: 2026-04-28
Expected nights: 13
```

### Step 4: Amati Perubahan Display
```
Lihat di page apakah nights berubah menjadi 13
Jika bukan, ada masalah di updateTotal() function
```

### Step 5: Lanjutkan Pemesanan
```
Click "Pesan Sekarang"
Perhatikan console.log output di developer tools
```

### Step 6: Cek Console Logs
```
Di console, Anda seharusnya melihat:

[Book button clicked]
- checkInValue: "2026-04-15"
- checkOutValue: "2026-04-28"
- checkInEmpty: false
- checkOutEmpty: false

[updateTotal()]
- checkInInput: "2026-04-15"
- checkOutInput: "2026-04-28"
- diffDays: 13
- nights: 13

[Sending to payment page]
- checkIn: "2026-04-15"
- checkOut: "2026-04-28"
- clientNights: 13
- paymentUrl: ".../payment?check_in=2026-04-15&check_out=2026-04-28"
```

### Step 7: Cek Payment Page
```
Payment page should display: 13 malam
dan Total: Rp 800,000 × 13 = Rp 10,400,000

Jika masih "1 malam", masalah ada di server-side calculation
```

### Step 8: Check Laravel Logs
```
Buka: storage/logs/laravel.log
Cari: "=== PAYMENT PAGE REQUEST ===" dan "Night Calculation Debug"

Perhatikan:
1. Apakah dates diterima dengan benar oleh server?
2. Apakah dates di-parse dengan benar?
3. Apa hasil nights_diffInDays vs nights_diff_method?
```

### Step 9: Submit Payment
```
Lanjutkan ke payment processing
Isikan payment details dan submit
```

### Step 10: Check Database
```
Buka MySQL command line atau tool seperti HeidiSQL

SELECT id, check_in, check_out, nights FROM bookings ORDER BY id DESC LIMIT 1;

Apakah nights column berisi nilai yang benar (13)?
```

## 📊 Log Output Examples

### Expected Console Log (Correct):
```
updateTotal(): {
  checkInInput: "2026-04-15"
  checkOutInput: "2026-04-28"
  checkIn: Date object: Sat Apr 15 2026
  checkOut: Date object: Fri Apr 28 2026
  diffMs: 1123200000
  diffDays: 13
  nights: 13
}

Sending to payment page: {
  checkIn: "2026-04-15"
  checkOut: "2026-04-28"
  clientNights: 13
}
```

### Expected PHP Log (Correct):
```
[2026-04-XX XX:XX:XX] local.INFO: === PAYMENT PAGE REQUEST === {
  "all_params": {"check_in":"2026-04-15","check_out":"2026-04-28"},
  "room_id": 1
}

[2026-04-XX XX:XX:XX] local.INFO: Night Calculation Debug {
  "raw_checkIn": "2026-04-15",
  "raw_checkOut": "2026-04-28",
  "checkInDate_parsed": "2026-04-15 00:00:00",
  "checkOutDate_parsed": "2026-04-28 00:00:00",
  "nights_diffInDays": 13,
  "nights_diff_method": 13,
  "nights_after_max": 13
}

[2026-04-XX XX:XX:XX] local.INFO: Booking created successfully {
  "booking_id": 123,
  "nights": 13
}
```

## 🐛 Troubleshooting

### Jika Console Log Menunjukkan nights = 1:
**Problem**: JavaScript updateTotal() tidak menghitung dengan benar
- Pastikan dates sudah dipilih sebelum click book button
- Check format input type="date" - harus ISO format YYYY-MM-DD
- Reload page jika script belum loaded

### Jika Server Log Menunjukkan nights = 0 atau negatif:
**Problem**: Carbon diffInDays() returning unexpected value
- Check apakah dates di-parse dengan benar
- Verify timezone settings di config/app.php
- Check Carbon version compatibility

### Jika Database Menunjukkan nights = 1:
**Problem**: Database constraint atau validation gagal
- Verify bookings table punya nights column (run migration)
- Check Booking model fillable array includes 'nights'
- Verify validation rule tidak strict

## 🔧 Quick Fixes

### Clear Cache & Logs:
```bash
php artisan cache:clear
php artisan route:cache
rm storage/logs/laravel.log
```

### Re-run Migration:
```bash
php artisan migrate:refresh --path=database/migrations/2026_04_05_add_nights_to_bookings_table.php
```

### Check Booking Model:
```bash
grep -n "nights" app/Models/Booking.php
# Should show 'nights' in fillable array and timestamps
```

## 📍 Files Modified

1. `resources/views/fe/rooms/show.blade.php` - Improved JavaScript logging
2. `app/Http/Controllers/Frontend/RoomController.php` - Enhanced logging
3. `routes/web.php` - Added debug endpoint
4. `resources/views/fe/rooms/payment.blade.php` - No changes (displays via PHP)

## ✅ Next Steps

Setelah selesai testing dan identify masalahnya:

1. **Jika problem di JavaScript**: Perbaiki updateTotal() atau date parsing logic
2. **Jika problem di PHP**: Perbaiki Carbon calculation atau date format handling
3. **Jika problem di Database**: Verify migration dan model configuration
4. **Jika semua bekerja**: REMOVE debug route dari routes/web.php

---

**Note**: Debug route `/debug/nights` harus dihapus dari production!
