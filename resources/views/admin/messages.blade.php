@extends('layouts.admin')
@section('title', 'Messages')
@section('heading', 'Contact Messages')
@section('content')
<p class="text-white/55 font-semibold mb-6">{{ $unread }} unread message{{ $unread === 1 ? '' : 's' }} from the website contact form.</p>
<div class="bg-[#12121c] border border-white/10 rounded-3xl overflow-hidden">
  @forelse($messages as $m)
    <div class="flex flex-wrap items-center gap-4 px-6 py-5 border-b hover:bg-white/5 transition" style="border-color:rgba(255,255,255,.06)">
      <span class="w-12 h-12 flex-none rounded-full flex items-center justify-center font-display font-black text-lg" style="background:linear-gradient(135deg,#7c3aed,#ec4899)">{{ strtoupper(substr($m->name, 0, 1)) }}</span>
      <div class="flex-1 min-w-[220px]">
        <p class="font-bold flex items-center gap-2">{{ $m->name }}
          @unless($m->is_read)<span class="bg-pink-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">NEW</span>@endunless
        </p>
        <p class="text-white/45 text-sm font-medium">{{ $m->email }} @if($m->phone)· {{ $m->phone }}@endif · {{ $m->created_at->format('d M Y, h:i A') }}</p>
        <p class="text-white/65 mt-1 line-clamp-2">{{ $m->message }}</p>
      </div>
      <div class="flex gap-2">
        <a href="{{ route('admin.messages.show', $m) }}" class="btn-outline-light !py-2 !px-4 text-xs">VIEW</a>
        @unless($m->is_read)
          <form method="POST" action="{{ route('admin.messages.read', $m) }}">@csrf
            <button class="btn-outline-light !py-2 !px-4 text-xs" title="Mark as read"><i class="fa-solid fa-check"></i></button>
          </form>
        @endunless
        <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="Delete this message permanently?">
          @csrf @method('DELETE')
          <button class="w-10 h-10 rounded-full border border-red-500/40 text-red-300 hover:bg-red-500 hover:text-white transition" aria-label="Delete message"><i class="fa-solid fa-trash text-sm"></i></button>
        </form>
      </div>
    </div>
  @empty
    <p class="px-6 py-16 text-center text-white/45 font-semibold">No messages yet. When a visitor sends the contact form, it will land here.</p>
  @endforelse
</div>
<div class="mt-5">{{ $messages->links() }}</div>
@endsection
