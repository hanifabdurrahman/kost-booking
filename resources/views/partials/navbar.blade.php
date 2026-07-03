<nav class="sticky top-0 w-full z-50 bg-surface/80 backdrop-blur-xl border-b border-border transition-all">
    <div class="flex items-center px-6 md:px-8 py-4 max-w-container-max mx-auto">
        <div class="flex-1 flex items-center">
            <a href="{{ route('home') }}" class="text-xl md:text-headline-md font-headline-md font-bold text-primary tracking-tight hover:opacity-80 transition-opacity">
                Kost Booking
            </a>
        </div>

        <div class="hidden md:flex items-center justify-center space-x-8 lg:space-x-xl shrink-0">
            <a href="{{ route('home') }}"
                class="font-body-md relative group {{ request()->routeIs('home*') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary transition-colors' }}">
                Cari Kos
                <span class="absolute -bottom-1.5 left-0 w-full h-[2px] rounded-full transition-all duration-300 {{ request()->routeIs('home*') ? 'bg-primary' : 'bg-primary scale-x-0 group-hover:scale-x-100' }}"></span>
            </a>

            <a href="{{ route('check-booking') }}"
                class="font-body-md relative group {{ request()->routeIs('check-booking*') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary transition-colors' }}">
                Cek Pesanan
                <span class="absolute -bottom-1.5 left-0 w-full h-[2px] rounded-full transition-all duration-300 {{ request()->routeIs('check-booking*') ? 'bg-primary' : 'bg-primary scale-x-0 group-hover:scale-x-100' }}"></span>
            </a>

            <a href="#categories" class="font-body-md relative group text-on-surface-variant hover:text-primary transition-colors">
                Kategori
                <span class="absolute -bottom-1.5 left-0 w-full h-[2px] bg-primary rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
            </a>

            <a href="#" class="font-body-md relative group text-on-surface-variant hover:text-primary transition-colors">
                Bantuan
                <span class="absolute -bottom-1.5 left-0 w-full h-[2px] bg-primary rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></span>
            </a>
        </div>

        <div class="flex-1 flex justify-end items-center">
            <button id="mobileMenuBtn" type="button" class="md:hidden text-on-surface-variant hover:text-primary p-2 -mr-2 rounded-lg transition-colors hover:bg-surface-variant">
                <span id="menuIcon" class="material-symbols-outlined text-[28px] transition-transform duration-300">menu</span>
            </button>
        </div>
    </div>

    <div id="mobileMenu" class="absolute top-full left-0 w-full bg-white border-b border-border shadow-lg transition-all duration-300 origin-top opacity-0 invisible -translate-y-4 md:hidden">
        <div class="flex flex-col px-6 py-4 space-y-4 pb-6">
            <a href="{{ route('home') }}" class="font-body-md flex items-center justify-between {{ request()->routeIs('home*') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Cari Kos
                @if(request()->routeIs('home*')) <span class="material-symbols-outlined text-[18px]">chevron_right</span> @endif
            </a>
            <hr class="border-border/50">

            <a href="{{ route('check-booking') }}" class="font-body-md flex items-center justify-between {{ request()->routeIs('check-booking*') ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                Cek Pesanan
                @if(request()->routeIs('check-booking*')) <span class="material-symbols-outlined text-[18px]">chevron_right</span> @endif
            </a>
            <hr class="border-border/50">

            <a href="#categories" class="font-body-md text-on-surface-variant">Kategori</a>
            <hr class="border-border/50">

            <a href="#" class="font-body-md text-on-surface-variant">Bantuan</a>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('mobileMenuBtn');
        const menu = document.getElementById('mobileMenu');
        const icon = document.getElementById('menuIcon');

        if(btn && menu && icon) {
            btn.addEventListener('click', function() {
                // Toggle tampilan menu (Muncul / Hilang dengan animasi)
                menu.classList.toggle('opacity-0');
                menu.classList.toggle('invisible');
                menu.classList.toggle('-translate-y-4');

                // Ubah ikon dari 'menu' (hamburger) jadi 'close' (silang)
                if (menu.classList.contains('invisible')) {
                    icon.textContent = 'menu';
                    icon.classList.remove('rotate-90');
                } else {
                    icon.textContent = 'close';
                    icon.classList.add('rotate-90');
                }
            });
        }
    });
</script>
