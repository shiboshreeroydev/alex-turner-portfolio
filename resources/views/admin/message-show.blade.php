@extends('layouts.admin')
@section('title', 'Message from ' . $message->name)
@section('heading', 'Message Details')
@section('content')
<div class="bg-[#12121c] border border-white/10 rounded-3xl p-6 sm:p-8 max-w-3xl">
  <div class="flex items-center gap-4 mb-7">
    <span class="w-16 h-16 flex-none rounded-full flex items-center justify-center font-display font-black text-2xl" style="background:linear-gradient(135deg,#7c3aed,#ec4899)">{{ strtoupper(substr($message->name, 0, 1)) }}</span>
    <div>
      <h2 class="font-display font-black text-2xl">{{ $message->name }}</h2>
      <p class="text-white/50 font-semibold">{{ $message->created_at->format('d M Y, h:i A') }} · {{ $message->created_at->diffForHumans() }}</p>
    </div>
  </div>
  <dl class="grid sm:grid-cols-2 gap-5 mb-7">
    <div class="bg-white/5 rounded-2xl p-4"><dt class="text-white/40 text-xs font-black tracking-widest mb-1">EMAIL</dt>
      <dd class="font-bold break-all"><a class="text-pink-400 hover:text-pink-300" href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd></div>
    <div class="bg-white/5 rounded-2xl p-4"><dt class="text-white/40 text-xs font-black tracking-widest mb-1">PHONE</dt>
      <dd class="font-bold">{{ $message->phone ?: '—' }}</dd></div>
  </dl>
  <h3 class="font-display font-black tracking-widest text-sm text-white/45 mb-3">MESSAGE</h3>
  <p class="text-white/85 text-lg leading-relaxed whitespace-pre-line bg-white/5 rounded-2xl p-6">{{ $message->message }}</p>
  <div class="flex flex-wrap gap-3 mt-8">
    <a href="mailto:{{ $message->email }}?subject={{ urlencode('Re: Your message to Alex Turner') }}" class="btn-gradient !py-3 text-sm"><i class="fa-solid fa-reply mr-2"></i>REPLY BY EMAIL</a>
    <a href="{{ route('admin.messages.index') }}" class="btn-outline-light !py-3 text-sm">BACK TO INBOX</a>
    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Delete this message permanently?">
      @csrf @method('DELETE')
      <button class="btn-outline-light !py-3 text-sm !border-red-500/50 text-red-300 hover:!bg-red-500 hover:text-white">DELETE</button>
    </form>
  </div>
</div>
@endsection
