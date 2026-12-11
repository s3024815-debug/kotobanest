<x-app-layout>
<x-slot name="header"><h2 class="text-2xl font-black text-slate-900">Exam Result</h2></x-slot>
<div class="min-h-screen bg-slate-50 py-12"><div class="mx-auto max-w-2xl px-4 text-center">
    <section class="rounded-3xl bg-white p-8 shadow-xl border border-slate-100">
        <div class="mx-auto grid h-24 w-24 place-items-center rounded-full text-4xl {{ $attempt->passed ? 'bg-emerald-100' : 'bg-rose-100' }}">{{ $attempt->passed ? '🏆' : '📚' }}</div>
        <p class="mt-5 text-xs font-black uppercase tracking-[.2em] {{ $attempt->passed ? 'text-emerald-600' : 'text-rose-600' }}">{{ $attempt->passed ? 'Passed' : 'Not passed yet' }}</p>
        <h1 class="mt-2 text-4xl font-black text-slate-900">{{ $attempt->percentage }}%</h1><p class="mt-2 text-slate-500">{{ $attempt->score }} correct out of {{ $attempt->total }} · Pass mark 70%</p>
        @if($attempt->passed && $certificate)
            <p class="mt-5 text-slate-700">Congratulations. You completed {{ $course->title }} and earned a verified KotobaNest certificate.</p>
            <a href="{{ route('certificates.show',$certificate) }}" class="mt-6 inline-block rounded-2xl bg-emerald-600 px-6 py-3 font-black text-white">View Certificate</a>
        @else
            <p class="mt-5 text-slate-700">Review your lessons and try again when you are ready.</p>
            <div class="mt-6 flex justify-center gap-3"><a href="{{ route('courses.show',$course) }}" class="rounded-xl border border-slate-200 px-5 py-3 font-black text-slate-700">Review Course</a><a href="{{ route('courses.exam',$course) }}" class="rounded-xl bg-rose-600 px-5 py-3 font-black text-white">Retake Exam</a></div>
        @endif
    </section>
</div></div>
</x-app-layout>
