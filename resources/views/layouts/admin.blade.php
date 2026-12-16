<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin') — Alex Turner Portfolio</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='24' fill='%237c3aed'/%3E%3Ctext x='50' y='68' font-size='56' font-family='Arial' font-weight='900' fill='white' text-anchor='middle'%3EA%3C/text%3E%3C/svg%3E">
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{display:['Archivo','sans-serif'],body:['Inter','sans-serif']}}}};</script>
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
<style>
  .admin-input{width:100%;background:#17171f;border:1.5px solid rgba(255,255,255,.14);border-radius:.8rem;
    padding:.75rem 1rem;color:#fff;transition:border-color .25s,box-shadow .25s}
  .admin-input:focus{outline:none;border-color:#ec4899;box-shadow:0 0 0 4px rgba(236,72,153,.16)}
  .admin-label{display:block;font-weight:700;font-size:.85rem;letter-spacing:.04em;color:rgba(255,255,255,.75);margin-bottom:.45rem}
  .side-link{display:flex;align-items:center;gap:.8rem;padding:.72rem 1rem;border-radius:.8rem;font-weight:600;
    color:rgba(255,255,255,.72);transition:all .22s}
  .side-link:hover{background:rgba(255,255,255,.07);color:#fff}
  .side-link.active{background:linear-gradient(92deg,#7c3aed,#ec4899);color:#fff;box-shadow:0 10px 26px -10px rgba(236,72,153,.7)}
</style>
</head>
<body class="bg-[#0a0a10] text-white font-body antialiased">
<div id="toast-box" class="fixed top-5 right-5 z-[100] space-y-3" aria-live="polite"></div>
@if(session('toast'))<script>window.__flashToast=@json(session('toast'));</script>@endif
@if($errors->any())<script>window.__flashError=@json($errors->first());</script>@endif

<div class="min-h-screen lg:flex">
  {{-- Sidebar --}}
  <aside id="admin-sidebar" class="fixed lg:sticky top-0 z-40 h-screen w-72 flex-none bg-[#0e0e16] border-r border-white/10 p-6 flex-col -translate-x-full lg:translate-x-0 transition-transform duration-300 flex">
    <a href="{{ route('admin.dashboard') }}" class="font-display font-black text-2xl tracking-tight">ALEX TURNER<span class="text-pink-500">.</span></a>
    <p class="text-white/40 text-sm font-semibold mt-1 mb-8">Portfolio Admin Panel</p>
    <nav class="space-y-1.5 flex-1 overflow-y-auto" aria-label="Admin">
      <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge w-5"></i>Dashboard</a>
      @foreach(\App\Http\Controllers\Admin\ResourceController::definitions() as $key => $def)
        <a href="{{ route('admin.resource.index', $key) }}" class="side-link {{ request()->route('resource') === $key ? 'active' : '' }}">
          <i class="{{ $def['icon'] }} w-5"></i>{{ $def['title'] }}
        </a>
      @endforeach
      <a href="{{ route('admin.messages.index') }}" class="side-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
        <i class="fa-solid fa-envelope w-5"></i>Messages
        @php $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
        @if($unreadCount)<span class="ml-auto bg-pink-500 text-white text-xs font-black rounded-full px-2 py-0.5">{{ $unreadCount }}</span>@endif
      </a>
      <a href="{{ route('admin.settings') }}" class="side-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="fa-solid fa-gear w-5"></i>Site Settings</a>
      <a href="{{ route('home') }}" target="_blank" rel="noopener" class="side-link"><i class="fa-solid fa-globe w-5"></i>View Website</a>
    </nav>
    <div class="border-t border-white/10 pt-5 mt-5">
      <p class="font-bold truncate">{{ auth()->user()->name }}</p>
      <p class="text-white/40 text-sm truncate mb-4">{{ auth()->user()->email }}</p>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="w-full bg-white/8 hover:bg-white/15 border border-white/15 font-bold rounded-xl py-2.5 transition" style="background:rgba(255,255,255,.07)">
          <i class="fa-solid fa-right-from-bracket mr-2"></i>Logout
        </button>
      </form>
    </div>
  </aside>
  <div id="sidebar-overlay" class="fixed inset-0 bg-black/70 z-30 hidden lg:hidden"></div>

  <div class="flex-1 min-w-0">
    <header class="sticky top-0 z-20 bg-[#0a0a10]/90 backdrop-blur border-b border-white/10 px-5 sm:px-8 py-4 flex items-center gap-4">
      <button id="sidebar-btn" class="lg:hidden text-xl" aria-label="Open admin menu"><i class="fa-solid fa-bars"></i></button>
      <h1 class="font-display font-black text-xl sm:text-2xl tracking-tight">@yield('heading', 'Dashboard')</h1>
      <div class="ml-auto">@yield('actions')</div>
    </header>
    <main class="p-5 sm:p-8 max-w-[1200px] mx-auto w-full">
      @yield('content')
    </main>
  </div>
</div>
<script src="{{ asset('js/site.js') }}"></script>
<script>
  var sb=document.getElementById('admin-sidebar'),ov=document.getElementById('sidebar-overlay'),btn=document.getElementById('sidebar-btn');
  function setSidebar(open){sb.classList.toggle('-translate-x-full',!open);ov.classList.toggle('hidden',!open);}
  if(btn)btn.addEventListener('click',function(){setSidebar(sb.classList.contains('-translate-x-full'));});
  if(ov)ov.addEventListener('click',function(){setSidebar(false);});
</script>
</body>
</html>
