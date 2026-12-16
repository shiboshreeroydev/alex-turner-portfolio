@extends('layouts.admin')
@section('title', 'Site Settings')
@section('heading', 'Site Settings')
@section('content')
<p class="text-white/55 font-semibold mb-6">Every headline, paragraph, email, phone and social link on the homepage is edited here — no code needed.</p>
<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
  @csrf @method('PUT')
  @foreach($settings as $group => $groupSettings)
    <section class="bg-[#12121c] border border-white/10 rounded-3xl p-6 sm:p-8">
      <h2 class="font-display font-black text-xl tracking-wide mb-6 uppercase">{{ $group }}</h2>
      <div class="grid sm:grid-cols-2 gap-6">
        @foreach($groupSettings as $setting)
          <div class="{{ strlen($setting->value ?? '') > 90 ? 'sm:col-span-2' : '' }}">
            <label for="set-{{ $setting->key }}" class="admin-label">{{ $setting->label ?: $setting->key }}</label>
            @if(strlen($setting->value ?? '') > 90)
              <textarea id="set-{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3" class="admin-input">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
            @else
              <input id="set-{{ $setting->key }}" name="settings[{{ $setting->key }}]" type="text" value="{{ old('settings.' . $setting->key, $setting->value) }}" class="admin-input">
            @endif
          </div>
        @endforeach
      </div>
    </section>
  @endforeach
  <button type="submit" class="btn-gradient !py-3.5"><i class="fa-solid fa-floppy-disk mr-2"></i>SAVE ALL SETTINGS</button>
</form>
@endsection
