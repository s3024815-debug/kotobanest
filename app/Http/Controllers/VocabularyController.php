<?php
namespace App\Http\Controllers;
use App\Models\Vocabulary;
use App\Services\LearningAccess;
use Illuminate\Http\Request;
class VocabularyController extends Controller {
 public function index(Request $request){
    if(!auth()->check()) return redirect()->route('login');
    $course=LearningAccess::activeCourse(auth()->user()); if(!$course) return redirect()->route('courses.index')->with('error','Choose a course first.');
    $query=Vocabulary::where('status','published')->where(function($q)use($course){$q->where('course_id',$course->id)->orWhere(function($x)use($course){$x->whereNull('course_id')->where('level',$course->level);});});
    if($request->filled('q')){$query->where(function($q)use($request){$q->where('word','like','%'.$request->q.'%')->orWhere('furigana','like','%'.$request->q.'%')->orWhere('meaning_en','like','%'.$request->q.'%')->orWhere('meaning_bn','like','%'.$request->q.'%');});}
    if($request->filled('category'))$query->where('category',$request->category);
    $vocabularies=$query->orderBy('lesson_id')->latest('id')->paginate(20)->withQueryString();
    return view('vocabulary.index',compact('vocabularies','course'));
 }
}
