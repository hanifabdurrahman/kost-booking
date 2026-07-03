@extends('layouts.homeLayout')

@section('content')

@php
    $avgRating = round($boardingHouse->testimonials->avg('rating') ?? 0, 1);
    $minPrice = $boardingHouse->rooms->min('price_per_month') ?? 0;
    $fullStars = floor($avgRating);
    $hasHalf = $avgRating - $fullStars >= 0.5;
    $totalReviews = $boardingHouse->testimonials->count();
@endphp

<main class="max-w-container-max mx-auto px-6 md:px-8 py-8">

    <!-- Header Section -->
    <header class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="bg-[#6cf8bb]/20 text-[#00714d] px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
                    {{ $avgRating > 0 ? $avgRating : 'Baru' }}
                </span>
                <span class="text-text-muted text-sm">• {{ $boardingHouse->category->name ?? 'Kos' }}</span>
            </div>
            <h1 class="text-[32px] font-bold leading-[40px] mb-1">{{ $boardingHouse->name }}</h1>
            <div class="flex items-center gap-2 text-text-muted">
                <span class="material-symbols-outlined text-[18px]">location_on</span>
                <p class="text-body-md">{{ $boardingHouse->address ?? $boardingHouse->city->name ?? '' }}</p>
            </div>
        </div>
        <div class="flex gap-3">
            <button class="flex items-center gap-2 px-4 py-2 border border-border rounded-xl hover:bg-surface transition-colors">
                <span class="material-symbols-outlined">share</span>
                <span class="font-medium text-sm">Bagikan</span>
            </button>
            <button class="flex items-center gap-2 px-4 py-2 border border-border rounded-xl hover:bg-surface transition-colors">
                <span class="material-symbols-outlined">favorite</span>
                <span class="font-medium text-sm">Simpan</span>
            </button>
        </div>
    </header>

    <!-- Gallery Swiper -->
    <section class="mb-12 rounded-2xl overflow-hidden shadow-sm relative">
        <div class="swiper-gallery w-full overflow-hidden">
            <div class="swiper-wrapper">
                @php $imageCount = 0; @endphp
                @foreach ($boardingHouse->rooms as $room)
                    @foreach ($room->images as $image)
                        @php $imageCount++; @endphp
                        <div class="swiper-slide">
                            <div class="flex w-full h-[500px] overflow-hidden">
                                <img src="{{ asset('storage/' . $image->image) }}" class="w-full h-full object-cover" alt="Foto {{ $boardingHouse->name }}">
                            </div>
                        </div>
                    @endforeach
                @endforeach
                @if ($imageCount === 0)
                    <div class="swiper-slide">
                        <div class="flex w-full h-[500px] bg-surface-variant items-center justify-center">
                            <span class="text-text-muted">Belum ada foto</span>
                        </div>
                    </div>
                @endif
            </div>
            <div class="swiper-button-next !text-white !w-12 !h-12 !rounded-full !bg-black/30 !backdrop-blur-sm after:!text-lg"></div>
            <div class="swiper-button-prev !text-white !w-12 !h-12 !rounded-full !bg-black/30 !backdrop-blur-sm after:!text-lg"></div>
            <div class="swiper-pagination !relative !mt-4"></div>
        </div>
    </section>

    <!-- Main Content Layout -->
    <div class="flex flex-col lg:flex-row gap-12 relative">

        <!-- Left Column -->
        <div class="flex-1 space-y-12">

            <!-- Description -->
            <section>
                <h2 class="text-2xl font-bold mb-4">Tentang Hunian Ini</h2>
                <p class="text-on-surface-variant leading-relaxed">{!! $boardingHouse->description !!}</p>
            </section>

            <!-- Facilities -->
            @if ($boardingHouse->bonuses->count() > 0)
            <section>
                <h2 class="text-2xl font-bold mb-6">Fasilitas Premium</h2>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 md:gap-6">
                    @foreach ($boardingHouse->bonuses as $bonus)
                        <div
                            class="flex items-start gap-3 p-4 border border-border rounded-2xl hover:border-primary transition-colors">

                            <span class="material-symbols-outlined text-primary text-2xl flex-shrink-0">
                                check_circle
                            </span>

                            <div class="min-w-0">
                                <p class="font-semibold text-sm">
                                    {{ $bonus->name }}
                                </p>

                                @if ($bonus->description)
                                    <p class="text-xs text-text-muted break-words leading-relaxed">
                                        {{ $bonus->description }}
                                    </p>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- Exclusive Bonuses -->
            @if ($boardingHouse->bonuses->count() > 0)
            <section class="bg-[#dae2fd]/30 p-8 rounded-3xl border border-primary/10">
                <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">redeem</span>
                    Bonus Eksklusif
                </h2>
                <div class="grid md:grid-cols-2 gap-4">
                    @foreach ($boardingHouse->bonuses as $bonus)
                        <div class="bg-white p-4 rounded-xl flex items-start gap-4 shadow-sm">
                            <span class="material-symbols-outlined text-secondary">check_circle</span>
                            <div>
                                <p class="font-bold">{{ $bonus->name }}</p>
                                @if ($bonus->description)
                                    <p class="text-sm text-text-muted">{{ $bonus->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- Location -->
            <section>
                <h2 class="text-2xl font-bold mb-4">Lokasi</h2>
                <div class="w-full h-80 rounded-2xl overflow-hidden border border-border bg-surface-variant flex items-center justify-center">
                    <div class="text-center p-6">
                        <span class="material-symbols-outlined text-5xl text-text-muted mb-4">map</span>
                        <p class="font-bold text-lg">{{ $boardingHouse->address ?? $boardingHouse->city->name ?? 'Lokasi tidak tersedia' }}</p>
                        <p class="text-text-muted mt-2">{{ $boardingHouse->city->name ?? '' }}{{ $boardingHouse->city && $boardingHouse->category ? ', ' : '' }}{{ $boardingHouse->category->name ?? '' }}</p>
                    </div>
                </div>
            </section>

            <!-- Reviews -->
            @if ($totalReviews > 0)
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold">Ulasan Penghuni</h2>
                    <span class="text-primary font-bold hover:underline cursor-pointer">Lihat Semua ({{ $totalReviews }})</span>
                </div>
                <div class="space-y-6">
                    @foreach ($boardingHouse->testimonials as $testimonial)
                        <div class="p-6 border border-border rounded-2xl space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden bg-surface-variant flex items-center justify-center">
                                        @if ($testimonial->photo)
                                            <img src="{{ asset('storage/' . $testimonial->photo) }}" class="w-full h-full object-cover" alt="{{ $testimonial->name }}">
                                        @else
                                            <span class="font-bold text-primary">{{ substr($testimonial->name, 0, 2) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold">{{ $testimonial->name }}</p>
                                        <p class="text-xs text-text-muted">{{ \Carbon\Carbon::parse($testimonial->created_at)->translatedFormat('j F Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex text-primary">
                                    @php
                                        $rating = $testimonial->rating;
                                        $fStars = floor($rating);
                                        $hHalf = $rating - $fStars >= 0.5;
                                    @endphp
                                    @for ($i = 0; $i < $fStars; $i++)
                                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                                    @endfor
                                    @if ($hHalf)
                                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 0;">star_half</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-on-surface-variant">{{ $testimonial->content }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

        </div>
    </div>

</main>

<!-- Sticky Bottom Bar -->
<div class="sticky bottom-0 w-full z-40 bg-white/90 backdrop-blur-xl border-t border-border">
    <div class="max-w-container-max mx-auto px-6 md:px-8 py-4 flex items-center justify-between">
        <div>
            <p class="text-xs text-text-muted">Mulai dari</p>
            <p class="font-bold text-xl text-primary">
                Rp {{ number_format($minPrice, 0, ',', '.') }}
                <span class="text-sm font-normal text-text-muted">/ bulan</span>
            </p>
        </div>
        <a href="{{ route('kos.rooms', $boardingHouse->slug) }}" class="px-8 py-3 bg-primary text-on-primary rounded-xl font-bold hover:bg-primary-container hover:text-white transition-all text-sm shadow-lg shadow-primary/20">
            Pesan Sekarang
        </a>
    </div>
</div>

@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.swiper-gallery', {
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    });
</script>
@endsection
