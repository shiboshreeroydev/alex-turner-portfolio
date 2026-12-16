@extends('layouts.app')
@section('title', $project->title . ' — ' . ($s['site_name'] ?? 'Alex Turner'))

@section('content')
<section class="pt-32 sm:pt-40 pb-24">
  <div class="max-w-[1300px] mx-auto px-5 sm:px-10">
    <a href="{{ route('home') }}#projects" class="font-display font-bold tracking-widest text-sm text-white/60 hover:text-white transition"><i class="fa-solid fa-arrow-left mr-2"></i>ALL PROJECTS</a>
    <p class="mt-10 font-display font-bold tracking-[0.3em] text-xs text-white/50">CLIENT — {{ strtoupper($project->client ?: $project->title) }}</p>
    <h1 class="font-display font-black tracking-tight leading-[0.95] mt-3" style="font-size:clamp(2.8rem,8vw,7rem)">{{ $project->title }}</h1>
    <div class="mt-6 flex flex-wrap gap-3 font-semibold">
      @if($project->category)<span class="chip">{{ $project->category }}</span>@endif
      @if($project->year)<span class="chip">{{ $project->year }}</span>@endif
      @if($project->client)<span class="chip">{{ $project->client }}</span>@endif
    </div>
    <div class="grid sm:grid-cols-5 gap-5 mt-12">
      <div class="project-img sm:col-span-3 reveal"><img src="{{ \App\Support\Media::url($project->image) }}" alt="{{ $project->title }} main artwork"></div>
      <div class="project-img sm:col-span-2 reveal" data-delay="120"><img src="{{ \App\Support\Media::url($project->image_two ?: $project->image) }}" alt="{{ $project->title }} second artwork"></div>
    </div>
    <div class="grid md:grid-cols-3 gap-10 mt-14">
      <div class="md:col-span-2">
        <h2 class="font-display font-black text-3xl mb-4">About this project</h2>
        <p class="text-white/75 text-lg leading-relaxed">{{ $project->description }}</p>
      </div>
      <aside class="bg-white/5 border border-white/10 rounded-3xl p-7 h-fit">
        <h3 class="font-display font-black tracking-widest text-sm text-white/50 mb-4">PROJECT DETAILS</h3>
        <dl class="space-y-3 font-semibold">
          <div class="flex justify-between gap-4"><dt class="text-white/50">Client</dt><dd>{{ $project->client ?: '—' }}</dd></div>
          <div class="flex justify-between gap-4"><dt class="text-white/50">Category</dt><dd>{{ $project->category ?: '—' }}</dd></div>
          <div class="flex justify-between gap-4"><dt class="text-white/50">Year</dt><dd>{{ $project->year ?: '—' }}</dd></div>
        </dl>
        @if($project->live_url && $project->live_url !== '#')
          <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="btn-gradient w-full text-center mt-7">LIVE PROJECT</a>
        @endif
        <a href="{{ route('home') }}#contact" class="btn-outline-light w-full text-center mt-3">START YOUR PROJECT</a>
      </aside>
    </div>

    @if($more->count())
    <h2 class="font-display font-black text-4xl sm:text-5xl mt-24 mb-10">More Projects</h2>
    <div class="grid sm:grid-cols-2 gap-6">
      @foreach($more as $p)
        <a href="{{ route('projects.show', $p->slug) }}" class="group block">
          <div class="project-img"><img src="{{ \App\Support\Media::url($p->image) }}" alt="{{ $p->title }} artwork" loading="lazy"></div>
          <h3 class="font-display font-black text-2xl mt-4 group-hover:text-pink2 transition">{{ $p->client ?: $p->title }}</h3>
          <p class="text-white/50 font-semibold">{{ $p->category }} @if($p->year)· {{ $p->year }}@endif</p>
        </a>
      @endforeach
    </div>
    @endif
  </div>
</section>
@endsection
