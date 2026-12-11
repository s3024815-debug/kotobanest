<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PlacementAttempt;
use App\Models\PlacementQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlacementTestController extends Controller
{
    public function index(): View
    {
        $levels=['N5','N4','N3','N2','N1'];
        $lastIds = auth()->check()
            ? (PlacementAttempt::where('user_id', auth()->id())->latest()->value('question_ids') ?? [])
            : (session('last_placement_question_ids', []) ?? []);
        $lastIds = is_array($lastIds) ? $lastIds : [];

        $questions=collect();
        foreach($levels as $level){
            $query = PlacementQuestion::where('level',$level)->where('is_active',true);
            $fresh = (clone $query)->whereNotIn('id',$lastIds)->inRandomOrder()->limit(4)->get();
            if ($fresh->count() < 4) {
                $fresh = $query->inRandomOrder()->limit(4)->get();
            }
            $questions=$questions->merge($fresh);
        }
        if($questions->count()<10){
            $questions=PlacementQuestion::where('is_active',true)->inRandomOrder()->limit(20)->get();
        }
        abort_if($questions->isEmpty(),404,'Placement question bank is empty. Run php artisan kotobanest:upgrade.');
        session(['placement_question_ids'=>$questions->pluck('id')->all(), 'last_placement_question_ids'=>$questions->pluck('id')->all()]);
        return view('placement-test.index',compact('questions'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $ids=session('placement_question_ids',[]);
        $questions=PlacementQuestion::whereIn('id',$ids)->get();
        abort_if($questions->isEmpty(),422,'Test session expired. Please start again.');
        $answers=[];$score=0;$max=0;$byLevel=[];
        foreach($questions as $q){
            $given=strtoupper((string)$request->input('q'.$q->id));$answers[$q->id]=$given;$max+=$q->weight;
            $byLevel[$q->level]??=['score'=>0,'max'=>0];$byLevel[$q->level]['max']+=$q->weight;
            if($given===strtoupper($q->correct_choice)){$score+=$q->weight;$byLevel[$q->level]['score']+=$q->weight;}
        }
        $percentage=$max?(int)round($score/$max*100):0;
        $estimated='N5';
        $thresholds=['N5'=>65,'N4'=>60,'N3'=>58,'N2'=>55,'N1'=>52];
        foreach(['N5','N4','N3','N2','N1'] as $level){
            $part=$byLevel[$level]??null;if(!$part||!$part['max'])break;
            $pct=(int)round($part['score']/$part['max']*100);
            if($pct >= $thresholds[$level]) $estimated=$level; else break;
        }
        $attempt=PlacementAttempt::create(['user_id'=>auth()->id(),'score'=>$score,'max_score'=>$max,'percentage'=>$percentage,'estimated_level'=>$estimated,'question_ids'=>$ids,'answers'=>$answers]);
        if(auth()->check()) auth()->user()->update(['placement_test_completed_at'=>now(),'placement_test_result'=>$estimated,'current_jlpt'=>$estimated]);
        return redirect()->route('placement-test.result',['attempt'=>$attempt->id]);
    }

    public function result(Request $request): View
    {
        $attempt=PlacementAttempt::findOrFail((int)$request->query('attempt'));
        if($attempt->user_id && auth()->check()) abort_unless($attempt->user_id===auth()->id(),403);
        $course=Course::where('level',$attempt->estimated_level)->where('is_published',true)->first();
        return view('placement-test.result',['estimatedLevel'=>$attempt->estimated_level,'recommendedLevel'=>$attempt->estimated_level,'course'=>$course,'score'=>$attempt->score,'max'=>$attempt->max_score,'percent'=>$attempt->percentage]);
    }

    public function skip(): RedirectResponse
    {
        if(auth()->check())auth()->user()->update(['placement_test_completed_at'=>now()]);
        return redirect()->route(auth()->check()?'dashboard':'courses.index');
    }
}
