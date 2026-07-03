@extends('layouts.homeLayout')

@section('content')
<main class="max-w-container-max mx-auto px-4 sm:px-8 py-8 md:py-xl">
    <header class="mb-10 md:mb-xxl text-center md:text-left flex flex-col md:items-start items-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-variant/50 text-text-muted mb-4 md:mb-base transition-colors hover:bg-surface-variant">
            <span class="material-symbols-outlined text-[18px]">location_on</span>
            <span class="text-label-md font-medium">{{ $boardingHouse->city->name ?? 'Indonesia' }}</span>
        </div>
        <h1 class="text-4xl md:text-5xl font-extrabold text-on-background mb-4 md:mb-sm leading-tight tracking-tight">
            Pilih Kamar Favorit Anda
        </h1>
        <p class="text-body-lg text-text-muted max-w-2xl leading-relaxed">
            {!! $boardingHouse->description ?? 'Jelajahi pilihan kamar terbaik yang kami sediakan untuk kenyamanan Anda.' !!}
        </p>
    </header>

    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-xl">
        @forelse($boardingHouse->rooms as $room)
            @php
                $roomImage = $room->images->first()->image ?? $boardingHouse->thumbnail;
                $bonuses = $boardingHouse->bonuses->take(4);
            @endphp

            <article class="flex flex-col bg-white border border-border/60 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 hover:border-primary/40 transition-all duration-300 group">
                <div class="relative h-64 sm:h-72 w-full overflow-hidden bg-surface-variant">
                    <div class="bg-cover bg-center w-full h-full group-hover:scale-110 transition-transform duration-700 ease-in-out"
                         style="background-image: url('{{ asset('storage/' . $roomImage) }}')">
                    </div>

                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                    <div class="absolute top-4 right-4 z-10">
                        @if($room->is_available)
                            <span class="inline-flex items-center gap-1.5 bg-secondary-container/90 backdrop-blur-sm text-on-secondary-container px-4 py-1.5 rounded-full text-label-md font-semibold shadow-sm border border-secondary-container/50">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-error-container/90 backdrop-blur-sm text-on-error-container px-4 py-1.5 rounded-full text-label-md font-semibold shadow-sm border border-error-container/50">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Penuh
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col flex-grow p-5 md:p-lg">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mb-6">
                        <div class="flex-1">
                            <h3 class="text-headline-md font-bold text-on-surface mb-2 line-clamp-1 group-hover:text-primary transition-colors">{{ $room->name }}</h3>
                            <div class="flex flex-wrap items-center gap-4 text-text-muted">
                                <div class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[18px] opacity-80">square_foot</span>
                                    <span class="text-label-md font-medium">{{ $room->square_feet }} m²</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[18px] opacity-80">person</span>
                                    <span class="text-label-md font-medium">{{ $room->capacity }} Orang</span>
                                </div>
                            </div>
                        </div>
                        <div class="sm:text-right bg-surface px-3 py-2 rounded-lg border border-border/50 sm:border-none sm:bg-transparent sm:px-0 sm:py-0">
                            <p class="text-title-lg md:text-headline-md font-bold text-primary">
                                Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                            </p>
                            <p class="text-label-sm text-text-muted">/ bulan</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <p class="text-label-sm font-semibold text-on-surface-variant mb-3 uppercase tracking-wider">Fasilitas Utama</p>
                        <div class="flex flex-wrap gap-2.5">
                            @forelse($bonuses as $bonus)
                                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-surface-variant/30 hover:bg-surface-variant/60 transition-colors border border-border/60 rounded-lg">
                                    <span class="material-symbols-outlined text-primary text-[16px]">check_circle</span>
                                    <span class="text-label-sm font-medium text-on-surface">{{ $bonus->name }}</span>
                                </div>
                            @empty
                                <span class="text-label-sm text-text-muted italic">Fasilitas standar tersedia</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-auto pt-4">
                        <form action="{{ route('booking', $boardingHouse->slug) }}" method="POST">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            <input type="hidden" name="boarding_house_id" value="{{ $boardingHouse->id }}">

                            <button type="submit" {{ !$room->is_available ? 'disabled' : '' }}
                                    class="w-full py-3 md:py-lg rounded-xl font-bold text-label-lg transition-all duration-300 flex justify-center items-center gap-2
                                    {{ $room->is_available
                                        ? 'bg-primary text-on-primary hover:bg-primary/90 hover:shadow-md hover:-translate-y-0.5 active:translate-y-0'
                                        : 'bg-surface-variant text-text-muted cursor-not-allowed opacity-70' }}">
                                @if($room->is_available)
                                    Pesan Kamar Ini
                                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                                @else
                                    Kamar Tidak Tersedia
                                    <span class="material-symbols-outlined text-[20px]">lock</span>
                                @endif
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center text-center py-20 px-4 bg-surface-variant/20 rounded-3xl border border-dashed border-border">
                <div class="w-20 h-20 bg-surface-variant rounded-full flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-4xl text-text-muted">meeting_room</span>
                </div>
                <h3 class="text-headline-md font-bold text-on-surface mb-2">Belum Ada Kamar</h3>
                <p class="text-body-md text-text-muted max-w-sm">Maaf, saat ini belum ada kamar yang tersedia atau terdaftar di properti ini.</p>
            </div>
        @endforelse
    </section>
</main>
<div class="h-16 md:h-xxl"></div>
@endsection
