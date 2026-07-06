@extends('layouts.homeLayout')

@section('content')

<!-- Hero Section -->
<header class="relative w-full min-h-[870px] flex items-center justify-center px-gutter py-xxl overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div
            class="w-full h-full bg-cover bg-center transition-transform duration-1000 scale-105"
            style="background-image: url('{{ asset('assets/images/headline/headline_ngekos.webp') }}')">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-background/10 to-background"></div>
    </div>
    <div class="relative z-10 w-full max-w-4xl text-center">
        <!-- Glassmorphism Card for Headline Text -->
        <div class="glass p-lg md:p-xl rounded-xxl border border-white/50 shadow-xl max-w-3xl mx-auto mb-xl">
            <h1 class="font-headline-lg text-4xl md:text-5xl lg:text-6xl font-extrabold text-on-surface mb-md leading-tight">
                Tempat Tinggal <span class="text-primary">Impianmu</span>
            </h1>
            <p class="font-body-lg text-lg md:text-xl text-text-muted max-w-2xl mx-auto leading-relaxed">
                Temukan kos premium pilihan yang terasa seperti rumah. Manajemen profesional, fasilitas terverifikasi, dan pemesanan tanpa ribet.
            </p>
        </div>

        <form action="{{ route('find-kost.results') }}" method="GET" class="glass p-sm rounded-xxl shadow-2xl flex flex-col md:flex-row items-stretch gap-sm border border-white/40">
            <div class="flex-1 flex items-center px-lg py-md bg-white rounded-xl gap-md">
                <span class="material-symbols-outlined text-primary">location_on</span>
                <div class="text-left flex-1">
                    <label class="block text-xs font-bold text-text-muted uppercase tracking-wider">Kota</label>
                    <select name="city" class="block w-full border-none p-0 focus:ring-0 text-on-surface font-medium bg-transparent">
                        <option value="">Semua Kota</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->slug }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex-1 flex items-center px-lg py-md bg-white rounded-xl gap-md">
                <span class="material-symbols-outlined text-primary">category</span>
                <div class="text-left flex-1">
                    <label class="block text-xs font-bold text-text-muted uppercase tracking-wider">Kategori</label>
                    <select name="category" class="block w-full border-none p-0 focus:ring-0 text-on-surface font-medium bg-transparent">
                        <option value="">Semua Tipe</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="bg-primary text-on-primary px-xl py-md rounded-xl font-headline-md hover:bg-primary-container transition-all flex items-center justify-center gap-sm group">
                <span>Cari Sekarang</span>
                <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">search</span>
            </button>
        </form>
    </div>
</header>

<main class="max-w-container-max mx-auto px-gutter space-y-xxl pb-xxl">

    <!-- Popular Cities -->
    <section>
        <div class="flex justify-between items-end mb-xl">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Kota Populer</h2>
                <p class="text-text-muted mt-xs">Jelajahi lokasi terpopuler</p>
            </div>
            <a class="text-primary font-label-md flex items-center gap-xs hover:gap-md transition-all" href="{{ route('find-kost.results') }}">Lihat Semua <span class="material-symbols-outlined">arrow_forward</span></a>
        </div>
        <div class="flex overflow-x-auto md:grid md:grid-cols-5 gap-lg pb-md md:pb-0 snap-x snap-mandatory no-scrollbar">
            @foreach ($cities as $city)
                <a href="{{ route('find-kost.results', ['city' => $city->slug]) }}" class="group relative h-44 sm:h-52 md:h-64 rounded-xxl overflow-hidden cursor-pointer snap-start shrink-0 w-[150px] sm:w-[180px] md:w-auto">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" style="background-image: url('{{ asset('storage/' . $city->image) }}')"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-on-background/80 to-transparent"></div>
                    <div class="absolute bottom-sm left-sm md:bottom-md md:left-md">
                        <p class="text-white font-headline-md text-sm md:text-headline-md">{{ $city->name }}</p>
                        <p class="text-white/70 text-[9px] md:text-xs uppercase tracking-widest">{{ number_format($city->boardinghouses->count()) }}+ Properti</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories">
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xl text-center">Tipe Kos Impian</h2>
        <div class="flex overflow-x-auto md:grid md:grid-cols-4 gap-lg pb-md md:pb-0 snap-x snap-mandatory no-scrollbar">
            @foreach ($categories as $category)
                <a href="{{ route('find-kost.results', ['category' => $category->slug]) }}" class="bento-item bg-surface-container-low p-md md:p-xl rounded-xxl border border-border flex flex-col items-center text-center cursor-pointer snap-start shrink-0 w-[140px] sm:w-[180px] md:w-auto">
                    <div class="w-10 h-10 md:w-16 md:h-16 rounded-full flex items-center justify-center mb-sm md:mb-md overflow-hidden bg-primary/10">
                        <img src="{{ asset('storage/' . $category->image) }}" class="w-full h-full object-cover" alt="{{ $category->name }}">
                    </div>
                    <h3 class="font-headline-md text-sm md:text-headline-md">{{ $category->name }}</h3>
                    <p class="text-text-muted text-xs md:text-sm mt-xs md:mt-sm">{{ $category->boardinghouses->count() }} properti</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Popular Boarding Houses -->
    <section>
        <div class="flex justify-between items-end mb-xl">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Kos Populer</h2>
                <p class="text-text-muted mt-xs">Paling diminati oleh penghuni kami</p>
            </div>
        </div>
        <div class="flex overflow-x-auto md:grid md:grid-cols-3 gap-xl pb-md md:pb-0 snap-x snap-mandatory no-scrollbar">
            @foreach ($popularBoardingHouse as $house)
                <div class="bg-white rounded-xxl border border-border overflow-hidden bento-item group snap-start shrink-0 w-[240px] sm:w-[280px] md:w-auto">
                    <div class="relative h-40 sm:h-48 md:h-64">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('storage/' . $house->thumbnail) }}" alt="{{ $house->name }}">
                        <div class="absolute top-md right-md flex flex-col gap-sm">
                            <button class="w-8 h-8 md:w-10 md:h-10 bg-white/80 backdrop-blur rounded-full flex items-center justify-center text-error hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-sm md:text-base fill-icon">favorite</span>
                            </button>
                        </div>
                        <div class="absolute bottom-md left-md px-sm py-0.5 bg-secondary text-white text-[10px] md:text-xs font-bold rounded-full uppercase tracking-widest">Tersedia</div>
                    </div>
                    <div class="p-md md:p-lg">
                        <div class="flex justify-between items-start mb-sm gap-xs">
                            <h3 class="font-headline-md text-sm md:text-headline-md text-on-surface line-clamp-1 flex-1">{{ $house->name }}</h3>
                            <div class="flex items-center gap-0.5 text-primary shrink-0">
                                <span class="material-symbols-outlined text-[10px] md:text-sm fill-icon">star</span>
                                <span class="font-bold text-xs md:text-sm">4.8</span>
                            </div>
                        </div>
                        <p class="text-text-muted text-xs md:text-sm flex items-center gap-1 mb-sm md:mb-md line-clamp-1">
                            <span class="material-symbols-outlined text-xs md:text-sm">location_on</span> {{ $house->city->name ?? '' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-xs mb-md md:mb-lg">
                            @foreach ($house->bonuses->take(2) as $bonus)
                                <div class="flex items-center gap-0.5 px-2 py-0.5 bg-surface rounded-full text-text-muted shrink-0">
                                    <span class="material-symbols-outlined text-[10px] md:text-xs">check_circle</span>
                                    <span class="text-[9px] md:text-xs">{{ $bonus->name }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between border-t border-border pt-md md:pt-lg">
                            <div>
                                <p class="text-[10px] text-text-muted">Mulai dari</p>
                                <p class="font-bold text-xs md:text-primary">
                                    Rp {{ number_format($house->rooms->min('price_per_month'), 0, ',', '.') }}
                                    <span class="font-normal text-[9px] md:text-xs text-text-muted">/ bln</span>
                                </p>
                            </div>
                            <a href="{{ route('boarding-house.show', $house->slug) }}" class="px-md py-1.5 md:px-lg md:py-sm bg-primary/10 text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-all text-xs md:text-sm shrink-0">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="bg-primary-container/5 rounded-xxl p-xxl border border-primary/10">
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xxl text-center">Mengapa Kost Booking?</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-xl">
            <div class="text-center group">
                <div class="w-20 h-20 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-lg group-hover:rotate-6 transition-transform">
                    <span class="material-symbols-outlined text-4xl">verified_user</span>
                </div>
                <h3 class="font-headline-md mb-sm">Terverifikasi</h3>
                <p class="text-text-muted">Setiap properti diperiksa langsung oleh tim kami untuk ketenangan Anda.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-lg group-hover:rotate-6 transition-transform">
                    <span class="material-symbols-outlined text-4xl">payments</span>
                </div>
                <h3 class="font-headline-md mb-sm">Pembayaran Aman</h3>
                <p class="text-text-muted">Gateway pembayaran kami memastikan transaksi Anda terenkripsi dan aman.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-lg group-hover:rotate-6 transition-transform">
                    <span class="material-symbols-outlined text-4xl">support_agent</span>
                </div>
                <h3 class="font-headline-md mb-sm">Bantuan 24/7</h3>
                <p class="text-text-muted">Tim hospitality kami siap membantu Anda kapan saja.</p>
            </div>
            <div class="text-center group">
                <div class="w-20 h-20 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-lg group-hover:rotate-6 transition-transform">
                    <span class="material-symbols-outlined text-4xl">sell</span>
                </div>
                <h3 class="font-headline-md mb-sm">Harga Terbaik</h3>
                <p class="text-text-muted">Kemitraan langsung dengan pemilik menjamin harga termurah.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-xxl">
        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xl text-center">Kata Penghuni</h2>
        <div class="relative max-w-4xl mx-auto overflow-hidden">
            <div class="flex transition-transform duration-500 ease-out" id="testimonial-track">
                @forelse ($testimonials as $testimonial)
                    <div class="min-w-full px-lg">
                        <div class="bg-white p-xl rounded-xxl border border-border text-center shadow-sm">
                            <div class="w-20 h-20 rounded-full mx-auto mb-lg overflow-hidden border-4 border-primary/10">
                                <img class="w-full h-full object-cover" src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->name }}">
                            </div>
                            <p class="text-headline-md text-on-surface italic mb-lg leading-relaxed">"{{ $testimonial->content }}"</p>
                            <div>
                                <p class="font-bold text-on-surface">{{ $testimonial->name }}</p>
                                <p class="text-text-muted text-sm">{{ $testimonial->boardingHouse->name ?? 'Penghuni' }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="min-w-full px-lg">
                        <div class="bg-white p-xl rounded-xxl border border-border text-center shadow-sm">
                            <p class="text-headline-md text-text-muted">Belum ada ulasan.</p>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="flex justify-center gap-md mt-xl">
                <button class="w-12 h-12 rounded-full border border-border flex items-center justify-center hover:bg-primary hover:text-white transition-all" onclick="slideTestimonial(-1)">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button class="w-12 h-12 rounded-full border border-border flex items-center justify-center hover:bg-primary hover:text-white transition-all" onclick="slideTestimonial(1)">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>
    </section>

</main>

@endsection

@section('scripts')
<script>
    let currentSlide = 0;
    const track = document.getElementById('testimonial-track');
    const slides = track ? track.children.length : 0;

    function slideTestimonial(direction) {
        if (slides === 0) return;
        currentSlide = (currentSlide + direction + slides) % slides;
        track.style.transform = `translateX(-${currentSlide * 100}%)`;
    }

    if (slides > 1) {
        setInterval(() => slideTestimonial(1), 5000);
    }

    const observerOptions = { threshold: 0.1 };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-10');
            }
        });
    }, observerOptions);

    document.querySelectorAll('section').forEach(section => {
        section.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-10');
        observer.observe(section);
    });
</script>
@endsection
