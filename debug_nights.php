<?php

use Carbon\Carbon;

// Test 1: Check with exact dates from screenshot
echo "Test 1: Dates from screenshot\n";
$checkIn = "2026-04-05";
$checkOut = "2026-04-10";

$checkInDate = Carbon::parse($checkIn);
$checkOutDate = Carbon::parse($checkOut);
$nights = $checkOutDate->diffInDays($checkInDate);

echo "Check-in: $checkIn\n";
echo "Check-out: $checkOut\n";
echo "Nights (diffInDays): $nights\n";
echo "Nights (max(1, nights)): " . max(1, $nights) . "\n\n";

// Test 2: Check another format
echo "Test 2: Check with different format\n";
$checkIn2 = "04-05-2026";
$checkOut2 = "04-10-2026";
try {
    $checkInDate2 = Carbon::parse($checkIn2);
    $checkOutDate2 = Carbon::parse($checkOut2);
    $nights2 = $checkOutDate2->diffInDays($checkInDate2);
    echo "Check-in: $checkIn2 → Parsed as: " . $checkInDate2->format('Y-m-d') . "\n";
    echo "Check-out: $checkOut2 → Parsed as: " . $checkOutDate2->format('Y-m-d') . "\n";
    echo "Nights: $nights2\n";
} catch (Exception $e) {
    echo "Parse Error: " . $e->getMessage() . "\n";
}
