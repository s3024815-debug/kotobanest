<section class="kb-card kb-pad" style="margin:18px 0">
<h3 class="text-lg font-black">Study materials</h3><p class="my-2 text-sm text-slate-500">Upload original or licensed PDFs. Only authorized enrolled learners can download these files.</p>
<form method="POST" action="{{ $uploadRoute }}" enctype="multipart/form-data" class="grid gap-3">@csrf
<label class="font-bold text-sm">Material title<input class="kb-input mt-1 w-full" name="title" maxlength="160" required value="{{ old('title') }}"></label>
<label class="font-bold text-sm">PDF file (up to 10 MB, subject to server limits)<input class="block w-full mt-1" type="file" name="pdf" accept="application/pdf,.pdf" required></label>
<x-input-error :messages="$errors->get('pdf')"/><x-input-error :messages="$errors->get('title')"/>
<button class="kb-btn kb-primary">Upload PDF</button></form>
@if(isset($lesson))
<div class="mt-6 grid gap-4 sm:grid-cols-2">
@foreach(['image'=>['Image','image/jpeg,image/png,image/webp','JPG, PNG or WebP · up to 5 MB'],'audio'=>['Audio','audio/mpeg,audio/wav,audio/ogg','MP3, WAV or OGG · up to 15 MB']] as $kind=>$options)
<form method="POST" action="{{ $uploadRoute }}" enctype="multipart/form-data" class="grid gap-2 rounded-xl border border-slate-200 p-4">@csrf
<input type="hidden" name="media_kind" value="{{ $kind }}"><h4 class="font-black">Upload {{ $options[0] }}</h4><p class="text-xs text-slate-500">{{ $options[2] }} · subject to server limits</p><label class="text-sm font-bold">Title<input class="kb-input" name="title" maxlength="160" required></label><input class="block w-full" type="file" name="media" accept="{{ $options[1] }}" required><button class="kb-btn kb-primary">Upload {{ $options[0] }}</button></form>
@endforeach
</div><x-input-error :messages="$errors->get('media')"/>
@endif
<div class="mt-5 grid gap-3">@forelse($materials as $material)
<div class="flex flex-wrap gap-3 items-center justify-between border rounded-xl p-3"><a class="font-bold text-indigo-700" href="{{ route('materials.download',$material) }}">{{ $material->title }} · {{ strtoupper($material->media_type ?? 'pdf') }}</a><form method="POST" action="{{ route('admin.materials.destroy',$material) }}" onsubmit="return confirm('Remove this material?')">@csrf @method('DELETE')<button class="kb-btn kb-danger">Remove</button></form></div>
@empty<p class="text-sm text-slate-500">No PDF materials yet.</p>@endforelse</div></section>
