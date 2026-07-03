@extends('layouts.homeLayout')

@section('content')

@php
    $subtotal = $transaction->room->price_per_month * $transaction->duration;
    $tax = $subtotal * 0.11;
    $insurance = $subtotal * 0.01;
    $grandTotal = $subtotal + $tax + $insurance;
@endphp

<main class="max-w-container-max mx-auto px-gutter py-xxl bg-surface/30 min-h-screen">
    <div class="mb-lg">
        <a href="{{ route('check-booking') }}"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-border/50 text-text-muted hover:text-primary hover:border-primary/30 hover:shadow-sm transition-all duration-300 group">
            <span class="material-symbols-outlined text-[18px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
            <span class="font-label-md text-sm uppercase tracking-widest font-semibold">Kembali ke Pencarian</span>
        </a>
    </div>

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-xxl">
        <div>
            <h1 class="font-headline-lg text-4xl md:text-headline-lg text-on-background font-extrabold tracking-tight mb-2">Detail Booking</h1>
            <p class="text-text-muted font-body-md flex items-center gap-2">
                ID Booking <span class="px-2 py-1 rounded bg-surface border border-border font-mono font-bold text-on-surface text-sm tracking-wider">{{ $transaction->code }}</span>
            </p>
        </div>
        <div class="flex items-center shrink-0">
            @if ($transaction->payment_status == 'success')
                <span class="bg-secondary-container/80 backdrop-blur-sm border border-secondary-container text-on-secondary-container px-6 py-2.5 rounded-full font-bold text-sm flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-[20px] text-green-600">check_circle</span>
                    Pembayaran Berhasil
                </span>
            @elseif($transaction->payment_status == 'pending')
                <span class="bg-orange-50 border border-orange-200 text-orange-700 px-6 py-2.5 rounded-full font-bold text-sm flex items-center gap-2 shadow-sm animate-pulse">
                    <span class="material-symbols-outlined text-[20px]">schedule</span>
                    Menunggu Pembayaran
                </span>
            @else
                <span class="bg-surface-variant/80 border border-border text-on-surface-variant px-6 py-2.5 rounded-full font-bold text-sm flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">help</span>
                    {{ ucfirst($transaction->payment_status ?? 'Tidak Diketahui') }}
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl">

        <div class="lg:col-span-8 space-y-6 md:space-y-xl">

            <section class="bg-white border border-border/60 rounded-xxl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 group">
                <div class="flex flex-col md:flex-row">
                    <div class="md:w-2/5 h-56 md:h-auto bg-surface relative overflow-hidden">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                            src="{{ asset('storage/' . $transaction->boardingHouse->thumbnail) }}"
                            alt="{{ $transaction->boardingHouse->name }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-60"></div>
                    </div>
                    <div class="p-6 md:p-xl md:w-3/5 flex flex-col justify-center bg-white relative">
                        <div class="flex justify-between items-start mb-4 gap-4">
                            <h2 class="text-2xl font-bold text-on-surface leading-tight">{{ $transaction->boardingHouse->name }}</h2>
                            <span class="bg-primary/10 border border-primary/20 text-primary px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shrink-0">
                                {{ $transaction->boardingHouse->category->name ?? 'Standar' }}
                            </span>
                        </div>
                        <p class="text-text-muted text-sm mb-6 flex items-start gap-1.5">
                            <span class="material-symbols-outlined text-[18px] mt-0.5 opacity-80">location_on</span>
                            <span class="leading-relaxed">{{ $transaction->boardingHouse->address ?? $transaction->boardingHouse->city->name ?? 'Lokasi tidak tersedia' }}</span>
                        </p>

                        <div class="grid grid-cols-2 gap-4 bg-surface/50 rounded-xl p-4 border border-border/50">
                            <div>
                                <p class="text-text-muted text-[11px] font-bold uppercase tracking-widest mb-1">Check-in</p>
                                <p class="text-lg font-bold text-on-surface">{{ \Carbon\Carbon::parse($transaction->start_date)->isoFormat('D MMM YYYY') }}</p>
                                <p class="text-text-muted text-xs mt-0.5">Mulai 14:00 WIB</p>
                            </div>
                            <div class="border-l border-border/60 pl-4">
                                <p class="text-text-muted text-[11px] font-bold uppercase tracking-widest mb-1">Check-out</p>
                                <p class="text-lg font-bold text-on-surface">{{ \Carbon\Carbon::parse($transaction->start_date)->addMonths($transaction->duration)->isoFormat('D MMM YYYY') }}</p>
                                <p class="text-text-muted text-xs mt-0.5">Maksimal 12:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-lg">
                <div class="bg-white border border-border/60 rounded-xxl p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-border/40">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined">person</span>
                        </div>
                        <h3 class="font-bold text-lg text-on-surface">Info Pelanggan</h3>
                    </div>
                    <div class="space-y-5">
                        <div>
                            <p class="text-text-muted text-xs font-bold uppercase tracking-wider mb-1">Nama Lengkap</p>
                            <p class="text-base font-semibold text-on-surface">{{ $transaction->name }}</p>
                        </div>
                        <div>
                            <p class="text-text-muted text-xs font-bold uppercase tracking-wider mb-1">Alamat Email</p>
                            <p class="text-sm font-medium text-on-surface">{{ $transaction->email }}</p>
                        </div>
                        <div>
                            <p class="text-text-muted text-xs font-bold uppercase tracking-wider mb-1">Nomor Telepon</p>
                            <p class="text-sm font-medium text-on-surface">{{ $transaction->phone_number }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-border/60 rounded-xxl p-6 shadow-sm hover:shadow-md transition-shadow flex flex-col">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-border/40">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined">receipt_long</span>
                        </div>
                        <h3 class="font-bold text-lg text-on-surface">Ringkasan Pembayaran</h3>
                    </div>

                    <div class="space-y-4 flex-grow">
                        <div class="flex justify-between items-center">
                            <p class="text-text-muted text-sm">Metode</p>
                            <p class="text-sm font-bold text-on-surface bg-surface px-3 py-1 rounded-md border border-border/50">
                                @if ($transaction->payment_methods === 'full_payment')
                                    Bayar Lunas (100%)
                                @elseif ($transaction->payment_methods === 'down_payment')
                                    Uang Muka (30%)
                                @else
                                    {{ ucfirst(str_replace('_', ' ', $transaction->payment_methods ?? '-')) }}
                                @endif
                            </p>
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-text-muted text-sm">Tanggal</p>
                            <p class="text-sm font-medium text-on-surface">
                                {{ $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->isoFormat('D MMM YYYY, HH:mm') : '-' }}
                            </p>
                        </div>

                        <div class="pt-4 mt-2 border-t border-dashed border-border/80 space-y-2.5">
                            <div class="flex justify-between text-xs text-text-muted">
                                <span>Subtotal ({{ $transaction->duration }} bln)</span>
                                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs text-text-muted">
                                <span>PPN (11%)</span>
                                <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-xs text-text-muted">
                                <span>Asuransi (1%)</span>
                                <span>Rp {{ number_format($insurance, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 bg-primary/5 rounded-xl p-4 border border-primary/20 flex justify-between items-center">
                        <p class="text-primary font-bold text-sm uppercase tracking-wider">Total Dibayar</p>
                        <p class="text-xl font-extrabold text-primary">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-low border border-primary/20 rounded-xxl p-6 md:p-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-full pointer-events-none"></div>

                <div class="flex items-start gap-4 md:gap-5 relative z-10">
                    <div class="bg-primary text-white p-3 rounded-2xl shadow-md shadow-primary/20 shrink-0">
                        <span class="material-symbols-outlined text-[24px]">info</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-on-surface mb-3">Instruksi Check-in</h3>
                        <ul class="text-on-surface-variant text-sm md:text-base space-y-2 list-disc pl-5 marker:text-primary/60">
                            <li>Harap tiba antara pukul <span class="font-semibold text-on-surface">14:00 dan 20:00</span> untuk kelancaran serah terima kamar.</li>
                            <li>Tunjukkan identitas Anda (KTP/Kartu Pelajar) dan konfirmasi pesanan ini kepada pengelola atau resepsionis.</li>
                            <li>Kunci kamar dan fasilitas pelengkap akan diberikan setelah proses verifikasi data selesai.</li>
                            <li>Akses ke fasilitas umum kos sudah termasuk dalam pembayaran sewa Anda.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-6 md:space-y-lg">

            <div class="sticky top-28 space-y-6">
                <div class="bg-white border border-border/60 rounded-xxl p-6 shadow-sm flex flex-col gap-3">
                    <button class="w-full bg-primary text-white py-3.5 px-6 rounded-xl font-bold text-sm flex items-center justify-center gap-2 hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/30 active:scale-[0.98] transition-all duration-300">
                        <span class="material-symbols-outlined text-[20px]">print</span>
                        Cetak Bukti Booking
                    </button>
                    <button class="w-full bg-surface hover:bg-surface-variant border border-border/80 text-on-surface py-3.5 px-6 rounded-xl font-bold text-sm flex items-center justify-center gap-2 active:scale-[0.98] transition-all duration-300">
                        <span class="material-symbols-outlined text-[20px]">download</span>
                        Unduh PDF
                    </button>
                </div>

                <div class="bg-surface-container-lowest border border-border/60 p-6 rounded-xxl text-center shadow-sm relative overflow-hidden">
                    <div class="w-12 h-12 bg-secondary/10 text-secondary rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="material-symbols-outlined text-[24px]">support_agent</span>
                    </div>
                    <h3 class="font-bold text-on-surface text-lg mb-1">Butuh Bantuan?</h3>
                    <p class="text-sm text-text-muted mb-5 leading-relaxed">Punya pertanyaan tentang pesanan Anda? Tim layanan kami siap membantu 24/7.</p>

                    <div class="flex flex-col gap-3">
                        <a href="#" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg bg-surface hover:bg-surface-variant border border-border/50 text-on-surface font-semibold text-sm transition-colors group">
                            <span class="material-symbols-outlined text-[18px] text-primary group-hover:scale-110 transition-transform">chat</span>
                            Chat Langsung
                        </a>
                        <a href="#" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg bg-surface hover:bg-surface-variant border border-border/50 text-on-surface font-semibold text-sm transition-colors group">
                            <span class="material-symbols-outlined text-[18px] text-primary group-hover:scale-110 transition-transform">call</span>
                            +62 21 555 0123
                        </a>
                    </div>
                </div>

                <div class="rounded-xxl overflow-hidden h-48 relative group cursor-pointer border border-border/60 shadow-sm">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-300 z-10 flex items-center justify-center">
                        <div class="w-12 h-12 bg-white/90 backdrop-blur-md rounded-full flex items-center justify-center text-primary opacity-0 group-hover:opacity-100 scale-50 group-hover:scale-100 transition-all duration-300 shadow-lg">
                            <span class="material-symbols-outlined">map</span>
                        </div>
                    </div>

                    <div class="absolute bottom-4 left-4 z-20 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-lg shadow-md border border-white/20">
                        <p class="text-[10px] font-extrabold text-on-surface flex items-center gap-1 tracking-wider uppercase">
                            <span class="material-symbols-outlined text-[14px] text-primary">explore</span>
                            Lihat di Peta
                        </p>
                    </div>

                    <div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-110"
                        style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCaaiz-8kl70chY19v6NqiaA4ghio7jvqwt5mUz6mt7Mw11Q5p7WAzEpPyUtkkQzpAqfu05ZxzLrIOHzV35uGEfPlIIO9hN5HzeHgCFjfah8P5NE22tl9bZHVveagWzMyba27WZH1S7a4BdAml-hwD7dH6Cmh_QoXLXwcHQ070OGjU10irU3TJW6CNtqFXXxevEtKbw5VWJJ1UFnRFYBo7hRjtKYT1z1jT-bJybW9qeJkk0mZgkkvWJQNc6sE4On7KvFlMxPLK938Y'); background-color: #e2e8f0;">
                    </div>
                </div>
            </div>

        </aside>
    </div>
</main>

@endsection

@section('scripts')
<script>
    window.addEventListener('scroll', function() {
        const header = document.querySelector('header');
        if (header) {
            if (window.scrollY > 20) {
                header.classList.add('shadow-md', 'backdrop-blur-md', 'bg-white/90');
            } else {
                header.classList.remove('shadow-md', 'backdrop-blur-md', 'bg-white/90');
            }
        }
    });
</script>
@endsection
