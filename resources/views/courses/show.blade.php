<x-app-layout>
<x-slot name="header"><div><p class="text-sm font-semibold text-indigo-600">{{ $course->level }} Learning Path</p><h2 class="text-2xl font-black text-slate-900">{{ $course->title }}</h2></div></x-slot>
<div class="min-h-screen bg-slate-50 py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <section class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-slate-950 via-indigo-950 to-violet-700 p-8 text-white shadow-xl">
        <div class="grid gap-8 lg:grid-cols-[1fr_340px] lg:items-center">
            <div><span class="rounded-full bg-white/10 px-3 py-1 text-xs font-black">{{ $course->level }} COMPLETE COURSE</span><h1 class="mt-4 text-4xl font-black">{{ $course->title }}</h1><p class="mt-3 max-w-3xl text-indigo-100">{{ $course->description }}</p>
                <div class="mt-5 flex flex-wrap gap-3 text-sm font-bold text-indigo-100"><span>📚 {{ $totalLessons }} lessons</span><span>📝 lesson exams</span><span>🎧 integrated listening</span><span>🏆 final certificate</span></div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/10 p-6 backdrop-blur"><p class="text-xs font-bold uppercase tracking-wider text-indigo-200">{{ $enrollment?'Your progress':'Course price' }}</p>@if($enrollment)<p class="mt-2 text-4xl font-black">{{ $progressPercent }}%</p><div class="mt-3 h-2 overflow-hidden rounded-full bg-white/10"><div class="h-full bg-pink-400" style="width:{{ $progressPercent }}%"></div></div><form method="POST" action="{{ route('courses.activate',$course) }}" class="mt-4">@csrf<button class="w-full rounded-xl bg-white py-3 font-black text-slate-950">Make Active Course</button></form>@else<p class="mt-2 text-4xl font-black">{{ $displayPrice }}</p>@auth<form method="POST" action="{{ route('courses.enroll',$course) }}" class="mt-4">@csrf<button class="w-full rounded-xl bg-white py-3 font-black text-slate-950">{{ $course->price_jpy>0?'Enroll & Pay':'Start Free' }}</button></form>@else<a href="{{ route('register') }}" class="mt-4 block rounded-xl bg-white py-3 text-center font-black text-slate-950">Create account to start</a>@endauth @endif</div>
        </div>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_300px]">
        <div class="space-y-5">
@if($enrollment) @include('materials.links',['materials'=>$materials]) @endif
            @php $globalPreviousComplete=true; @endphp
            @foreach($course->sections as $section)
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div class="mb-4 flex items-center gap-3"><span class="text-2xl">{{ $section->icon ?: '📘' }}</span><div><h2 class="text-xl font-black">{{ $section->name }}</h2><p class="text-sm text-slate-400">Structured lessons with integrated skills</p></div></div>
                    @foreach($section->modules as $module)
                        <div class="mb-4 rounded-2xl bg-slate-50 p-4"><h3 class="font-black text-slate-800">{{ $module->title }}</h3><p class="mb-3 text-sm text-slate-500">{{ $module->description }}</p>
                            <div class="space-y-2">
                            @foreach($module->lessons as $lesson)
                                @php $done=in_array($lesson->id,$completedIds); $open=$enrollment && $globalPreviousComplete; @endphp
                                <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3"><span class="grid h-9 w-9 place-items-center rounded-xl {{ $done?'bg-emerald-100 text-emerald-700':'bg-indigo-50 text-indigo-700' }} font-black">{{ $done?'✓':$lesson->position }}</span><div class="min-w-0 flex-1"><p class="truncate font-bold">{{ $lesson->title }}</p><p class="text-xs text-slate-400">{{ $lesson->category }} · {{ $lesson->estimated_minutes }} min · exam required</p></div>@if($open)<a href="{{ route('lessons.show',$lesson) }}" class="rounded-lg bg-slate-950 px-3 py-2 text-xs font-black text-white">{{ $done?'Review':'Study' }}</a>@else<span class="text-xs font-bold text-slate-400">🔒 Locked</span>@endif</div>
                                @php if(!$done)$globalPreviousComplete=false; @endphp
                            @endforeach
                            </div>
                        </div>
                    @endforeach
                </section>
            @endforeach
        </div>
        <aside class="space-y-4"><div class="rounded-2xl bg-white p-5 shadow-sm"><h3 class="font-black">Completion rule</h3><p class="mt-2 text-sm text-slate-500">Study each lesson → pass its exam with at least 70% → unlock the next lesson.</p></div>@if($enrollment && $totalLessons>0 && $completedCount===$totalLessons)<a href="{{ route('final-exam.show',$course) }}" class="block rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 p-5 text-center font-black text-white shadow-lg">🎓 Take Final Exam →</a>@endif</aside>
    </div>
</div></div>
</x-app-layout>
