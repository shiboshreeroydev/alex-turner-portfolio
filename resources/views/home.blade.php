@extends('layouts.app')

@section('content')
{{-- ================= HERO ================= --}}
<section class="relative min-h-screen flex flex-col justify-center pt-28 pb-10 overflow-hidden" id="top">
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="relative max-w-[1500px] w-full mx-auto px-5 sm:px-10">
    <h1 class="hero-title font-display font-black text-center leading-[0.92] tracking-tight reveal">
      {{ $s['hero_title'] ?? "HI, I'M ALEX" }}
    </h1>
    <div class="hero-character-wrap reveal" data-delay="150">
      @include('partials.character')
    </div>
    <div class="relative z-20 mt-[-4vw] grid md:grid-cols-3 items-end gap-8">
      <p class="font-display font-bold tracking-wide text-sm sm:text-base leading-relaxed max-w-xs reveal">
        {{ $s['hero_kicker'] ?? '' }} <span class="text-pink2">✦</span>
      </p>
      <div class="hidden md:flex justify-center reveal" data-delay="200">
        <a href="#customers" class="scroll-hint" aria-label="Scroll down"><i class="fa-solid fa-arrow-down"></i></a>
      </div>
      <div class="md:text-right reveal" data-delay="250">
        <a href="#contact" class="btn-gradient">CONTACT ME <i class="fa-solid fa-arrow-up-right-from-square text-xs ml-1"></i></a>
      </div>
    </div>
  </div>
</section>

{{-- ================= CLIENTS + GALLERY ================= --}}
<section id="customers" class="relative py-16 sm:py-24">
  <div class="max-w-[1500px] mx-auto px-5 sm:px-10">
    <p class="text-center font-display font-bold tracking-[0.3em] text-white/40 text-xs mb-10 reveal">TRUSTED BY CREATIVE TEAMS &amp; BRANDS</p>
  </div>
  <div class="marquee" aria-label="Clients">
    <div class="marquee-track">
      @foreach(array_merge($clients->all(), $clients->all()) as $client)
        <div class="client-logo">
          @if($client->logo)
            <img src="{{ \App\Support\Media::url($client->logo) }}" alt="{{ $client->name }} logo" class="h-12 w-auto object-contain">
          @else
            <span class="client-icon"><i class="{{ $client->icon ?: 'fa-solid fa-cube' }}"></i></span>
            <span class="leading-tight text-left">
              <span class="block font-display font-black text-xl sm:text-2xl">{{ $client->name }}</span>
              @if($client->tagline)<span class="block text-xs text-white/50 font-semibold tracking-wide">{{ $client->tagline }}</span>@endif
            </span>
          @endif
        </div>
      @endforeach
    </div>
  </div>

  <div class="max-w-[1500px] mx-auto px-5 sm:px-10 mt-16 sm:mt-24">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
      @foreach($gallery as $i => $item)
        <figure class="gallery-card reveal {{ $i % 4 === 1 ? 'lg:translate-y-10' : '' }} {{ $i % 4 === 3 ? 'lg:translate-y-10' : '' }}" data-delay="{{ ($i % 4) * 90 }}">
          <img src="{{ \App\Support\Media::url($item->image) }}" alt="{{ $item->title }} — {{ $item->category }} artwork by Alex Turner" loading="lazy">
          <figcaption>
            <span class="font-display font-black">{{ $item->title }}</span>
            <span class="text-white/70 text-sm">{{ $item->category }}</span>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= ABOUT ================= --}}
<section id="about" class="relative py-24 sm:py-36 overflow-hidden">
  <div class="float-shape shape-flower" aria-hidden="true"></div>
  <div class="float-shape shape-crystal" aria-hidden="true"></div>
  <div class="float-shape shape-heart" aria-hidden="true"><i class="fa-solid fa-heart"></i></div>
  <div class="float-shape shape-blob" aria-hidden="true"></div>
  <div class="relative max-w-[1200px] mx-auto px-5 sm:px-10 text-center">
    <h2 id="about-heading" class="about-fill font-display font-black leading-none">{{ $s['about_heading'] ?? 'ABOUT ME' }}</h2>
    <p class="mt-10 text-lg sm:text-2xl leading-relaxed text-white/85 max-w-3xl mx-auto reveal">{{ $s['about_text'] ?? '' }}</p>
    <div class="mt-12 reveal" data-delay="150">
      <a href="#contact" class="btn-gradient">CONTACT ME <i class="fa-solid fa-arrow-up-right-from-square text-xs ml-1"></i></a>
    </div>
    <div class="mt-16 grid grid-cols-3 gap-6 max-w-2xl mx-auto reveal" data-delay="200">
      <div><p class="font-display font-black text-4xl sm:text-5xl grad-text"><span data-count="5">0</span>+</p><p class="text-white/50 font-semibold mt-1 text-sm sm:text-base">Years Experience</p></div>
      <div><p class="font-display font-black text-4xl sm:text-5xl grad-text"><span data-count="120">0</span>+</p><p class="text-white/50 font-semibold mt-1 text-sm sm:text-base">Projects Done</p></div>
      <div><p class="font-display font-black text-4xl sm:text-5xl grad-text"><span data-count="60">0</span>+</p><p class="text-white/50 font-semibold mt-1 text-sm sm:text-base">Happy Clients</p></div>
    </div>
  </div>
</section>

{{-- ================= SERVICES (white) ================= --}}
<section id="services" class="relative bg-white text-black rounded-t-[2.5rem] sm:rounded-t-[4rem] pt-20 sm:pt-28 pb-24">
  <div class="max-w-[1300px] mx-auto px-5 sm:px-10">
    <h2 class="section-title font-display font-black text-center leading-none reveal">{{ $s['services_heading'] ?? 'SERVICES' }}</h2>
    <div class="mt-14 sm:mt-20">
      @foreach($services as $i => $service)
        <article class="service-row reveal" data-delay="{{ $i * 60 }}">
          <span class="service-num font-display font-black">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          <div class="flex-1">
            <h3 class="font-display font-black text-2xl sm:text-4xl tracking-tight flex items-center gap-4">
              {{ $service->title }}
              @if($service->icon)<i class="{{ $service->icon }} service-icon"></i>@endif
            </h3>
            <p class="service-desc text-neutral-600 text-base sm:text-lg leading-relaxed max-w-2xl">{{ $service->description }}</p>
          </div>
          <a href="#contact" class="service-arrow" aria-label="Ask about {{ $service->title }}"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= PROJECTS (sticky stacked cards) ================= --}}
<section id="projects" class="relative bg-black py-24 sm:py-32">
  <div class="max-w-[1300px] mx-auto px-5 sm:px-10">
    <h2 class="section-title font-display font-black text-center leading-none reveal">{{ $s['projects_heading'] ?? 'PROJECTS' }}</h2>
    <div class="mt-16 sm:mt-24 space-y-10">
      @foreach($projects as $i => $project)
        <article class="project-card" style="--i: {{ $i }}">
          <div class="flex flex-wrap items-center gap-4 sm:gap-8 mb-6">
            <span class="font-display font-black text-5xl sm:text-7xl text-white/15 leading-none">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <div class="flex-1 min-w-[200px]">
              <p class="font-display font-bold tracking-[0.25em] text-xs text-white/50">CLIENT</p>
              <h3 class="font-display font-black text-3xl sm:text-5xl tracking-tight">{{ $project->client ?: $project->title }}</h3>
              <p class="text-white/50 font-semibold mt-1">{{ $project->category }} @if($project->year) · {{ $project->year }} @endif</p>
            </div>
            <a href="{{ route('projects.show', $project->slug) }}" class="btn-outline-light">LIVE PROJECT <i class="fa-solid fa-arrow-up-right-from-square text-xs ml-1"></i></a>
          </div>
          <div class="grid sm:grid-cols-5 gap-4 sm:gap-6">
            <a href="{{ route('projects.show', $project->slug) }}" class="project-img sm:col-span-3">
              <img src="{{ \App\Support\Media::url($project->image) }}" alt="{{ $project->title }} main artwork" loading="lazy">
            </a>
            <a href="{{ route('projects.show', $project->slug) }}" class="project-img sm:col-span-2">
              <img src="{{ \App\Support\Media::url($project->image_two ?: $project->image) }}" alt="{{ $project->title }} second artwork" loading="lazy">
            </a>
          </div>
          <p class="mt-6 text-white/65 text-base sm:text-lg leading-relaxed max-w-3xl">{{ $project->description }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= TESTIMONIALS ================= --}}
<section id="testimonials" class="relative py-24 sm:py-32 overflow-hidden">
  <div class="max-w-[1300px] mx-auto px-5 sm:px-10 text-center">
    <h2 class="font-display font-black text-4xl sm:text-6xl tracking-tight reveal">{{ $s['testimonials_heading'] ?? 'What Clients Are Saying' }}</h2>
    <p class="mt-4 text-white/50 font-semibold reveal" data-delay="100">Real words from studios, brands and founders Alex has worked with.</p>
  </div>
  @php $rows = $testimonials->chunk(max(1, (int) ceil($testimonials->count() / 2))); @endphp
  <div class="mt-14 space-y-5">
    @foreach($rows as $r => $row)
      <div class="marquee testimonial-marquee">
        <div class="marquee-track {{ $r % 2 === 1 ? 'reverse' : '' }}">
          @foreach(array_merge($row->all(), $row->all()) as $t)
            <blockquote class="testimonial-card">
              <div class="text-amber-400 text-sm mb-3" aria-label="{{ $t->rating }} out of 5 stars">
                @for($star = 1; $star <= 5; $star++)<i class="fa-{{ $star <= $t->rating ? 'solid' : 'regular' }} fa-star"></i>@endfor
              </div>
              <p class="text-white/85 leading-relaxed">“{{ $t->quote }}”</p>
              <footer class="mt-5 flex items-center gap-3">
                <img src="{{ \App\Support\Media::url($t->avatar, 'images/avatar-1.png') }}" alt="Avatar of {{ $t->name }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-white/20" loading="lazy">
                <span class="text-left">
                  <span class="block font-display font-black">{{ $t->name }}</span>
                  <span class="block text-sm text-white/50 font-semibold">{{ $t->company }}@if($t->role) · {{ $t->role }}@endif</span>
                </span>
              </footer>
            </blockquote>
          @endforeach
        </div>
      </div>
    @endforeach
  </div>
</section>

{{-- ================= CONTACT (white) ================= --}}
<section id="contact" class="relative bg-white text-black rounded-t-[2.5rem] sm:rounded-t-[4rem] pt-20 sm:pt-28 pb-24 overflow-hidden">
  <div class="contact-knot" aria-hidden="true"></div>
  <div class="contact-bolt" aria-hidden="true"><i class="fa-solid fa-bolt"></i></div>
  <div class="relative max-w-[1100px] mx-auto px-5 sm:px-10">
    <h2 class="contact-title font-display font-black text-center leading-[0.95] reveal">{{ $s['contact_heading'] ?? "LET'S GET IN TOUCH" }}</h2>
    <p class="text-center mt-6 reveal" data-delay="100">
      <a href="mailto:{{ $s['email'] ?? '' }}" class="font-display font-black text-xl sm:text-3xl grad-text hover:opacity-80 transition">{{ $s['email'] ?? '' }}</a>
    </p>
    <form method="POST" action="{{ route('contact.store') }}" class="mt-14 grid sm:grid-cols-2 gap-6 reveal" data-delay="150" novalidate>
      @csrf
      {{-- honeypot (hidden from humans) --}}
      <div class="hidden" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div>
        <label for="cf-name" class="form-label">Full Name <span class="text-pink-600">*</span></label>
        <input id="cf-name" name="name" type="text" required maxlength="120" value="{{ old('name') }}" placeholder="Your full name" class="form-input @error('name') form-error @enderror">
        @error('name')<p class="error-text">{{ $message }}</p>@enderror
      </div>
      <div>
        <label for="cf-email" class="form-label">Email <span class="text-pink-600">*</span></label>
        <input id="cf-email" name="email" type="email" required maxlength="160" value="{{ old('email') }}" placeholder="you@company.com" class="form-input @error('email') form-error @enderror">
        @error('email')<p class="error-text">{{ $message }}</p>@enderror
      </div>
      <div class="sm:col-span-2">
        <label for="cf-phone" class="form-label">Phone</label>
        <input id="cf-phone" name="phone" type="tel" maxlength="40" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" class="form-input @error('phone') form-error @enderror">
        @error('phone')<p class="error-text">{{ $message }}</p>@enderror
      </div>
      <div class="sm:col-span-2">
        <label for="cf-message" class="form-label">Message <span class="text-pink-600">*</span></label>
        <textarea id="cf-message" name="message" required rows="5" maxlength="5000" placeholder="Tell Alex about your project…" class="form-input resize-y @error('message') form-error @enderror">{{ old('message') }}</textarea>
        @error('message')<p class="error-text">{{ $message }}</p>@enderror
      </div>
      <div class="sm:col-span-2 text-center pt-2">
        <button type="submit" class="btn-send">SEND <i class="fa-solid fa-paper-plane ml-2"></i></button>
      </div>
    </form>
  </div>
</section>
@endsection
