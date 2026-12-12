<?php
namespace App\Http\Controllers;
use App\Models\JapanArticle;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class JapanArticleController extends Controller {
    public function index() { return view('japan-life.index',['articles'=>JapanArticle::published()->latest('published_at')->paginate(12)]); }
    public function show(JapanArticle $article) {
        abort_unless($article->published_at && $article->published_at->lte(now()),404);
        return view('japan-life.show',compact('article'));
    }
    public function adminIndex() { return view('admin.japan-life.index',['articles'=>JapanArticle::latest()->paginate(20)]); }
    public function create() { return view('admin.japan-life.edit',['article'=>new JapanArticle]); }
    public function edit(JapanArticle $article) { return view('admin.japan-life.edit',compact('article')); }
    public function store(Request $request) { return $this->save($request,new JapanArticle); }
    public function update(Request $request, JapanArticle $article) { return $this->save($request,$article); }
    private function save(Request $request, JapanArticle $article) {
        $data=$request->validate(['title'=>['required','string','max:180'],'category'=>['required','in:Daily life,Travel,Study,Work,Culture,Food'],'body'=>['required','string','max:30000'],'video_url'=>['nullable','url:https','max:2048'],'published'=>['nullable','boolean']]);
        if (!empty($data['video_url'])) {
            $parts=parse_url($data['video_url']);
            if (!in_array(strtolower($parts['host']??''),['youtube.com','www.youtube.com','m.youtube.com','youtu.be','vimeo.com','www.vimeo.com'],true) || isset($parts['user']) || isset($parts['pass']) || (isset($parts['port']) && $parts['port']!==443)) {
                throw ValidationException::withMessages(['video_url'=>'Use an HTTPS YouTube or Vimeo link.']);
            }
        }
        $article->fill(['title'=>$data['title'],'category'=>$data['category'],'body'=>$data['body'],'video_url'=>$data['video_url']??null,'published_at'=>$request->boolean('published')?($article->published_at??now()):null])->save();
        return redirect()->route('admin.japan-life.edit',$article)->with('success','Article saved.');
    }
    public function destroy(JapanArticle $article) { $article->delete(); return redirect()->route('admin.japan-life.index')->with('success','Article removed.'); }
}
