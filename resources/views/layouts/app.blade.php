<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', $s['meta_title'] ?? 'Alex Turner — 3D Designer')</title>
<meta name="description" content="{{ $s['meta_description'] ?? '' }}">
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $s['meta_title'] ?? 'Alex Turner — 3D Designer' }}">
<meta property="og:description" content="{{ $s['meta_description'] ?? '' }}">
<meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%237c3aed'/%3E%3Cstop offset='.5' stop-color='%23ec4899'/%3E%3Cstop offset='1' stop-color='%23f97316'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='100' height='100' rx='24' fill='url(%23g)'/%3E%3Ctext x='50' y='68' font-size='56' font-family='Arial' font-weight='900' fill='white' text-anchor='middle'%3EA%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,400;0,600;0,700;0,800;0,900;1,900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  fontFamily: { display: ['Archivo','sans-serif'], body: ['Inter','sans-serif'] },
  colors: { ink: '#050505', violet2: '#7c3aed', pink2: '#ec4899', orange2: '#f97316' }
} } };
</script>
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="bg-ink text-white font-body antialiased overflow-x-hidden">

{{-- Toast (AngularJS-style, top-right slide-in) --}}
<div id="toast-box" class="fixed top-5 right-5 z-[100] space-y-3" aria-live="polite"></div>
@if(session('toast'))
<script>window.__flashToast = @json(session('toast'));</script>
@endif
@if($errors->any())
<script>window.__flashError = @json($errors->first());</script>
@endif

<header class="fixed inset-x-0 top-0 z-50 mix-blend-difference">
  <nav class="max-w-[1500px] mx-auto flex items-center justify-between px-5 sm:px-10 py-5" aria-label="Main">
    <a href="{{ route('home') }}" class="font-display font-black tracking-tight text-lg sm:text-xl">{{ strtoupper($s['site_name'] ?? 'Alex Turner') }}<span class="text-pink2">.</span></a>
    <ul class="hidden md:flex items-center gap-10 lg:gap-16 font-display font-bold tracking-[0.18em] text-sm">
      <li><a class="nav-link" href="{{ route('home') }}#about">ABOUT</a></li>
      <li><a class="nav-link" href="{{ route('home') }}#customers">CUSTOMERS</a></li>
      <li><a class="nav-link" href="{{ route('home') }}#projects">PROJECTS</a></li>
      <li><a class="nav-link" href="{{ route('home') }}#contact">CONTACT</a></li>
    </ul>
    <button id="menu-btn" class="md:hidden text-2xl" aria-label="Open menu" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
  </nav>
</header>
<div id="mobile-menu" class="fixed inset-0 z-[60] bg-black/95 backdrop-blur hidden flex-col items-center justify-center gap-8 font-display font-black text-4xl">
  <button id="menu-close" class="absolute top-5 right-6 text-3xl" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
  <a href="{{ route('home') }}#about" class="mobile-link">ABOUT</a>
  <a href="{{ route('home') }}#customers" class="mobile-link">CUSTOMERS</a>
  <a href="{{ route('home') }}#projects" class="mobile-link">PROJECTS</a>
  <a href="{{ route('home') }}#contact" class="mobile-link grad-text">CONTACT</a>
</div>

<main>@yield('content')</main>

<footer class="relative bg-black pt-20 pb-0 overflow-hidden">
  <div class="max-w-[1500px] mx-auto px-5 sm:px-10">
    <h2 class="footer-name font-display font-black leading-none text-center select-none">{{ strtoupper($s['site_name'] ?? 'Alex Turner') }}</h2>
    <div class="grid sm:grid-cols-3 gap-10 py-14 text-center sm:text-left">
      <div>
        <h3 class="font-display font-black tracking-[0.2em] text-sm text-white/50 mb-4">SOCIAL</h3>
        <ul class="space-y-2 font-semibold">
          <li><a class="footer-link" href="{{ $s['instagram'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa-brands fa-instagram mr-2"></i>Instagram</a></li>
          <li><a class="footer-link" href="{{ $s['facebook'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa-brands fa-facebook mr-2"></i>Facebook</a></li>
          <li><a class="footer-link" href="{{ $s['artstation'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa-brands fa-artstation mr-2"></i>Artstation</a></li>
          <li><a class="footer-link" href="{{ $s['deviantart'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa-brands fa-deviantart mr-2"></i>Deviantart</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-display font-black tracking-[0.2em] text-sm text-white/50 mb-4">CONTACT</h3>
        <ul class="space-y-2 font-semibold">
          <li><a class="footer-link" href="mailto:{{ $s['email'] ?? '' }}">{{ $s['email'] ?? '' }}</a></li>
          <li><a class="footer-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $s['phone'] ?? '') }}">{{ $s['phone'] ?? '' }}</a></li>
          <li class="text-white/70">{{ $s['address'] ?? '' }}</li>
        </ul>
      </div>
      <div>
        <h3 class="font-display font-black tracking-[0.2em] text-sm text-white/50 mb-4">MENU</h3>
        <ul class="space-y-2 font-semibold">
          <li><a class="footer-link" href="{{ route('home') }}#about">About</a></li>
          <li><a class="footer-link" href="{{ route('home') }}#services">Services</a></li>
          <li><a class="footer-link" href="{{ route('home') }}#projects">Projects</a></li>
          <li><a class="footer-link" href="{{ route('login') }}">Admin Login</a></li>
        </ul>
      </div>
    </div>
    <p class="text-center text-white/40 text-sm pb-8">{{ $s['footer_text'] ?? '' }}</p>
  </div>
  {{-- Colorful geometric shape strip (CSS/SVG, as in the video footer) --}}
  <div class="shape-strip" aria-hidden="true">
    <svg viewBox="0 0 1500 130" preserveAspectRatio="xMidYMax slice" class="w-full h-[110px] block">
      <path d="M60 20 L130 110 M130 20 L60 110" stroke="#7c3aed" stroke-width="26" stroke-linecap="round"/>
      <circle cx="235" cy="85" r="34" fill="#22c55e"/>
      <circle cx="330" cy="45" r="20" fill="#fbcfe8"/>
      <path d="M400 115 A55 55 0 0 1 510 115" fill="none" stroke="#ffffff" stroke-width="24"/>
      <circle cx="620" cy="70" r="42" fill="#7c3aed"/>
      <path d="M720 35 L775 75 L720 115 M790 35 L845 75 L790 115" fill="none" stroke="#ffffff" stroke-width="20" stroke-linejoin="round"/>
      <path d="M905 130 A60 60 0 0 1 1025 130 Z" fill="#f97316"/>
      <path d="M1100 115 L1160 25 L1220 115 Z" fill="#ffffff"/>
      <circle cx="1340" cy="70" r="42" fill="none" stroke="#ec4899" stroke-width="22"/>
      <rect x="1430" y="40" width="52" height="52" rx="10" fill="#facc15" transform="rotate(18 1456 66)"/>
    </svg>
  </div>
</footer>

<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
