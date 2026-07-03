<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Booking Successful | Kost Booking</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script>
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      "colors": {
        "border": "#E2E8F0",
        "on-primary-container": "#dad7ff",
        "on-secondary-fixed": "#002113",
        "primary-container": "#4f46e5",
        "secondary-fixed-dim": "#4edea3",
        "background": "#FFFFFF",
        "on-error": "#ffffff",
        "text-muted": "#64748B",
        "on-secondary": "#ffffff",
        "outline-variant": "#c7c4d8",
        "surface-container-high": "#e2e7ff",
        "error-container": "#ffdad6",
        "secondary": "#006c49",
        "tertiary": "#7e3000",
        "surface-tint": "#4d44e3",
        "tertiary-fixed": "#ffdbcc",
        "error": "#ba1a1a",
        "primary-fixed-dim": "#c3c0ff",
        "surface-dim": "#d2d9f4",
        "surface": "#F8FAFC",
        "on-background": "#131b2e",
        "surface-variant": "#dae2fd",
        "outline": "#777587",
        "inverse-primary": "#c3c0ff",
        "surface-container": "#eaedff",
        "surface-container-lowest": "#ffffff",
        "inverse-on-surface": "#eef0ff",
        "on-tertiary": "#ffffff",
        "inverse-surface": "#283044",
        "secondary-fixed": "#6ffbbe",
        "surface-container-highest": "#dae2fd",
        "on-primary-fixed-variant": "#3323cc",
        "on-primary": "#ffffff",
        "on-secondary-fixed-variant": "#005236",
        "on-tertiary-fixed": "#351000",
        "primary-fixed": "#e2dfff",
        "tertiary-container": "#a44100",
        "on-error-container": "#93000a",
        "secondary-container": "#6cf8bb",
        "on-surface-variant": "#464555",
        "on-tertiary-container": "#ffd2be",
        "on-secondary-container": "#00714d",
        "on-surface": "#131b2e",
        "primary": "#3525cd",
        "surface-container-low": "#f2f3ff",
        "surface-bright": "#faf8ff",
        "tertiary-fixed-dim": "#ffb695",
        "on-primary-fixed": "#0f0069",
        "on-tertiary-fixed-variant": "#7b2f00"
      },
      "borderRadius": {
        "DEFAULT": "0.25rem",
        "lg": "0.5rem",
        "xl": "0.75rem",
        "full": "9999px"
      },
      "spacing": {
        "xs": "4px",
        "xxl": "48px",
        "md": "16px",
        "sm": "8px",
        "gutter": "24px",
        "lg": "24px",
        "base": "8px",
        "xl": "32px",
        "container-max": "1280px"
      },
      "fontFamily": {
        "headline-lg": ["Inter"],
        "headline-md": ["Inter"],
        "body-lg": ["Inter"],
        "body-md": ["Inter"],
        "label-md": ["Inter"]
      },
      "fontSize": {
        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}]
      }
    }
  }
}
</script>
<style>
.material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}
@keyframes success-pop {
    0% { transform: scale(0.8); opacity: 0; }
    70% { transform: scale(1.1); }
    100% { transform: scale(1); opacity: 1; }
}
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}
.animate-success { animation: success-pop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards; }
.animate-float { animation: float 4s ease-in-out infinite; }
.glass-card {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(12px);
    border: 1px solid #E2E8F0;
}
</style>
</head>
<body class="bg-surface text-on-surface font-body-md min-h-screen flex flex-col items-center">

<header class="w-full py-6 px-8 flex justify-center">
    <div class="text-headline-md font-headline-md font-bold text-primary">Kost Booking</div>
</header>

<main class="flex-grow flex flex-col items-center justify-center w-full max-w-2xl px-6 py-12">
    <div class="relative mb-8 animate-success">
        <div class="w-24 h-24 bg-secondary-container rounded-full flex items-center justify-center animate-float">
            <span class="material-symbols-outlined text-on-secondary-container !text-5xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>
        <div class="absolute -top-2 -right-2 w-4 h-4 bg-primary-fixed rounded-full opacity-60"></div>
        <div class="absolute bottom-2 -left-4 w-6 h-6 bg-secondary-fixed rounded-full opacity-40"></div>
    </div>

    <h1 class="font-headline-lg text-headline-lg text-center text-on-background mb-2">Booking Successful!</h1>
    <p class="text-text-muted text-center mb-10 max-w-md">Your stay has been confirmed. A confirmation email and digital receipt have been sent to your inbox.</p>

    <div class="w-full glass-card rounded-xl shadow-sm overflow-hidden mb-12">
        <div class="p-6 md:p-8 space-y-6">
            <div class="flex justify-between items-start border-b border-border pb-6">
                <div>
                    <p class="font-label-md text-label-md text-text-muted mb-1">Booking Code</p>
                    <p class="font-headline-md text-headline-md text-on-background">{{ $transaction->code }}</p>
                </div>
                <span class="bg-secondary-container text-on-secondary-container px-4 py-1.5 rounded-full font-label-md text-label-md flex items-center gap-1.5">
                    <span class="material-symbols-outlined !text-sm">verified</span>
                    {{ ucfirst($transaction->payment_status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                <div class="space-y-1">
                    <p class="font-label-md text-label-md text-text-muted">Kost Name</p>
                    <p class="font-body-md text-body-md font-medium text-on-background">{{ $transaction->boardingHouse->name }}</p>
                </div>
                <div class="space-y-1">
                    <p class="font-label-md text-label-md text-text-muted">Room Type</p>
                    <p class="font-body-md text-body-md font-medium text-on-background">{{ $transaction->room->name }}</p>
                </div>
                <div class="space-y-1">
                    <p class="font-label-md text-label-md text-text-muted">Customer Name</p>
                    <p class="font-body-md text-body-md font-medium text-on-background">{{ $transaction->name }}</p>
                </div>
                <div class="space-y-1">
                    <p class="font-label-md text-label-md text-text-muted">Start Date</p>
                    <p class="font-body-md text-body-md font-medium text-on-background">{{ \Carbon\Carbon::parse($transaction->start_date)->isoFormat('MMMM D, YYYY') }}</p>
                </div>
            </div>

            <div class="pt-6 border-t border-border flex items-center gap-3 text-text-muted bg-surface-container-low -mx-8 -mb-8 px-8 py-4">
                <span class="material-symbols-outlined !text-lg">info</span>
                <p class="text-label-md font-label-md">Need help? Contact the property owner through the app dashboard.</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-4 w-full justify-center">
        <form action="{{ route('check-booking.show') }}" method="POST">
            @csrf
            <input type="hidden" name="code" value="{{ $transaction->code }}">
            <input type="hidden" name="email" value="{{ $transaction->email }}">
            <input type="hidden" name="phone_number" value="{{ $transaction->phone_number }}">
            <button type="submit" class="inline-flex items-center justify-center px-8 py-3.5 bg-surface-container-high text-on-background font-label-md text-label-md rounded-lg hover:bg-surface-variant transition-all active:scale-95">
                <span class="material-symbols-outlined mr-2">description</span>
                View Booking Details
            </button>
        </form>
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all active:scale-95">
            <span class="material-symbols-outlined mr-2">home</span>
            Back to Home
        </a>
    </div>
</main>

<footer class="w-full py-8 px-8 border-t border-border flex justify-between items-center bg-surface">
    <p class="text-label-md font-label-md text-text-muted">&copy; {{ date('Y') }} Kost Booking. All rights reserved.</p>
    <div class="flex gap-6">
        <a class="text-label-md font-label-md text-text-muted hover:text-primary transition-colors" href="#">Terms</a>
        <a class="text-label-md font-label-md text-text-muted hover:text-primary transition-colors" href="#">Privacy Policy</a>
    </div>
</footer>

<script>
    document.querySelectorAll('a[href="#"]').forEach(btn => {
        btn.addEventListener('click', (e) => e.preventDefault());
    });

    const bgEffect = document.createElement('div');
    bgEffect.className = 'fixed inset-0 pointer-events-none -z-10 opacity-30';
    bgEffect.innerHTML =
        '<div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary-fixed-dim blur-[120px] rounded-full"></div>' +
        '<div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-secondary-fixed-dim blur-[120px] rounded-full"></div>';
    document.body.appendChild(bgEffect);
</script>
</body>
</html>
