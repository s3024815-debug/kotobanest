<x-app-layout>
    <x-slot name="header"><div><p class="text-sm font-semibold text-indigo-600">KotobaNest Learning Paths</p><h2 class="text-2xl font-black text-slate-900">Choose your Japanese course</h2></div></x-slot>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="relative overflow-hidden rounded-[2rem] bg-slate-950 p-8 text-white shadow-2xl sm:p-10">
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
                <div class="relative max-w-3xl">
                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-black uppercase tracking-[.2em]">N5 → N1 structured learning</span>
                    <h1 class="mt-4 text-4xl font-black sm:text-5xl">One course. One clear path. Real progress.</h1>
                    <p class="mt-4 max-w-2xl text-slate-300">Each course combines vocabulary, kanji, grammar, reading, listening, lesson exams and a final certificate. Your study screens show only the course you are actively learning.</p>
                </div>
            </section>

            <div class="mt-7 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-semibold text-slate-500">Prices are shown in your preferred currency. You can change it any time.</p>
                <form method="GET"><select name="currency" onchange="this.form.submit()" class="rounded-xl border-slate-200 text-sm font-bold"><option {{ $currency==='JPY'?'selected':'' }}>JPY</option><option {{ $currency==='USD'?'selected':'' }}>USD</option><option {{ $currency==='EUR'?'selected':'' }}>EUR</option><option {{ $currency==='GBP'?'selected':'' }}>GBP</option><option {{ $currency==='BDT'?'selected':'' }}>BDT</option><option {{ $currency==='INR'?'selected':'' }}>INR</option></select></form>
            </div>

            <div class="mt-7 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($courses as $course)
                    @php $lessonCount=$course->sections->flatMap->modules->flatMap->lessons->count(); $enrolled=in_array($course->id,$enrolledIds,true); @endphp
                    <article class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative min-h-48 overflow-hidden kb-level-art kb-level-art-{{ strtolower($course->level) }} p-6 text-white">
                            <span class="kb-level-glyph" aria-hidden="true">{{ ['N5'=>'始','N4'=>'学','N3'=>'進','N2'=>'実','N1'=>'極'][$course->level] ?? '日' }}</span>
                            <div class="absolute -right-12 -top-10 h-44 w-44 rounded-full bg-pink-400/25 blur-2xl"></div>
                            <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-black">{{ $course->level }} · {{ $enrolled ? 'ENROLLED' : 'PREMIUM' }}</span>
                            <h2 class="mt-5 text-2xl font-black">{{ $course->title }}</h2>
                            <p class="mt-2 text-sm text-indigo-100">{{ $course->short_description ?: Str::limit($course->description,90) }}</p>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-3 gap-2 text-center text-xs font-bold text-slate-500">
                                <div class="rounded-xl bg-slate-50 p-3"><b class="block text-lg text-slate-900">{{ $lessonCount }}</b>Lessons</div>
                                <div class="rounded-xl bg-slate-50 p-3"><b class="block text-lg text-slate-900">70%</b>Pass</div>
                                <div class="rounded-xl bg-slate-50 p-3"><b class="block text-lg text-slate-900">PDF</b>Certificate</div>
                            </div>
                            <div class="mt-5 flex items-end justify-between gap-3">
                                <div><p class="text-xs font-bold uppercase tracking-wider text-slate-400">Course price</p><p class="text-2xl font-black text-slate-900">{{ \App\Services\LocalizedPrice::display($course,$currency) }}</p></div>
                                <a href="{{ route('courses.show',$course) }}" class="rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-indigo-600">{{ $enrolled?'Continue':'View course' }} →</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
