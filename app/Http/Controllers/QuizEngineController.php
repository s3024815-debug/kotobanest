<?php
namespace App\Http\Controllers;
use App\Models\QuizQuestion;use App\Models\QuizAttempt;use App\Models\UserProgress;use App\Services\LearningAccess;use Illuminate\Http\Request;
class QuizEngineController extends Controller{
 public function index(){
  $course=auth()->check()?LearningAccess::activeCourse(auth()->user()):null;
  $query=QuizQuestion::where('status','published')->where('type','practice');
  if($course)$query->where(function($q)use($course){$q->where('course_id',$course->id)->orWhere(fn($x)=>$x->whereNull('course_id')->where('level',$course->level));});
  $questions=$query->inRandomOrder()->limit(10)->get();return view('quiz.engine',compact('questions','course'));
 }
 public function submit(Request $request){$ids=$request->input('questions',[]);$answers=$request->input('answers',[]);$questions=QuizQuestion::whereIn('id',$ids)->get();$score=0;$review=[];foreach($questions as $q){$ans=$answers[$q->id]??'';$ok=strtoupper($ans)===strtoupper($q->correct_choice);if($ok)$score++;$review[]=['question'=>$q->question,'answer'=>$ans,'correct'=>$q->correct_choice,'ok'=>$ok,'explanation'=>$q->explanation];}$total=$questions->count();$pct=$total?(int)round($score/$total*100):0;$xp=$score*10;if(auth()->check()){QuizAttempt::create(['user_id'=>auth()->id(),'course_id'=>LearningAccess::activeCourse(auth()->user())?->id,'type'=>'practice','score'=>$score,'total'=>$total,'percentage'=>$pct,'passed'=>$pct>=70,'xp_earned'=>$xp,'answers'=>$answers]);$p=UserProgress::firstOrCreate(['user_id'=>auth()->id()]);$p->xp += $xp;$p->last_active_date=now()->toDateString();$p->save();}return view('quiz.result',compact('score','xp','review','questions'));}
}
