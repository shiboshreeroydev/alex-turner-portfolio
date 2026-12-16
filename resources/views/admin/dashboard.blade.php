@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('content')
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
  @foreach($counts as $label => $count)
    <div class="bg-[#12121c] border border-white/10 rounded-3xl p-6 hover:border-pink-500/50 transition">
      <p class="font-display font-black text-4xl sm:text-5xl {{ $label === 'Unread Messages' && $count > 0 ? 'grad-text' : '' }}">{{ $count }}</p>
      <p class="text-white/50 font-semibold mt-2">{{ $label }}</p>
    </div>
  @endforeach
  <a href="{{ route('home') }}" target="_blank" rel="noopener" class="rounded-3xl p-6 text-white transition hover:-translate-y-1" style="background:linear-gradient(135deg,#7c3aed,#ec4899,#f97316)">
    <p class="font-display font-black text-2xl sm:text-3xl leading-tight">View Live<br>Website</p>
    <p class="font-semibold text-white/85 mt-2"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Open homepage</p>
  </a>
</div>

<div class="grid lg:grid-cols-2 gap-5 mt-6">
  <section class="bg-[#12121c] border border-white/10 rounded-3xl p-6">
    <div class="flex items-center justify-between mb-5">
      <h2 class="font-display font-black text-xl">Recent Messages</h2>
      <a href="{{ route('admin.messages.index') }}" class="text-pink-400 font-bold text-sm hover:text-pink-300">View all</a>
    </div>
    @forelse($recentMessages as $m)
      <a href="{{ route('admin.messages.show', $m) }}" class="flex gap-4 py-3.5 border-b border-white/8 last:border-0 hover:bg-white/5 rounded-xl px-2 transition" style="border-color:rgba(255,255,255,.07)">
        <span class="w-11 h-11 flex-none rounded-full flex items-center justify-center font-display font-black" style="background:linear-gradient(135deg,#7c3aed,#ec4899)">{{ strtoupper(substr($m->name, 0, 1)) }}</span>
        <span class="min-w-0 flex-1">
          <span class="flex items-center gap-2 font-bold truncate">{{ $m->name }}
            @unless($m->is_read)<span class="bg-pink-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">NEW</span>@endunless
          </span>
          <span class="block text-white/50 text-sm truncate">{{ $m->message }}</span>
        </span>
        <span class="text-white/35 text-xs font-semibold flex-none">{{ $m->created_at->diffForHumans() }}</span>
      </a>
    @empty
      <p class="text-white/45 font-semibold py-6 text-center">No messages yet. New contact-form messages will appear here.</p>
    @endforelse
  </section>

  <section class="bg-[#12121c] border border-white/10 rounded-3xl p-6">
    <div class="flex items-center justify-between mb-5">
      <h2 class="font-display font-black text-xl">Latest Projects</h2>
      <a href="{{ route('admin.resource.index', 'projects') }}" class="text-pink-400 font-bold text-sm hover:text-pink-300">Manage</a>
    </div>
    @forelse($recentProjects as $p)
      <div class="flex gap-4 items-center py-3 border-b last:border-0" style="border-color:rgba(255,255,255,.07)">
        <img src="{{ \App\Support\Media::url($p->image) }}" alt="{{ $p->title }}" class="w-20 h-14 rounded-xl object-cover flex-none">
        <div class="min-w-0 flex-1">
          <p class="font-bold truncate">{{ $p->client ?: $p->title }}</p>
          <p class="text-white/45 text-sm truncate">{{ $p->category }} · {{ $p->year }}</p>
        </div>
        <span class="text-xs font-black px-2.5 py-1 rounded-full {{ $p->is_active ? 'bg-green-500/20 text-green-300' : 'bg-white/10 text-white/50' }}">{{ $p->is_active ? 'LIVE' : 'HIDDEN' }}</span>
      </div>
    @empty
      <p class="text-white/45 font-semibold py-6 text-center">No projects yet.</p>
    @endforelse
    <div class="grid grid-cols-2 gap-3 mt-6">
      <a href="{{ route('admin.resource.create', 'projects') }}" class="btn-gradient text-center !py-3 text-sm">+ NEW PROJECT</a>
      <a href="{{ route('admin.settings') }}" class="btn-outline-light text-center !py-3 text-sm">EDIT SITE TEXT</a>
    </div>
  </section>
</div>
@endsection
