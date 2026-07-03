@extends('layouts.homeLayout')

@section('content')
<main class="max-w-container-max mx-auto px-4 sm:px-8 py-8 md:py-xl">
    <!-- Stepper Navigation -->
    <div class="mb-10 md:mb-xxl max-w-3xl mx-auto px-2">
        <div class="flex items-center justify-between w-full">
            <!-- Step 1: Choose Room -->
            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-lg">
                    <span class="material-symbols-outlined text-[18px] md:text-[24px]">check</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-xs md:text-label-md text-primary font-bold hidden sm:inline">Choose Room</span>
            </div>

            <div class="h-[2px] w-4 md:flex-1 bg-primary mx-2 md:mx-3 transition-all"></div>

            <!-- Step 2: Information (Active) -->
            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full border-2 border-primary bg-primary text-on-primary flex items-center justify-center ring-4 ring-primary/20">
                    <span class="font-label-md text-sm md:text-label-md">2</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-sm md:text-label-md text-primary font-bold">Information</span>
            </div>

            <div class="h-[2px] w-4 md:flex-1 bg-border mx-2 md:mx-3 transition-all"></div>

            <!-- Step 3: Checkout -->
            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full border-2 border-border bg-surface flex items-center justify-center text-text-muted">
                    <span class="font-label-md text-sm md:text-label-md">3</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-xs md:text-label-md text-text-muted hidden sm:inline">Checkout</span>
            </div>

            <div class="h-[2px] w-4 md:flex-1 bg-border mx-2 md:mx-3 transition-all"></div>

            <!-- Step 4: Payment -->
            <div class="flex items-center shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full border-2 border-border bg-surface flex items-center justify-center text-text-muted">
                    <span class="font-label-md text-sm md:text-label-md">4</span>
                </div>
                <span class="ml-2 md:ml-sm font-label-md text-xs md:text-label-md text-text-muted hidden sm:inline">Payment</span>
            </div>
        </div>
    </div>

    <!-- Main Content Layout -->
    <div class="flex flex-col lg:grid lg:grid-cols-12 gap-8 lg:gap-xl">

        <!-- Form Section (Order 2 on Mobile, Order 1 on Desktop) -->
        <div class="order-last lg:order-first lg:col-span-8 space-y-6 md:space-y-xl">
            <section class="bg-white p-6 md:p-xl rounded-2xl border border-border shadow-sm">
                <div class="mb-8 md:mb-lg">
                    <h2 class="text-2xl md:text-headline-md font-bold text-on-background mb-2">Informasi Pelanggan</h2>
                    <p class="text-sm md:text-body-md text-text-muted">Silakan lengkapi data diri Anda untuk memastikan proses pemesanan dan check-in berjalan dengan lancar.</p>
                </div>

                <form action="{{ route('booking.information.save', $boardingHouse->slug) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-gutter">
                    @csrf

                    <!-- Full Name -->
                    <div class="flex flex-col space-y-2">
                        <label class="text-sm md:text-label-md font-semibold text-on-surface-variant" for="name">Nama Lengkap</label>
                        <input class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none @error('name') border-error @enderror" id="name" name="name" placeholder="John Doe" type="text" value="{{ old('name') }}">
                        @error('name')<p class="text-xs md:text-label-md text-error mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Email -->
                    <div class="flex flex-col space-y-2">
                        <label class="text-sm md:text-label-md font-semibold text-on-surface-variant" for="email">Email</label>
                        <input class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none @error('email') border-error @enderror" id="email" name="email" placeholder="john.doe@example.com" type="email" value="{{ old('email') }}">
                        @error('email')<p class="text-xs md:text-label-md text-error mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="flex flex-col space-y-2">
                        <label class="text-sm md:text-label-md font-semibold text-on-surface-variant" for="phone_number">No Telp</label>
                        <div class="flex gap-2">
                            <span class="bg-surface-variant flex items-center px-4 py-3 rounded-xl border border-border text-on-surface-variant font-medium shrink-0">+62</span>
                            <input class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none @error('phone_number') border-error @enderror" id="phone_number" name="phone_number" placeholder="812-3456-7890" type="tel" value="{{ old('phone_number') }}">
                        </div>
                        @error('phone_number')<p class="text-xs md:text-label-md text-error mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Start Date -->
                    <div class="flex flex-col space-y-2">
                        <label class="text-sm md:text-label-md font-semibold text-on-surface-variant" for="start_date">Tanggal Mulai Sewa</label>
                        <div class="relative">
                            <input class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none appearance-none @error('start_date') border-error @enderror" id="start_date" name="start_date" type="date" value="{{ old('start_date') }}">
                            <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-text-muted pointer-events-none">calendar_today</span>
                        </div>
                        @error('start_date')<p class="text-xs md:text-label-md text-error mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Duration -->
                    <div class="flex flex-col space-y-2 md:col-span-2 lg:col-span-1">
                        <label class="text-sm md:text-label-md font-semibold text-on-surface-variant" for="duration">Durasi (Bulan)</label>
                        <div class="flex items-center gap-3">
                            <button type="button" id="durationMinus" class="w-12 h-12 flex items-center justify-center rounded-xl border border-border bg-surface hover:bg-surface-variant active:scale-95 transition-all text-on-surface-variant shrink-0">
                                <span class="material-symbols-outlined">remove</span>
                            </button>
                            <input class="w-full sm:w-24 px-4 py-3 rounded-xl border border-border bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none text-center font-bold text-lg md:text-headline-md @error('duration') border-error @enderror" id="duration" name="duration" type="number" min="1" value="{{ old('duration', $transaction['duration'] ?? 1) }}">
                            <button type="button" id="durationPlus" class="w-12 h-12 flex items-center justify-center rounded-xl border border-border bg-surface hover:bg-surface-variant active:scale-95 transition-all text-on-surface-variant shrink-0">
                                <span class="material-symbols-outlined">add</span>
                            </button>
                        </div>
                        @error('duration')<p class="text-xs md:text-label-md text-error mt-1">{{ $message }}</p>@enderror
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="md:col-span-2 flex items-start gap-3 mt-4 p-4 rounded-xl bg-surface-variant/30 border border-border/50">
                        <input class="mt-1 w-5 h-5 rounded border-border text-primary focus:ring-primary/20 shrink-0" id="terms" type="checkbox" required>
                        <label class="text-sm md:text-body-md text-on-surface-variant leading-relaxed" for="terms">
                            I confirm that the information provided is accurate and I agree to the <a class="text-primary font-semibold hover:underline" href="#">Terms of Service</a>.
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="md:col-span-2 flex flex-col-reverse sm:flex-row items-center justify-between gap-4 mt-6 md:mt-8 pt-6 border-t border-border">
                        <a href="{{ route('kos.rooms', $boardingHouse->slug) }}" class="w-full sm:w-auto flex items-center justify-center gap-2 text-primary font-bold text-sm md:text-label-md px-6 py-3.5 rounded-xl hover:bg-primary/5 transition-colors group">
                            <span class="material-symbols-outlined transition-transform group-hover:-translate-x-1">arrow_back</span>
                            Kembali
                        </a>
                        <button type="submit" class="w-full sm:w-auto bg-primary text-on-primary font-bold text-sm md:text-label-md px-8 py-3.5 md:py-4 rounded-xl shadow-lg shadow-primary/30 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            Lanjut Checkout
                            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <!-- Sidebar / Order Summary (Order 1 on Mobile, Order 2 on Desktop) -->
        <aside class="order-first lg:order-last lg:col-span-4">
            <div class="sticky top-24 space-y-6">
                <!-- Room Card -->
                <div class="bg-white rounded-2xl border border-border overflow-hidden shadow-sm">
                    <div class="relative h-40 md:h-48">
                        <img class="w-full h-full object-cover" src="{{ asset('storage/' . ($room->images->first()->image ?? $boardingHouse->thumbnail)) }}" alt="{{ $room->name }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        <div class="absolute top-4 left-4 bg-primary text-on-primary text-xs font-bold px-3 py-1.5 rounded-full shadow-md backdrop-blur-sm bg-opacity-90">
                            Selected Room
                        </div>
                    </div>
                    <div class="p-5 md:p-lg space-y-4">
                        <div>
                            <h3 class="text-xl md:text-headline-md font-bold text-on-background line-clamp-1">{{ $boardingHouse->name }}</h3>
                            <div class="flex items-center gap-1.5 text-text-muted text-sm md:text-body-md mt-1.5">
                                <span class="material-symbols-outlined text-[18px]">location_on</span>
                                {{ $boardingHouse->city->name }}
                            </div>
                        </div>
                        <hr class="border-border">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xs md:text-label-md text-on-surface-variant mb-1">Tipe Kamar</p>
                                <p class="text-sm md:text-body-md font-bold text-on-background">{{ $room->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs md:text-label-md text-on-surface-variant mb-1">Harga</p>
                                <p class="text-base md:text-body-md font-bold text-primary">
                                    Rp {{ number_format($room->price_per_month, 0, ',', '.') }}<span class="font-normal text-xs text-text-muted">/bulan</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trust Badge -->
                <div class="bg-primary/5 p-4 md:p-lg rounded-2xl border border-primary/20 flex gap-4 items-start">
                    <div class="bg-primary/10 text-primary w-10 h-10 md:w-12 md:h-12 rounded-full flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined">verified_user</span>
                    </div>
                    <div>
                        <h4 class="text-sm md:text-label-md text-on-background font-bold mb-1">Pemesanan Aman</h4>
                        <p class="text-xs md:text-body-md text-on-surface-variant leading-relaxed">Pembayaran Anda aman dan terenkripsi, tanpa biaya tersembunyi atau biaya tambahan.</p>
                    </div>
                </div>
            </div>
        </aside>

    </div>
</main>
@endsection

@section('scripts')
<script>
    // Quantity Input Logic
    const durationInput = document.getElementById('duration');

    document.getElementById('durationMinus').addEventListener('click', () => {
        let val = parseInt(durationInput.value) || 1;
        if (val > 1) {
            durationInput.value = val - 1;
        }
    });

    document.getElementById('durationPlus').addEventListener('click', () => {
        let val = parseInt(durationInput.value) || 1;
        durationInput.value = val + 1;
    });

    // Handle manual input to prevent negative or zero values
    durationInput.addEventListener('change', (e) => {
        let val = parseInt(e.target.value);
        if (isNaN(val) || val < 1) {
            e.target.value = 1;
        }
    });

    // Default Date Logic
    const dateInput = document.getElementById('start_date');
    if (!dateInput.value) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        dateInput.value = tomorrow.toISOString().split('T')[0];
    }
</script>
@endsection
