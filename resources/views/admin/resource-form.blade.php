@extends('layouts.admin')
@section('title', ($item ? 'Edit ' : 'Add ') . $def['singular'])
@section('heading', ($item ? 'Edit ' : 'Add ') . $def['singular'])
@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $item ? route('admin.resource.update', [$resource, $item->id]) : route('admin.resource.store', $resource) }}"
      class="bg-[#12121c] border border-white/10 rounded-3xl p-6 sm:p-8 grid sm:grid-cols-2 gap-6">
  @csrf
  @if($item) @method('PUT') @endif
  @foreach($def['fields'] as $field => $cfg)
    <div class="{{ in_array($cfg['type'], ['textarea', 'image']) ? 'sm:col-span-2' : '' }}">
      <label for="f-{{ $field }}" class="admin-label">{{ $cfg['label'] }}</label>
      @if($cfg['type'] === 'textarea')
        <textarea id="f-{{ $field }}" name="{{ $field }}" rows="4" class="admin-input">{{ old($field, $item->{$field} ?? '') }}</textarea>
      @elseif($cfg['type'] === 'checkbox')
        <label class="flex items-center gap-3 bg-[#17171f] border border-white/10 rounded-xl px-4 py-3 cursor-pointer font-semibold">
          <input id="f-{{ $field }}" type="checkbox" name="{{ $field }}" value="1"
                 @checked(old($field, $item->{$field} ?? true)) class="w-5 h-5 accent-pink-500">
          {{ $cfg['label'] }}
        </label>
      @elseif($cfg['type'] === 'image')
        <div class="flex flex-wrap items-center gap-5">
          <img id="preview-{{ $field }}" src="{{ $item && $item->{$field} ? \App\Support\Media::url($item->{$field}) : '' }}"
               alt="Current image" class="w-36 h-24 rounded-2xl object-cover border border-white/15 {{ $item && $item->{$field} ? '' : 'hidden' }}">
          <div class="flex-1 min-w-[220px]">
            <input id="f-{{ $field }}" type="file" name="{{ $field }}" accept="image/*" data-preview="preview-{{ $field }}" class="admin-input">
            <p class="text-white/40 text-sm mt-2 font-medium">JPG, PNG, GIF or WebP. Leave empty to keep the current image.</p>
          </div>
        </div>
      @else
        <input id="f-{{ $field }}" name="{{ $field }}" type="{{ $cfg['type'] === 'number' ? 'number' : ($cfg['type'] === 'url' ? 'url' : 'text') }}"
               value="{{ old($field, $item->{$field} ?? '') }}" class="admin-input">
      @endif
      @error($field)<p class="text-red-400 font-semibold text-sm mt-2">{{ $message }}</p>@enderror
    </div>
  @endforeach
  <div class="sm:col-span-2 flex flex-wrap gap-3 pt-2">
    <button type="submit" class="btn-gradient !py-3"><i class="fa-solid fa-floppy-disk mr-2"></i>{{ $item ? 'SAVE CHANGES' : 'CREATE' }}</button>
    <a href="{{ route('admin.resource.index', $resource) }}" class="btn-outline-light !py-3">CANCEL</a>
  </div>
</form>
@endsection
