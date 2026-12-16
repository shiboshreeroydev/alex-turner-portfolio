@extends('layouts.app')
@section('title', 'Admin Login — ' . ($s['site_name'] ?? 'Alex Turner'))
@section('content')
<section class="relative min-h-screen flex items-center justify-center px-5 pt-28 pb-20 overflow-hidden">
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="relative w-full max-w-md bg-[#101016] border border-white/12 rounded-[2rem] p-8 sm:p-10 shadow-2xl">
    <div class="text-center mb-8">
      <span class="inline-flex w-16 h-16 rounded-3xl items-center justify-center font-display font-black text-3xl text-white mb-4" style="background:linear-gradient(135deg,#7c3aed,#ec4899,#f97316)">A</span>
      <h1 class="font-display font-black text-3xl tracking-tight">Admin Login</h1>
      <p class="text-white/50 font-semibold mt-2">Manage projects, services, testimonials and messages.</p>
    </div>
    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
      @csrf
      <div>
        <label for="login-email" class="block font-bold text-sm tracking-wide text-white/70 mb-2">Email</label>
        <input id="login-email" name="email" type="email" required autofocus value="{{ old('email') }}" placeholder="admin@alex.local"
               class="w-full bg-[#17171f] border-[1.5px] border-white/15 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-pink-500">
        @error('email')<p class="text-red-400 font-semibold text-sm mt-2">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="login-password" class="block font-bold text-sm tracking-wide text-white/70 mb-2">Password</label>
        <div class="relative">
          <input id="login-password" name="password" type="password" required placeholder="••••••••••"
                 class="w-full bg-[#17171f] border-[1.5px] border-white/15 rounded-xl px-4 py-3.5 pr-12 text-white focus:outline-none focus:border-pink-500">
          <button type="button" id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 text-white/50 hover:text-white" aria-label="Show password">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
        @error('password')<p class="text-red-400 font-semibold text-sm mt-2">{{ $message }}</p>@enderror
      </div>
      <label class="flex items-center gap-3 font-semibold text-white/70 cursor-pointer">
        <input type="checkbox" name="remember" value="1" class="w-5 h-5 accent-pink-500"> Remember me
      </label>
      <button type="submit" class="btn-gradient w-full text-center !py-4">LOGIN TO ADMIN</button>
    </form>
    <p class="text-center mt-7"><a href="{{ route('home') }}" class="text-white/50 font-semibold hover:text-white transition"><i class="fa-solid fa-arrow-left mr-2"></i>Back to website</a></p>
  </div>
</section>
<script>
  var tp=document.getElementById('toggle-password'),pw=document.getElementById('login-password');
  if(tp&&pw)tp.addEventListener('click',function(){var show=pw.type==='password';pw.type=show?'text':'password';tp.innerHTML='<i class="fa-solid fa-eye'+(show?'-slash':'')+'"></i>';});
</script>
@endsection
