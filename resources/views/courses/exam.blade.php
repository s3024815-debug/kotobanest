<x-app-layout>
<x-slot name="header"><div><p class="text-xs font-black uppercase tracking-[.2em] text-rose-600">Final Course Exam</p><h2 class="text-2xl font-black text-slate-900">{{ $course->title }}</h2></div></x-slot>
<div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-4xl px-4 sm:px-6">
    <div class="mb-6 rounded-3xl bg-slate-900 p-7 text-white"><h1 class="text-3xl font-black">Final Exam</h1><p class="mt-2 text-slate-300">Pass mark: 70%. Complete the exam without leaving the page. You can retake it if needed.</p><p class="mt-3 text-sm font-bold text-indigo-300">{{ $questions->count() }} questions · {{ $course->level }}</p></div>
    <form method="POST" action="{{ route('courses.exam.submit',$course) }}" class="space-y-5">@csrf
        @foreach($questions as $q)
            <input type="hidden" name="questions[]" value="{{ $q->id }}">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-xs font-black uppercase text-indigo-500">Question {{ $loop->iteration }}</p><h3 class="mt-2 text-lg font-black text-slate-900">{{ $q->question }}</h3><div class="mt-4 grid gap-2">
                @foreach(['A'=>$q->choice_a,'B'=>$q->choice_b,'C'=>$q->choice_c,'D'=>$q->choice_d] as $key=>$choice)
                    @if($choice)<label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-indigo-300 hover:bg-indigo-50"><input required type="radio" name="answers[{{ $q->id }}]" value="{{ $key }}"><span class="font-bold text-slate-700">{{ $key }}.</span><span>{{ $choice }}</span></label>@endif
                @endforeach
            </div></section>
        @endforeach
        <button class="w-full rounded-2xl bg-rose-600 px-6 py-4 text-lg font-black text-white shadow-lg">Submit Final Exam</button>
    </form>
</div></div>
</x-app-layout>
