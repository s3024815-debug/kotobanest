@extends('layouts.app-student')
@section('title',$lesson->title) @section('heading','Lesson')
@section('content')
@php
$percent=$siblings->count()? (int)round(($completedIds->count()/$siblings->count())*100):0;
$position=$siblings->search(fn($l)=>$l->id===$lesson->id);
$isComplete=$completedIds->contains($lesson->id);
@endphp
<div class="mx-auto max-w-7xl">
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><div><p class="text-sm font-bold text-indigo-600">{{ $course->title }} · Lesson {{ $position!==false?$position+1:'?' }} / {{ $siblings->count() }}</p><h1 class="text-3xl font-black">{{ $lesson->title }}</h1><p class="mt-1 text-sm text-slate-400">{{ $lesson->category }} · {{ $lesson->estimated_minutes }} min · {{ $lesson->xp_reward }} XP</p></div><div class="min-w-[220px]"><div class="flex justify-between text-xs font-bold text-slate-500"><span>Course progress</span><span>{{ $percent }}%</span></div><div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-200"><div class="h-full bg-indigo-600" style="width:{{ $percent }}%"></div></div></div></div>

<div class="grid gap-6 xl:grid-cols-[1fr_310px]">
<div class="space-y-6">
@include('materials.links',['materials'=>$materials])
@php $audioLink=\App\Support\LessonHtml::safeUrl($lesson->audio_url); $videoLink=\App\Support\LessonHtml::safeUrl($lesson->video_url); @endphp
@if($audioLink || $videoLink)<section class="rounded-2xl border border-slate-200 bg-white p-5"><h3 class="font-black">Lesson media links</h3><div class="mt-3 flex flex-wrap gap-3">@if($audioLink)<a class="rounded-xl bg-indigo-50 p-3 font-bold text-indigo-700" href="{{ $audioLink }}" target="_blank" rel="noopener noreferrer">Open audio ↗</a>@endif @if($videoLink)<a class="rounded-xl bg-indigo-50 p-3 font-bold text-indigo-700" href="{{ $videoLink }}" target="_blank" rel="noopener noreferrer">Watch video ↗</a>@endif</div></section>@endif
<article class="mx-auto min-h-[900px] max-w-[850px] rounded-[12px] border border-slate-200 bg-[#fffefa] p-7 shadow-[0_18px_60px_rgba(15,23,42,.12)] sm:p-12">
    <div class="border-b border-slate-200 pb-6"><div class="flex items-center justify-between gap-4"><span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-black text-indigo-700">{{ $lesson->level }} · {{ $lesson->category }}</span><span class="text-xs font-bold text-slate-400">KotobaNest Structured Lesson</span></div><h2 class="mt-5 text-4xl font-black tracking-tight text-slate-950">{{ $lesson->title }}</h2></div>

    @if($lesson->learning_objectives)<section class="mt-8 rounded-2xl bg-indigo-50 p-5"><h3 class="font-black text-indigo-900">Learning objectives</h3><div class="mt-2 whitespace-pre-line text-sm leading-7 text-indigo-900/80">{{ $lesson->learning_objectives }}</div></section>@endif

    <section class="prose prose-slate mt-8 max-w-none leading-8">@include('lessons.partials.content',['lesson'=>$lesson])</section>

    @if($lesson->vocabularies->count())<section class="mt-10"><h3 class="text-xl font-black">Vocabulary in this lesson</h3><div class="mt-4 overflow-x-auto"><table class="w-full text-left text-sm"><thead><tr class="border-b text-slate-400"><th class="py-2">Japanese</th><th>Reading</th><th>Meaning</th><th>Example</th></tr></thead><tbody>@foreach($lesson->vocabularies as $v)<tr class="border-b border-slate-100"><td class="py-3 text-lg font-black">{{ $v->word }}</td><td class="text-indigo-600">{{ $v->furigana }}</td><td>{{ $v->meaning_en }}</td><td class="text-slate-500">{{ $v->example }}</td></tr>@endforeach</tbody></table></div></section>@endif

    @if($lesson->kanjis->count())<section class="mt-10"><h3 class="text-xl font-black">Kanji focus</h3><div class="mt-4 grid gap-3 sm:grid-cols-2">@foreach($lesson->kanjis as $k)<div class="rounded-2xl border border-slate-200 p-4"><div class="flex gap-4"><span class="text-4xl font-black">{{ $k->character }}</span><div><p class="font-black">{{ $k->meaning }}</p><p class="text-xs text-slate-500">On: {{ $k->onyomi }} · Kun: {{ $k->kunyomi }}</p></div></div></div>@endforeach</div></section>@endif

    @if($lesson->lesson_summary)<section class="mt-10 rounded-2xl border-l-4 border-emerald-500 bg-emerald-50 p-5"><h3 class="font-black text-emerald-900">Lesson summary</h3><p class="mt-2 leading-7 text-emerald-900/80">{{ $lesson->lesson_summary }}</p></section>@endif
    @if($lesson->assignment_prompt)<section class="mt-6 rounded-2xl border-l-4 border-amber-500 bg-amber-50 p-5"><h3 class="font-black text-amber-900">Lesson assignment</h3><p class="mt-2 leading-7 text-amber-900/80">{{ $lesson->assignment_prompt }}</p></section>@endif
</article>

<div class="mx-auto flex max-w-[850px] flex-wrap items-center justify-between gap-3">
@if($prevLesson)<a href="{{ route('lessons.show',$prevLesson) }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 font-black">← Previous</a>@else<span></span>@endif
<div class="flex gap-2">@if(!$isComplete)<a href="{{ route('lesson-exam.show',$lesson) }}" class="rounded-xl bg-amber-500 px-5 py-3 font-black text-white">Take Lesson Exam →</a>@elseif($nextLesson)<a href="{{ route('lessons.show',$nextLesson) }}" class="rounded-xl bg-indigo-600 px-5 py-3 font-black text-white">Next Lesson →</a>@endif</div>
</div>
</div>

<aside class="space-y-4"><div class="rounded-2xl bg-white p-5 shadow-sm"><h3 class="font-black">Exam status</h3>@if($bestAttempt)<p class="mt-2 text-3xl font-black {{ $bestAttempt->passed?'text-emerald-600':'text-rose-600' }}">{{ $bestAttempt->percentage }}%</p><p class="text-sm text-slate-500">{{ $bestAttempt->passed?'Passed · next lesson unlocked':'Retry required' }}</p>@else<p class="mt-2 text-sm text-slate-500">Not attempted yet. Pass {{ $lesson->pass_percent }}% to complete this lesson.</p>@endif<a href="{{ route('lesson-exam.show',$lesson) }}" class="mt-4 block rounded-xl bg-slate-950 py-2.5 text-center text-sm font-black text-white">{{ $bestAttempt?'Retake exam':'Start exam' }}</a></div>
<div class="rounded-2xl bg-white p-5 shadow-sm"><h3 class="font-black">Course lessons</h3><div class="mt-3 max-h-[520px] space-y-1 overflow-y-auto">@foreach($siblings as $i=>$sib)@php $done=$completedIds->contains($sib->id);$available=$i===0 || $completedIds->contains($siblings->get($i-1)?->id); @endphp@if($available)<a href="{{ route('lessons.show',$sib) }}" class="flex gap-2 rounded-lg px-2 py-2 text-sm {{ $sib->id===$lesson->id?'bg-indigo-50 font-bold text-indigo-700':'text-slate-600 hover:bg-slate-50' }}"><span>{{ $done?'✅':$i+1 }}</span><span class="truncate">{{ $sib->title }}</span></a>@else<div class="flex gap-2 rounded-lg px-2 py-2 text-sm text-slate-300"><span>🔒</span><span class="truncate">{{ $sib->title }}</span></div>@endif @endforeach</div></div>
</aside>
</div></div>
@if($lesson->category==='Reading')<script>function readingLesson(){return{furiganaOn:false,detail:null,detailLoading:false,async handleClick(event){const el=event.target.closest('.kb-ruby-word');if(!el)return;this.detail={};this.detailLoading=true;try{const res=await fetch(`{{ route('dictionary.word') }}?word=${encodeURIComponent(el.dataset.word)}`);this.detail=await res.json()}catch(e){this.detail={word:el.dataset.word,meaning_en:'Could not load details.'}}finally{this.detailLoading=false}}}}</script>@endif
@endsection
