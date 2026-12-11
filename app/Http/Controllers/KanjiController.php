<?php
namespace App\Http\Controllers;
use App\Models\Kanji; use App\Services\LearningAccess; use Illuminate\Http\Request;
class KanjiController extends Controller {
 public function index(Request $request){
   if(!auth()->check()) return redirect()->route('login');
   $course=LearningAccess::activeCourse(auth()->user()); if(!$course) return redirect()->route('courses.index')->with('error','Choose a course first.');
   $query=Kanji::where('status','published')->where(function($q)use($course){$q->where('course_id',$course->id)->orWhere(function($x)use($course){$x->whereNull('course_id')->where('level',$course->level);});});
   if($request->filled('q')){$query->where(function($q)use($request){$q->where('character','like','%'.$request->q.'%')->orWhere('meaning','like','%'.$request->q.'%')->orWhere('onyomi','like','%'.$request->q.'%')->orWhere('kunyomi','like','%'.$request->q.'%')->orWhere('examples','like','%'.$request->q.'%');});}
   $kanjis=$query->orderBy('lesson_id')->latest('id')->paginate(20)->withQueryString(); return view('kanji.index',compact('kanjis','course'));
 }
 public function show(Kanji $kanji){abort_if($kanji->status!=='published',404); if(auth()->check()){ $course=LearningAccess::activeCourse(auth()->user()); abort_unless($course && ($kanji->course_id===$course->id || (!$kanji->course_id && $kanji->level===$course->level)),403); } return view('kanji.show',compact('kanji'));}
}
