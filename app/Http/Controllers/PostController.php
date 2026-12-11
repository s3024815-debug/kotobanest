<?php
namespace App\Http\Controllers;
use App\Models\Post; use App\Models\PostComment; use App\Models\PostLike; use Illuminate\Http\Request;
class PostController extends Controller {
 public function index(){ $posts=Post::with(['user','likes','comments.user'])->where('visibility','public')->latest()->paginate(15); return view('community.index',compact('posts')); }
 public function store(Request $request){$data=$request->validate(['body'=>'required|string|max:3000','image'=>'nullable|image|max:4096']);$path=$request->hasFile('image')?$request->file('image')->store('posts','public'):null;Post::create(['user_id'=>auth()->id(),'body'=>$data['body'],'image_path'=>$path,'visibility'=>'public']);return back()->with('success','Post published.');}
 public function destroy(Post $post){abort_unless($post->user_id===auth()->id() || in_array(auth()->user()->role,['admin','super_admin']),403);$post->delete();return back();}
 public function like(Post $post){PostLike::firstOrCreate(['post_id'=>$post->id,'user_id'=>auth()->id()]);return back();}
 public function unlike(Post $post){PostLike::where('post_id',$post->id)->where('user_id',auth()->id())->delete();return back();}
 public function comment(Request $request,Post $post){$request->validate(['body'=>'required|string|max:1000']);PostComment::create(['post_id'=>$post->id,'user_id'=>auth()->id(),'body'=>$request->body]);return back();}
}
