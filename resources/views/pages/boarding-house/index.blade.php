@extends('layouts.homeLayout')

@section('content')
<style>
input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    background: #3525cd;
    cursor: pointer;
    border-radius: 50%;
    border: 2px solid #ffffff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.card-hover {
    transition: transform 0.2s cubic-bezier(0.4,0,0.2,1), box-shadow 0.2s cubic-bezier(0.4,0,0.2,1);
}
.card-hover:hover {
    transform: scale(1.01);
    box-shadow: 0 10px 15px -3px rgba(15,23,42,0.05);
}
</style>

<main class="max-w-container-max mx-auto px-8 py-xl flex gap-xl">

    <aside class="w-72 flex-shrink-0 hidden lg:block">
        <div class="sticky top-24 space-y-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-headline-md">Filter</h2>
                <a href="{{ route('find-kost.results') }}" class="text-primary text-label-md hover:underline">Reset</a>
            </div>

            <section class="space-y-md">
                <h3 class="font-label-md text-on-surface uppercase tracking-wider text-[11px]">Lokasi</h3>
                <div class="space-y-sm">
                    @foreach($cities as $city)
                        @php
                            $isCitySelected = isset($selectedCity) && $selectedCity?->slug === $city->slug;
                            $cityParams = $isCitySelected
                                ? request()->except('city')
                                : array_merge(request()->query(), ['city' => $city->slug]);
                        @endphp
                        <a href="{{ route('find-kost.results', $cityParams) }}"
                           class="flex items-center gap-sm group {{ $isCitySelected ? 'text-primary font-semibold' : 'text-on-surface-variant' }}">
                            <span class="material-symbols-outlined text-[18px]">
                                {{ $isCitySelected ? 'check_box' : 'check_box_outline_blank' }}
                            </span>
                            <span class="group-hover:text-on-surface transition-colors">{{ $city->name }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <hr class="border-border">

            <section class="space-y-md">
                <h3 class="font-label-md text-on-surface uppercase tracking-wider text-[11px]">Kategori</h3>
                <div class="grid grid-cols-1 gap-sm">
                    @foreach($categories as $category)
                        @php
                            $isCatSelected = isset($selectedCategory) && $selectedCategory?->slug === $category->slug;
                            $catParams = $isCatSelected
                                ? request()->except('category')
                                : array_merge(request()->query(), ['category' => $category->slug]);
                        @endphp
                        <a href="{{ route('find-kost.results', $catParams) }}"
                           class="w-full text-left px-md py-2.5 rounded-lg border font-label-md flex items-center justify-between transition-all
                                  {{ $isCatSelected ? 'border-primary bg-surface-container-low text-primary' : 'border-border text-on-surface-variant hover:bg-surface-variant' }}">
                            {{ $category->name }}
                            @if($isCatSelected)
                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>

            <hr class="border-border">

            <section class="space-y-md">
                <div class="flex justify-between items-center">
                    <h3 class="font-label-md text-on-surface uppercase tracking-wider text-[11px]">Rentang Harga</h3>
                    <span class="text-label-sm text-primary">Rp 500K - 10Jt</span>
                </div>
                <input class="w-full h-1.5 bg-surface-variant rounded-lg appearance-none cursor-pointer" type="range" min="500" max="10000" step="500" value="5000">
                <div class="flex justify-between text-label-sm text-text-muted">
                    <span>Min</span>
                    <span>Maks</span>
                </div>
            </section>

            <hr class="border-border">

            <section class="space-y-md">
                <h3 class="font-label-md text-on-surface uppercase tracking-wider text-[11px]">Kapasitas</h3>
                <div class="flex gap-sm">
                    <button class="flex-1 py-2 border border-border rounded-lg text-label-md hover:border-primary hover:text-primary transition-all">1</button>
                    <button class="flex-1 py-2 border border-primary bg-primary text-on-primary rounded-lg text-label-md">2</button>
                    <button class="flex-1 py-2 border border-border rounded-lg text-label-md hover:border-primary hover:text-primary transition-all">3+</button>
                </div>
            </section>

            <section class="flex items-center justify-between pt-md">
                <div>
                    <h3 class="font-label-md text-on-surface">Tersedia Instan</h3>
                    <p class="text-label-sm text-text-muted">Hanya kamar siap huni</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-surface-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                </label>
            </section>
        </div>
    </aside>

    <section class="flex-1 space-y-xl">
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-md">
            <div>
                <h1 class="text-headline-lg font-headline-lg">
                    {{ number_format($boardingHouses->count()) }} Kos ditemukan di {{ $selectedCity->name ?? 'Indonesia' }}
                </h1>
                <p class="text-body-md text-text-muted mt-xs">Menampilkan hasil terbaik untuk kebutuhan hunian Anda.</p>
            </div>
            <div class="flex items-center gap-sm">
                <span class="text-label-md text-text-muted">Urutkan:</span>
                <select class="bg-transparent border-none font-label-md text-primary focus:ring-0 cursor-pointer">
                    <option>Paling Rekomendasi</option>
                    <option>Harga Terendah</option>
                    <option>Rating Tertinggi</option>
                </select>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-lg">
            @forelse($boardingHouses as $house)
                @php
                    $rating = $house->testimonials->avg('rating');
                    $availableRooms = $house->rooms->where('is_available', true)->count();
                    $minPrice = $house->rooms->min('price_per_month');
                @endphp
                <div class="card-hover bg-white rounded-xl border border-border overflow-hidden flex flex-col h-full">
                    <div class="relative h-56 w-full">
                        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $house->thumbnail) }}')"></div>
                        <div class="absolute top-md left-md flex gap-sm">
                            <span class="bg-surface/90 backdrop-blur text-on-surface text-label-sm px-3 py-1 rounded-full">
                                {{ $house->category->name ?? 'Campur' }}
                            </span>
                            @if($availableRooms > 0)
                                <span class="bg-secondary-container text-on-secondary-container text-label-sm px-3 py-1 rounded-full flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings:'FILL'1">bolt</span>
                                    Siap Huni
                                </span>
                            @endif
                        </div>
                        <button class="absolute top-md right-md bg-white/20 hover:bg-white/40 backdrop-blur rounded-full p-2 transition-all">
                            <span class="material-symbols-outlined text-white">favorite</span>
                        </button>
                    </div>
                    <div class="p-lg flex flex-col flex-1 space-y-md">
                        <div class="space-y-xs">
                            <div class="flex justify-between items-start">
                                <h3 class="text-headline-md font-semibold text-on-background leading-tight">{{ $house->name }}</h3>
                                @if($rating)
                                <div class="flex items-center text-primary">
                                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL'1">star</span>
                                    <span class="text-label-md font-bold ml-1">{{ number_format($rating, 1) }}</span>
                                </div>
                                @endif
                            </div>
                            <div class="flex items-center text-text-muted text-label-md">
                                <span class="material-symbols-outlined text-[16px] mr-1">location_on</span>
                                {{ $house->city->name }}
                            </div>
                        </div>
                        @if($house->bonuses->count())
                        <div class="flex flex-wrap gap-sm">
                            @foreach($house->bonuses->take(3) as $bonus)
                                <span class="text-[11px] font-semibold text-text-muted px-2 py-1 bg-surface rounded-lg">{{ $bonus->name }}</span>
                            @endforeach
                        </div>
                        @endif
                        <div class="mt-auto pt-md flex items-center justify-between">
                            <div>
                                <p class="text-label-sm text-text-muted">Mulai dari</p>
                                <p class="text-headline-md font-bold text-primary">
                                    Rp {{ number_format($minPrice, 0, ',', '.') }}
                                    <span class="text-label-sm font-normal text-text-muted">/bln</span>
                                </p>
                            </div>
                            @if($availableRooms == 0)
                                <span class="text-label-sm font-semibold text-error bg-error-container/20 px-2 py-1 rounded">Penuh</span>
                            @elseif($availableRooms <= 2)
                                <span class="text-label-sm font-semibold text-error bg-error-container/20 px-2 py-1 rounded">{{ $availableRooms }} Kamar Tersisa</span>
                            @else
                                <span class="text-label-sm font-semibold text-secondary bg-secondary-container/20 px-2 py-1 rounded">Tersedia</span>
                            @endif
                        </div>
                        @if($availableRooms == 0)
                            <a href="{{ route('boarding-house.show', $house->slug) }}" class="w-full py-3 border border-primary text-primary font-label-md rounded-lg hover:bg-primary/5 transition-colors mt-2 text-center block">
                                Gabung Waitlist
                            </a>
                        @else
                            <a href="{{ route('kos.rooms', $house->slug) }}" class="w-full py-3 bg-primary text-white font-label-md rounded-lg hover:bg-primary-container transition-colors mt-2 text-center block">
                                Lihat Detail
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-xxl">
                    <span class="material-symbols-outlined text-5xl text-text-muted mb-md block">search_off</span>
                    <p class="text-headline-md text-text-muted">Tidak ada kos ditemukan.</p>
                    <p class="text-body-md text-text-muted mt-sm">Coba ubah filter atau kata kunci pencarian Anda.</p>
                </div>
            @endforelse
        </div>

        @if($boardingHouses->count() > 0)
        <div class="flex justify-center items-center gap-md py-xxl">
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-border hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-white font-bold">1</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-border hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        </div>
        @endif
    </section>
</main>
@endsection
