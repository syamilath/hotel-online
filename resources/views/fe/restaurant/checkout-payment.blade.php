@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-10">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-500 mb-3">Restaurant Checkout</p>
            <h1 class="text-4xl font-bold text-slate-900 mb-3">Pilih metode pembayaran pesanan</h1>
            <p class="text-lg text-slate-600">Order ID <span class="font-semibold text-slate-900">#{{ $order->id }}</span></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                    <h2 class="text-xl font-bold text-slate-900 mb-6">Ringkasan pesanan</h2>

                    <div class="space-y-4 mb-8">
                        @foreach($order->details as $detail)
                            <div class="flex items-start justify-between gap-4 rounded-2xl border border-slate-200 bg-slate-50/70 px-5 py-4">
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $detail->menu->name }}</h3>
                                    <p class="text-sm text-slate-500">{{ $detail->quantity }}x Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="rounded-2xl bg-slate-900 text-white p-6">
                        <div class="flex items-center justify-between text-sm text-slate-300 mb-2">
                            <span>Total item</span>
                            <span>{{ $order->details->sum('quantity') }} porsi</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-base font-medium text-slate-200">Total pembayaran</span>
                            <span class="text-3xl font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('restaurant.checkout.process') }}" method="POST" id="paymentForm">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                        <div class="flex items-start justify-between gap-4 mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-slate-900">Metode pembayaran</h2>
                                <p class="text-sm text-slate-500 mt-1">Transfer bank manual diganti ke Midtrans agar pilihannya lebih lengkap.</p>
                            </div>
                            <div class="hidden sm:flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Pembayaran aman
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="cursor-pointer block">
                                <input type="radio" name="payment_method" value="cash" class="peer sr-only" checked required>
                                <div class="rounded-2xl border-2 border-slate-200 bg-white p-5 transition peer-checked:border-slate-900 peer-checked:bg-slate-50 hover:border-slate-300">
                                    <div class="flex gap-4">
                                        <div class="mt-1 flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-3">
                                                <h3 class="font-semibold text-slate-900">Bayar di restoran</h3>
                                                <span class="text-xs font-medium text-slate-500">Cash</span>
                                            </div>
                                            <p class="text-sm text-slate-500 mt-1">Pembayaran dilakukan saat pengambilan atau sebelum pesanan disajikan.</p>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <label class="cursor-pointer block">
                                <input type="radio" name="payment_method" value="midtrans" class="peer sr-only" required>
                                <div class="rounded-2xl border-2 border-slate-200 bg-white p-5 transition peer-checked:border-blue-600 peer-checked:bg-blue-50/60 hover:border-slate-300">
                                    <div class="flex gap-4">
                                        <div class="mt-1 flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-3">
                                                <h3 class="font-semibold text-slate-900">Midtrans</h3>
                                                <span class="text-xs font-medium text-blue-700">Online</span>
                                            </div>
                                            <p class="text-sm text-slate-500 mt-1">Satu gateway untuk berbagai pilihan pembayaran tanpa upload bukti transfer manual.</p>
                                            <div class="mt-4 flex flex-wrap gap-2 text-xs">
                                                <span class="rounded-full bg-white px-3 py-1 font-medium text-slate-700 border border-slate-200">Transfer bank / VA</span>
                                                <span class="rounded-full bg-white px-3 py-1 font-medium text-slate-700 border border-slate-200">QRIS & e-wallet</span>
                                                <span class="rounded-full bg-white px-3 py-1 font-medium text-slate-700 border border-slate-200">Kartu debit / kredit</span>
                                                <span class="rounded-full bg-white px-3 py-1 font-medium text-slate-700 border border-slate-200">Gerai & cicilan</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <button type="submit" id="submitBtn" class="w-full mt-8 rounded-2xl bg-slate-900 px-6 py-4 text-sm font-semibold uppercase tracking-[0.2em] text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
                            Lanjutkan pembayaran
                        </button>
                    </div>
                </form>
            </div>

            <div>
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sticky top-24">
                    <h3 class="text-lg font-bold text-slate-900 mb-5">Yang tersedia di Midtrans</h3>
                    <div class="space-y-4 text-sm text-slate-600">
                        <div class="flex gap-3">
                            <span class="mt-0.5 text-blue-600"><i class="fas fa-university"></i></span>
                            <span>Transfer bank dan virtual account dari berbagai bank.</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="mt-0.5 text-blue-600"><i class="fas fa-qrcode"></i></span>
                            <span>QRIS dan e-wallet seperti GoPay, ShopeePay, atau metode lain yang aktif.</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="mt-0.5 text-blue-600"><i class="fas fa-credit-card"></i></span>
                            <span>Kartu debit dan kredit dengan proses pembayaran lebih praktis.</span>
                        </div>
                        <div class="flex gap-3">
                            <span class="mt-0.5 text-blue-600"><i class="fas fa-shield-alt"></i></span>
                            <span>Status pembayaran otomatis terhubung ke pesanan restoran Anda.</span>
                        </div>
                    </div>

                    <div class="mt-8 rounded-2xl bg-slate-50 border border-slate-200 p-5">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400 mb-2">Catatan</p>
                        <p class="text-sm text-slate-600">Setelah memilih Midtrans, Anda akan diarahkan ke popup pembayaran untuk menentukan metode final yang ingin dipakai.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('paymentForm').addEventListener('submit', function () {
    const btn = document.getElementById('submitBtn');

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses';
    }
});
</script>
@endsection
