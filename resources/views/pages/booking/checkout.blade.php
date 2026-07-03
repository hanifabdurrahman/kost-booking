@extends('layouts.homeLayout')

@section('content')
@php
    $subtotal = $room->price_per_month * $transaction['duration'];
    $tax = $subtotal * 0.11;
    $insurance = $subtotal * 0.01;
    $total = $subtotal + $tax + $insurance;
    $downPayment = $total * 0.3;
@endphp

<main class="max-w-container-max mx-auto px-4 sm:px-8 py-8 md:py-xl">
    <div class="mb-10 md:mb-xxl max-w-3xl mx-auto px-2">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-lg">
                    <span class="material-symbols-outlined text-[18px] md:text-[24px]">check</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-xs md:text-label-md text-primary font-bold hidden sm:inline">Choose Room</span>
            </div>

            <div class="h-[2px] w-4 md:flex-1 bg-primary mx-2 md:mx-3"></div>

            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-lg">
                    <span class="material-symbols-outlined text-[18px] md:text-[24px]">check</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-xs md:text-label-md text-primary font-bold hidden sm:inline">Information</span>
            </div>

            <div class="h-[2px] w-4 md:flex-1 bg-primary mx-2 md:mx-3"></div>

            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full border-2 border-primary bg-primary text-on-primary flex items-center justify-center ring-4 ring-primary/20">
                    <span class="font-label-md text-sm md:text-label-md">3</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-sm md:text-label-md text-primary font-bold">Checkout</span>
            </div>

            <div class="h-[2px] w-4 md:flex-1 bg-border mx-2 md:mx-3"></div>

            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full border-2 border-border bg-surface flex items-center justify-center text-text-muted">
                    <span class="font-label-md text-sm md:text-label-md">4</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-xs md:text-label-md text-text-muted hidden sm:inline">Payment</span>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:grid lg:grid-cols-12 gap-8 lg:gap-xl">
        <div class="order-last lg:order-first lg:col-span-7 xl:col-span-8 space-y-6 md:space-y-xl">
            <section class="bg-white rounded-2xl border border-border p-5 md:p-6 flex flex-col sm:flex-row gap-5 shadow-sm">
                <div class="w-full sm:w-32 h-48 sm:h-32 rounded-xl overflow-hidden shrink-0">
                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . ($room->images->first()->image ?? $boardingHouse->thumbnail)) }}" alt="{{ $boardingHouse->name }}">
                </div>
                <div class="flex flex-col justify-center">
                    <span class="bg-secondary-container/70 text-on-secondary-container text-[10px] uppercase tracking-wider font-bold px-2.5 py-1 rounded w-max mb-2">Verified Property</span>
                    <h2 class="text-xl md:text-headline-md font-bold text-on-surface">{{ $boardingHouse->name }}</h2>
                    <div class="flex items-center text-text-muted gap-1 mt-1">
                        <span class="material-symbols-outlined text-sm">location_on</span>
                        <span class="text-sm md:text-body-md">{{ $boardingHouse->city->name }}</span>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-surface rounded-xl p-5 border border-border">
                    <div class="flex items-center gap-3 mb-3 text-primary">
                        <span class="material-symbols-outlined">king_bed</span>
                        <h3 class="font-label-md text-label-md uppercase tracking-tight">Tipe Kamar</h3>
                    </div>
                    <p class="text-lg md:text-headline-md font-bold">{{ $room->name }}</p>
                    <p class="text-text-muted text-sm md:text-body-md">{{ $room->room_type ?? 'Standard' }} &bull; {{ $room->square_feet }} sqft</p>
                </div>

                <div class="bg-surface rounded-xl p-5 border border-border">
                    <div class="flex items-center gap-3 mb-3 text-primary">
                        <span class="material-symbols-outlined">person</span>
                        <h3 class="font-label-md text-label-md uppercase tracking-tight">Info Pelanggan</h3>
                    </div>
                    <p class="text-lg md:text-headline-md font-bold">{{ $transaction['name'] }}</p>
                    <p class="text-text-muted text-sm md:text-body-md">{{ $transaction['email'] }}</p>
                </div>

                <div class="bg-surface rounded-xl p-5 border border-border sm:col-span-2">
                    <div class="flex items-center gap-3 mb-3 text-primary">
                        <span class="material-symbols-outlined">calendar_today</span>
                        <h3 class="font-label-md text-label-md uppercase tracking-tight">Durasi Sewa</h3>
                    </div>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-lg md:text-headline-md font-bold">{{ \Carbon\Carbon::parse($transaction['start_date'])->isoFormat('D MMMM YYYY') }}</p>
                            <p class="text-text-muted text-sm md:text-body-md">Check-in (dari 14:00)</p>
                        </div>
                        <div class="hidden sm:block h-10 w-px bg-border"></div>
                        <div class="sm:text-right">
                            <p class="text-lg md:text-headline-md font-bold">{{ \Carbon\Carbon::parse($transaction['start_date'])->addMonths(intval($transaction['duration']))->isoFormat('D MMMM YYYY') }}</p>
                            <p class="text-text-muted text-sm md:text-body-md">Check-out (sampai 12:00)</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('booking.payment', ['slug' => $boardingHouse->slug]) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <h3 class="text-lg md:text-headline-md font-bold px-1">Pilih Metode Pembayaran</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="relative flex items-center p-4 border border-border rounded-xl cursor-pointer hover:bg-surface-container-low transition-all group has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="radio" name="payment_methods" value="down_payment" class="hidden peer" checked>
                            <div class="w-5 h-5 border-2 border-border rounded-full flex items-center justify-center peer-checked:border-primary peer-checked:bg-primary transition-all shrink-0">
                                <div class="w-2 h-2 bg-white rounded-full scale-0 peer-checked:scale-100 transition-transform"></div>
                            </div>
                            <div class="ml-4 flex-grow">
                                <span class="font-label-md text-label-md block">Down Payment</span>
                                <span class="text-xs text-text-muted">Bayar 30% sekarang</span>
                            </div>
                            <span class="font-bold text-primary text-sm">Rp {{ number_format($downPayment, 0, ',', '.') }}</span>
                        </label>

                        <label class="relative flex items-center p-4 border border-border rounded-xl cursor-pointer hover:bg-surface-container-low transition-all group has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="radio" name="payment_methods" value="full_payment" class="hidden peer">
                            <div class="w-5 h-5 border-2 border-border rounded-full flex items-center justify-center peer-checked:border-primary peer-checked:bg-primary transition-all shrink-0">
                                <div class="w-2 h-2 bg-white rounded-full scale-0 peer-checked:scale-100 transition-transform"></div>
                            </div>
                            <div class="ml-4 flex-grow">
                                <span class="font-label-md text-label-md block">Bayar Lunas</span>
                                <span class="text-xs text-text-muted">Bayar penuh sekarang</span>
                            </div>
                            <span class="font-bold text-primary text-sm">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-center gap-4 py-4 mt-6 border-t border-border opacity-70">
                    <p class="text-xs text-text-muted uppercase tracking-widest font-semibold">Secured by</p>
                    <span class="text-sm font-bold text-text-muted tracking-wider">Midtrans</span>
                    <div class="h-4 w-px bg-border"></div>
                    <div class="flex gap-2 items-center">
                        <span class="material-symbols-outlined text-sm text-secondary">verified_user</span>
                        <span class="text-[10px] text-text-muted font-bold uppercase">PCI DSS Compliant</span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary text-on-primary py-4 rounded-xl font-bold text-lg shadow-lg shadow-primary/20 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] transition-all flex items-center justify-center gap-3 mt-6">
                    Pay Now
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                <p class="text-center text-[11px] text-text-muted mt-4 px-4">
                    By clicking "Pay Now", you agree to our
                    <a class="text-primary underline hover:no-underline" href="#">Terms of Service</a> and
                    <a class="text-primary underline hover:no-underline" href="#">Cancellation Policy</a>.
                </p>
            </form>
        </div>

        <aside class="order-first lg:order-last lg:col-span-5 xl:col-span-4">
            <div class="sticky top-24 space-y-6">
                <div class="bg-white rounded-2xl border border-border shadow-xl p-6 md:p-8">
                    <h3 class="text-lg md:text-headline-md font-bold mb-6">Detail Pembayaran</h3>

                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between items-center">
                            <span class="text-text-muted text-sm md:text-body-md">Harga per bulan</span>
                            <span class="font-label-md text-label-md">Rp {{ number_format($room->price_per_month, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-text-muted text-sm md:text-body-md">Durasi</span>
                            <span class="font-label-md text-label-md">{{ $transaction['duration'] }} Month</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-text-muted text-sm md:text-body-md">Subtotal</span>
                            <span class="font-label-md text-label-md">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-text-muted text-sm md:text-body-md">PPN 11%</span>
                            <span class="font-label-md text-label-md">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-text-muted text-sm md:text-body-md">Asuransi 1%</span>
                            <span class="font-label-md text-label-md">Rp {{ number_format($insurance, 0, ',', '.') }}</span>
                        </div>

                        <div class="pt-5 mt-2 border-t border-border flex justify-between items-start sm:items-end gap-4">
                            <div class="flex-1">
                                <span id="summary-total-label" class="font-label-md text-sm md:text-label-md text-primary uppercase block leading-snug mb-1 md:mb-0">
                                    Total Bayar (DP 30%)
                                </span>
                                <span class="text-[10px] text-text-muted block mt-0.5">Termasuk semua pajak yang berlaku</span>
                            </div>

                            <div class="text-right shrink-0">
                                <span id="summary-total" class="text-xl md:text-2xl font-bold text-on-surface whitespace-nowrap block">
                                    Rp {{ number_format($downPayment, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="font-label-md text-label-md block mb-2">Punya kode promo?</label>
                        <div class="flex gap-2">
                            <input class="flex-grow bg-surface border border-border rounded-xl px-4 py-2.5 text-sm outline-none focus:border-primary transition-all" placeholder="Enter code" type="text">
                            <button type="button" class="bg-surface-variant text-on-surface-variant px-4 py-2.5 rounded-xl font-label-md hover:bg-outline-variant transition-colors cursor-default">Apply</button>
                        </div>
                    </div>

                </div>

                <div class="bg-primary-container/5 rounded-2xl p-6 border border-primary/10 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-primary">support_agent</span>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md text-on-surface">Butuh bantuan ?</h4>
                        <p class="text-sm text-text-muted mb-3">Layanan kami tersedia 24/7 untuk membantu Anda.</p>
                        <button type="button" class="text-primary font-bold text-sm hover:underline cursor-default">Hubungi kami</button>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</main>
@endsection

@section('scripts')
<script>
    // Ambil data PHP ke dalam variabel JavaScript
    const fullPaymentAmount = {{ $total }};
    const downPaymentAmount = {{ $downPayment }};

    // Ambil elemen DOM yang akan diubah
    const summaryTotalEl = document.getElementById('summary-total');
    const summaryTotalLabelEl = document.getElementById('summary-total-label');

    // Fungsi untuk memformat angka menjadi format Rupiah standar (contoh: 1.500.000)
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID').format(number);
    };

    // Event listener untuk perubahan pilihan metode pembayaran
    document.querySelectorAll('input[name="payment_methods"]').forEach(input => {
        input.addEventListener('change', (e) => {
            if (e.target.value === 'down_payment') {
                // Ubah text menjadi harga DP
                summaryTotalEl.innerText = 'Rp ' + formatRupiah(downPaymentAmount);
                summaryTotalLabelEl.innerText = 'Total Payment (DP 30%)';
            } else if (e.target.value === 'full_payment') {
                // Ubah text menjadi harga Full
                summaryTotalEl.innerText = 'Rp ' + formatRupiah(fullPaymentAmount);
                summaryTotalLabelEl.innerText = 'Total Payment (Full)';
            }
        });
    });
</script>
@endsection
