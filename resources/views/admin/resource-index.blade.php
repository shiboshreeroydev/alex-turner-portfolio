@extends('layouts.admin')
@section('title', $def['title'])
@section('heading', $def['title'])
@section('actions')
  <a href="{{ route('admin.resource.create', $resource) }}" class="btn-gradient !py-2.5 !px-5 text-sm"><i class="fa-solid fa-plus mr-1"></i> ADD {{ strtoupper($def['singular']) }}</a>
@endsection
@section('content')
<div class="bg-[#12121c] border border-white/10 rounded-3xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left min-w-[640px]">
      <thead>
        <tr class="border-b border-white/10 text-white/45 text-xs tracking-widest font-display">
          @foreach($def['list'] as $col)<th class="px-5 py-4 font-black">{{ strtoupper(str_replace('_', ' ', $col)) }}</th>@endforeach
          <th class="px-5 py-4 font-black text-right">ACTIONS</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
          <tr class="border-b hover:bg-white/5 transition" style="border-color:rgba(255,255,255,.06)">
            @foreach($def['list'] as $col)
              <td class="px-5 py-3.5 font-semibold">
                @if(in_array($col, ['image', 'avatar', 'logo']))
                  @if($item->{$col})<img src="{{ \App\Support\Media::url($item->{$col}) }}" alt="" class="w-16 h-11 rounded-lg object-cover">@else<span class="text-white/35">—</span>@endif
                @elseif($col === 'is_active')
                  <span class="text-xs font-black px-2.5 py-1 rounded-full {{ $item->is_active ? 'bg-green-500/20 text-green-300' : 'bg-white/10 text-white/50' }}">{{ $item->is_active ? 'VISIBLE' : 'HIDDEN' }}</span>
                @elseif($col === 'rating')
                  <span class="text-amber-400">@for($i = 1; $i <= 5; $i++)<i class="fa-{{ $i <= $item->rating ? 'solid' : 'regular' }} fa-star text-xs"></i>@endfor</span>
                @else
                  {{ $item->{$col} ?? '—' }}
                @endif
              </td>
            @endforeach
            <td class="px-5 py-3.5">
              <div class="flex justify-end gap-2">
                <a href="{{ route('admin.resource.edit', [$resource, $item->id]) }}" class="w-9 h-9 rounded-lg bg-white/8 border border-white/12 flex items-center justify-center hover:bg-violet-600 transition" style="background:rgba(255,255,255,.07)" aria-label="Edit"><i class="fa-solid fa-pen text-sm"></i></a>
                <form method="POST" action="{{ route('admin.resource.destroy', [$resource, $item->id]) }}" data-confirm="Delete this {{ strtolower($def['singular']) }} permanently?">
                  @csrf @method('DELETE')
                  <button class="w-9 h-9 rounded-lg border border-red-500/40 text-red-300 flex items-center justify-center hover:bg-red-500 hover:text-white transition" aria-label="Delete"><i class="fa-solid fa-trash text-sm"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="{{ count($def['list']) + 1 }}" class="px-5 py-14 text-center text-white/45 font-semibold">
            Nothing here yet. <a class="text-pink-400 font-bold" href="{{ route('admin.resource.create', $resource) }}">Add the first {{ strtolower($def['singular']) }}</a>.
          </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
<div class="mt-5">{{ $items->links() }}</div>
@endsection
