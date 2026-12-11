@extends('layouts.app-student')
@section('title','Progress')
@section('heading','Progress Report')
@section('content')
<div class="space-y-6">
    <div class="rounded-3xl bg-slate-950 p-7 text-white">
        <p class="text-sm font-bold text-indigo-300">Learning analytics</p>
        <h1 class="mt-1 text-3xl font-black">Your complete progress report</h1>
        <p class="mt-2 text-slate-300">Every lesson exam, skill area and course milestone is tracked here.</p>
    </div>

    <div class="space-y-5">
        @forelse($reports as $r)
            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-indigo-600">{{ $r['course']->level }}</p>
                        <h2 class="text-2xl font-black">{{ $r['course']->title }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $r['completed'] }} of {{ $r['total'] }} lessons completed · {{ $r['exam_attempts'] }} lesson exam attempts</p>
                    </div>
                    <div class="text-left sm:text-right"><div class="text-4xl font-black">{{ $r['percent'] }}%</div><div class="text-xs font-bold text-slate-400">COURSE PROGRESS</div></div>
                </div>

                <div class="mt-5 h-3 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-indigo-600 to-fuchsia-500" style="width:{{ $r['percent'] }}%"></div></div>

                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($r['categories'] as $name => $cat)
                        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex items-center justify-between gap-2"><b>{{ $name }}</b><span class="font-black text-indigo-600">{{ $cat['percent'] }}%</span></div>
                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200"><div class="h-full bg-indigo-600" style="width:{{ $cat['percent'] }}%"></div></div>
                            <p class="mt-2 text-xs text-slate-400">{{ $cat['completed'] }}/{{ $cat['total'] }} lessons</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
                    <div class="rounded-xl bg-indigo-50 p-3"><b class="text-lg">{{ $r['average_exam'] }}%</b><br><span class="text-slate-500">Average exam</span></div>
                    <div class="rounded-xl bg-emerald-50 p-3"><b class="text-lg">{{ $r['vocabulary'] }}</b><br><span class="text-slate-500">Course vocabulary</span></div>
                    <div class="rounded-xl bg-amber-50 p-3"><b class="text-lg">{{ $r['kanji'] }}</b><br><span class="text-slate-500">Course kanji</span></div>
                    <div class="rounded-xl bg-fuchsia-50 p-3"><b class="text-lg">{{ $r['completed_at'] ? 'Complete' : 'In progress' }}</b><br><span class="text-slate-500">Course status</span></div>
                </div>
            </section>
        @empty
            <div class="rounded-2xl bg-white p-6">Enroll in a course to start tracking progress.</div>
        @endforelse
    </div>

    <div class="rounded-3xl bg-white p-6 shadow-sm">
        <div class="flex items-end justify-between"><div><p class="text-xs font-black uppercase tracking-widest text-indigo-600">Exam history</p><h2 class="text-xl font-black">Recent results</h2></div><span class="text-sm text-slate-400">Latest 30 attempts</span></div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead><tr class="border-b text-slate-400"><th class="py-2">Exam</th><th>Type</th><th>Score</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($recentAttempts as $a)
                        <tr class="border-b border-slate-100">
                            <td class="py-3 font-bold">{{ $a->lesson?->title ?: $a->course?->title ?: 'Practice Quiz' }}</td>
                            <td class="text-slate-500">{{ ucfirst($a->type) }}</td>
                            <td class="font-black">{{ $a->percentage }}%</td>
                            <td><span class="font-bold {{ $a->passed?'text-emerald-600':'text-rose-600' }}">{{ $a->passed?'Passed':'Retry' }}</span></td>
                            <td class="text-slate-400">{{ $a->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-slate-400">No exam attempts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
