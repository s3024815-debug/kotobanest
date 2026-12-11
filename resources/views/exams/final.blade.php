@extends('layouts.app-student')
@section('title','Final Exam') @section('heading','Final Exam')
@section('content')
<div class="mx-auto max-w-3xl"><div class="rounded-3xl bg-gradient-to-r from-amber-400 to-orange-500 p-7 text-white"><p class="text-xs font-black uppercase tracking-[.2em]">Course completion exam</p><h1 class="mt-2 text-3xl font-black">{{ $course->title }}</h1><p class="mt-2">Pass {{ $course->final_exam_pass_percent }}% to receive your downloadable certificate.</p></div>
<form method="POST" action="{{ route('final-exam.submit',$course) }}" class="mt-6 space-y-4">@csrf @foreach($questions as $i=>$q)<div class="rounded-2xl bg-white p-6 shadow-sm"><p class="font-black">{{ $i+1 }}. {{ $q->question }}</p><div class="mt-3 grid gap-2">@foreach(['A'=>$q->choice_a,'B'=>$q->choice_b,'C'=>$q->choice_c,'D'=>$q->choice_d] as $letter=>$option)@if($option)<label class="rounded-xl border p-3"><input type="radio" name="q{{ $q->id }}" value="{{ $letter }}" required> <b>{{ $letter }}.</b> {{ $option }}</label>@endif @endforeach</div></div>@endforeach<button class="w-full rounded-2xl bg-slate-950 py-4 font-black text-white">Finish Final Exam</button></form></div>
@endsection
