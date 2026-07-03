@extends('layouts.homeLayout')

@section('content')

<main class="relative min-h-screen pb-xxl overflow-hidden bg-background">
    <!-- Decorative Background Elements (Modern Blobs) -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-primary/5 blur-[100px] pointer-events-none"></div>
    <div class="absolute top-[20%] right-[-5%] w-[30%] h-[30%] rounded-full bg-secondary/5 blur-[80px] pointer-events-none"></div>

    <!-- Hero Section -->
    <section class="relative z-10 pt-xxl pb-xl px-gutter text-center max-w-3xl mx-auto flex flex-col items-center">

        <h3 class="text-3xl md:text-5xl font-bold tracking-tight text-on-background">
            Cek Status Booking
        </h3>
        <p class="text-body-lg text-text-muted max-w-2xl mx-auto leading-relaxed">
            Masukkan informasi pemesanan Anda untuk melihat detail booking, status pembayaran, dan informasi check-in dengan cepat.
        </p>
    </section>

    <!-- Main Search Card -->
    <section class="relative z-10 px-gutter flex justify-center">
        <div class="relative bg-white w-full max-w-xl rounded-xxl p-xl md:p-xxl border border-border shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgb(0,0,0,0.08)] transition-all duration-500 overflow-hidden group/card">

            <!-- Top Gradient Accent -->
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-primary/40 via-primary to-primary/40 opacity-80 group-hover/card:opacity-100 transition-opacity"></div>

            <form action="{{ route('check-booking.show') }}" method="POST" id="bookingForm" class="space-y-lg mt-2">
                @csrf

                <!-- Booking ID Input -->
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface-variant ml-1 font-semibold">Booking ID</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-text-muted/70 group-focus-within:text-primary transition-colors duration-300">confirmation_number</span>
                        <input type="text" name="code" value="{{ old('code') }}"
                            class="w-full pl-12 pr-4 py-4 rounded-xl border @error('code') border-error @else border-border/80 @enderror focus:border-primary hover:border-primary/50 focus:ring-4 focus:ring-primary/10 bg-surface/30 hover:bg-surface/80 focus:bg-white transition-all duration-300 font-body-md outline-none placeholder:text-text-muted/50"
                            placeholder="Contoh: KB-2024-XXXX">
                    </div>
                    @error('code')
                        <p class="text-error text-sm mt-1 ml-1 flex items-center gap-1 animate-pulse">
                            <span class="material-symbols-outlined text-[16px]">error</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email Input -->
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface-variant ml-1 font-semibold">Email</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-text-muted/70 group-focus-within:text-primary transition-colors duration-300">alternate_email</span>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full pl-12 pr-4 py-4 rounded-xl border @error('email') border-error @else border-border/80 @enderror focus:border-primary hover:border-primary/50 focus:ring-4 focus:ring-primary/10 bg-surface/30 hover:bg-surface/80 focus:bg-white transition-all duration-300 font-body-md outline-none placeholder:text-text-muted/50"
                            placeholder="nama@email.com">
                    </div>
                    @error('email')
                        <p class="text-error text-sm mt-1 ml-1 flex items-center gap-1 animate-pulse">
                            <span class="material-symbols-outlined text-[16px]">error</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Phone Input -->
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface-variant ml-1 font-semibold">Nomor Telepon</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-text-muted/70 group-focus-within:text-primary transition-colors duration-300">phone_iphone</span>
                        <input type="tel" name="phone_number" value="{{ old('phone_number') }}"
                            class="w-full pl-12 pr-4 py-4 rounded-xl border @error('phone_number') border-error @else border-border/80 @enderror focus:border-primary hover:border-primary/50 focus:ring-4 focus:ring-primary/10 bg-surface/30 hover:bg-surface/80 focus:bg-white transition-all duration-300 font-body-md outline-none placeholder:text-text-muted/50"
                            placeholder="0812xxxxxxx">
                    </div>
                    @error('phone_number')
                        <p class="text-error text-sm mt-1 ml-1 flex items-center gap-1 animate-pulse">
                            <span class="material-symbols-outlined text-[16px]">error</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Error Session Alert -->
                @if (session('error'))
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-error-container/50 border border-error-container text-on-error-container font-body-md animate-fade-in">
                        <span class="material-symbols-outlined text-error mt-0.5">error</span>
                        <span class="leading-relaxed">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Submit Button -->
                <button type="submit" id="submitBtn"
                    class="group w-full bg-primary text-on-primary py-5 rounded-xl font-headline-md font-bold hover:bg-primary/90 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] transition-all duration-300 shadow-lg shadow-primary/25 hover:shadow-xl hover:shadow-primary/30 flex items-center justify-center gap-2 mt-4 overflow-hidden relative">
                    <!-- Subtle shine effect on hover -->
                    <div class="absolute inset-0 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite] bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>

                    <span class="material-symbols-outlined transition-transform group-hover:scale-110">search</span>
                    <span>Lihat Booking Saya</span>
                </button>
            </form>
        </div>
    </section>

    <!-- Support Section -->
    <section class="relative z-10 mt-16 px-gutter flex justify-center pb-xxl">
        <div class="w-full max-w-xl bg-surface/50 backdrop-blur-sm rounded-2xl p-6 md:p-lg border border-border/60 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6 hover:bg-surface/80 transition-colors duration-300">
            <div class="text-center md:text-left flex-1">
                <div class="flex items-center justify-center md:justify-start gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">support_agent</span>
                    <h3 class="font-headline-md text-headline-md text-on-surface font-bold">Butuh Bantuan?</h3>
                </div>
                <p class="text-body-md text-text-muted leading-relaxed">Hubungi customer service kami apabila Anda mengalami kesulitan menemukan data booking.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 shrink-0 w-full md:w-auto">
                <a href="#" class="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-3 bg-[#25D366]/10 text-[#25D366] border border-[#25D366]/20 rounded-xl font-label-md font-semibold hover:bg-[#25D366]/20 hover:scale-105 active:scale-95 transition-all duration-300">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    WhatsApp
                </a>
                <a href="#" class="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-3 border border-outline-variant bg-white text-on-surface rounded-xl font-label-md font-semibold hover:bg-surface-variant hover:scale-105 active:scale-95 transition-all duration-300">
                    <span class="material-symbols-outlined text-[20px]">mail</span>
                    Email
                </a>
            </div>
        </div>
    </section>
</main>

@endsection

@section('scripts')
<script>
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.classList.add('cursor-not-allowed', 'opacity-90');
        btn.classList.remove('hover:-translate-y-0.5', 'hover:shadow-xl');
        btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> <span class="font-bold">Mencari Data...</span>';
    });
</script>
@endsection
