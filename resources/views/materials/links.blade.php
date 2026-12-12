@if($materials->isNotEmpty())
<section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h3 class="text-lg font-black">Study materials</h3><div class="mt-3 grid gap-3">
@foreach($materials as $material)
@php $type=$material->media_type ?? 'pdf'; $url=route('materials.download',$material); @endphp
<div class="rounded-xl border border-slate-200 p-3"><div class="flex items-center justify-between gap-3"><span class="font-semibold">{{ $material->title }}</span><a class="text-sm font-bold text-indigo-700" href="{{ route('materials.download',['material'=>$material,'download'=>1]) }}">{{ strtoupper($type) }} ↓</a></div>
@if(in_array($type,['jpg','png','webp'],true))<img class="mt-3 max-w-full rounded-lg" style="max-height:520px;object-fit:contain" src="{{ $url }}" loading="lazy" alt="{{ $material->title }}">
@elseif(in_array($type,['mp3','wav','ogg'],true))<audio class="mt-3 w-full" controls preload="none" src="{{ $url }}">Download the audio using the link above.</audio>@endif</div>
@endforeach</div></section>@endif
