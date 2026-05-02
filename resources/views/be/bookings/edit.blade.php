@extends('layouts.admin-panel')

@section('page-title', 'Ubah Pesanan Kamar')

@push('styles')
<style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .page-header { display: flex; align-items: center; gap: .85rem; margin-bottom: 1.75rem; }
    .back-btn { width: 36px; height: 36px; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.07); color: #8199a5; display: flex; align-items: center; justify-content: center; text-decoration: none; }
    .form-card { background: #fff; border-radius: 18px; box-shadow: 0 2px 14px rgba(0,0,0,.06); padding: 2rem 2.25rem; max-width: 600px; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; font-size: .82rem; font-weight: 600; color: #4a4f6a; margin-bottom: .45rem; }
    .form-control { width: 100%; background: #f7f8fc; border: 1.5px solid #e8eaf2; border-radius: 10px; padding: .7rem 1rem; font-size: .875rem; color: #1a1d2e; }
    .form-control:focus { border-color: #8199a5; box-shadow: 0 0 0 3px rgba(129,153,165,.15); background: #fff; }
    .form-footer { display: flex; gap: .75rem; margin-top: 1rem; }
    .btn-save { background: #8199a5; color: #fff; border: none; border-radius: 10px; padding: .65rem 1.5rem; font-weight: 700; cursor: pointer; }
    .btn-save:hover { background: #6b7f8f; }
    .btn-cancel { background: #f4f6fb; color: #6b6f85; text-decoration: none; border-radius: 10px; padding: .65rem 1.25rem; }
    .error-msg { font-size: .78rem; color: #dc2626; margin-top: .3rem; }
    .price-info { font-size: .75rem; color: #6b7291; margin-top: .3rem; }
    .duration-info { display: inline-block; background: #e3eef5; color: #8199a5; padding: .25rem .5rem; border-radius: 4px; font-size: .75rem; font-weight: 600; margin-left: .5rem; }
</style>
@endpush

@section('content')
    <div class="page-header">
        <a href="{{ route('bookings.index') }}" class="back-btn">&larr;</a>
        <h2>Ubah Pesanan Kamar</h2>
    </div>

    <div class="form-card">
        <form action="{{ route('bookings.update', $booking) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="guest_id">Pelanggan</label>
                <select name="guest_id" id="guest_id" class="form-control" required>
                    <option value="">— Pilih Pelanggan —</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}" {{ old('guest_id', $booking->guest_id) == $guest->id ? 'selected' : '' }}>{{ $guest->name }} ({{ $guest->email }})</option>
                    @endforeach
                </select>
                @error('guest_id') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="room_id">Kamar</label>
                <select name="room_id" id="room_id" class="form-control" required>
                    <option value="">— Pilih Kamar —</option>
                    @foreach($rooms as $room)
                        @php
                            // Perbaikan: Ubah roomType menjadi type agar sesuai dengan relasi model
                            // Perbaikan: Konversi ke (float) untuk memastikan yang dicetak adalah angka murni
                            $price = (float) ($room->price_per_night ?? ($room->type?->price ?? 0));
                        @endphp
                        <option value="{{ $room->id }}" data-price="{{ $price }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>{{ $room->room_number }} ({{ $room->type->name ?? 'Tipe Unknown' }})</option>
                    @endforeach
                </select>
                <div class="price-info">
                    <span id="room-price-display">Harga per malam: -</span>
                </div>
                @error('room_id') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="check_in">Check-in</label>
                <input type="date" id="check_in" name="check_in" class="form-control" value="{{ old('check_in', $booking->check_in->format('Y-m-d')) }}" required>
                @error('check_in') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="check_out">Check-out</label>
                <input type="date" id="check_out" name="check_out" class="form-control" value="{{ old('check_out', $booking->check_out->format('Y-m-d')) }}" required>
                @error('check_out') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="total_price">Total Harga <span class="duration-info" id="duration-info">- hari</span></label>
                <input type="number" step="0.01" id="total_price" name="total_price" class="form-control" value="{{ old('total_price', $booking->total_price) }}" required readonly style="background: #f0f4ff; cursor: not-allowed;">
                <div class="price-info" id="price-breakdown">-</div>
                @error('total_price') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="checked_in" {{ old('status', $booking->status) == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                    <option value="checked_out" {{ old('status', $booking->status) == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                    <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-save">Update Pesanan</button>
                <a href="{{ route('bookings.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>

    <script>
        const roomSelect = document.getElementById('room_id');
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');
        const totalPriceInput = document.getElementById('total_price');
        const roomPriceDisplay = document.getElementById('room-price-display');
        const durationInfo = document.getElementById('duration-info');
        const priceBreakdown = document.getElementById('price-breakdown');

        // Function untuk format rupiah
        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(amount);
        }

        // Function untuk hitung total harga
        function calculateTotal() {
            const roomId = roomSelect.value;
            const checkIn = checkInInput.value;
            const checkOut = checkOutInput.value;

            if (!roomId || !checkIn || !checkOut) {
                totalPriceInput.value = '';
                durationInfo.textContent = '- hari';
                priceBreakdown.textContent = 'Tunggu Anda pilih kamar dan tanggal...';
                return;
            }

            // Get harga per malam dari data attribute
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            const pricePerNight = parseFloat(selectedOption.getAttribute('data-price')) || 0;

            // Hitung jumlah hari
            const checkInDate = new Date(checkIn);
            const checkOutDate = new Date(checkOut);
            const diffTime = checkOutDate - checkInDate;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (diffDays <= 0) {
                totalPriceInput.value = '';
                durationInfo.textContent = '⚠️ Tanggal tidak valid';
                priceBreakdown.textContent = 'Tanggal check-out harus lebih besar dari check-in';
                return;
            }

            // Hitung total
            const total = pricePerNight * diffDays;
            totalPriceInput.value = total.toFixed(2);

            // Update display
            durationInfo.textContent = diffDays + ' hari';
            roomPriceDisplay.textContent = 'Harga per malam: ' + formatRupiah(pricePerNight);
            priceBreakdown.textContent = formatRupiah(pricePerNight) + ' × ' + diffDays + ' hari = ' + formatRupiah(total);
        }

        // Event listeners
        roomSelect.addEventListener('change', function() {
            if (this.value) {
                const selectedOption = this.options[this.selectedIndex];
                const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                roomPriceDisplay.textContent = 'Harga per malam: ' + formatRupiah(price);
            } else {
                roomPriceDisplay.textContent = 'Harga per malam: -';
            }
            calculateTotal();
        });

        checkInInput.addEventListener('change', calculateTotal);
        checkOutInput.addEventListener('change', calculateTotal);

        // Initial calculate jika ada old value
        if (roomSelect.value && checkInInput.value && checkOutInput.value) {
            calculateTotal();
        } else if (roomSelect.value) {
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            roomPriceDisplay.textContent = 'Harga per malam: ' + formatRupiah(price);
        }
    </script>
@endsection