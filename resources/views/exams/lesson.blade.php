@extends('layouts.app-student')
@section('title','Lesson Exam') @section('heading','Lesson Exam')
@section('content')
<div class="mx-auto max-w-3xl">
<div class="rounded-3xl bg-gradient-to-r from-indigo-600 to-violet-600 p-7 text-white"><p class="text-xs font-black uppercase tracking-[.2em]">{{ $lesson->level }} · {{ $lesson->category }}</p><h1 class="mt-2 text-3xl font-black">{{ $lesson->title }}</h1><p class="mt-2 text-indigo-100">Pass mark: {{ $lesson->pass_percent }}% · Questions are shuffled each time.</p>@if($bestAttempt)<p class="mt-3 text-sm">Best score: <b>{{ $bestAttempt->percentage }}%</b></p>@endif</div>
<form method="POST" action="{{ route('lesson-exam.submit',$lesson) }}" class="mt-6 space-y-4">@csrf
@foreach($questions as $i=>$q)<div class="rounded-2xl bg-white p-6 shadow-sm"><p class="font-black text-slate-900">{{ $i+1 }}. {{ $q->question }}</p><div class="mt-4 grid gap-2">@foreach(['A'=>$q->choice_a,'B'=>$q->choice_b,'C'=>$q->choice_c,'D'=>$q->choice_d] as $letter=>$option)@if($option)<label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 p-3 hover:border-indigo-300"><input type="radio" name="q{{ $q->id }}" value="{{ $letter }}" required><span><b>{{ $letter }}.</b> {{ $option }}</span></label>@endif @endforeach</div></div>@endforeach
<button class="w-full rounded-2xl bg-slate-950 py-4 font-black text-white hover:bg-indigo-600">Submit Lesson Exam</button></form>
</div>
@endsection
