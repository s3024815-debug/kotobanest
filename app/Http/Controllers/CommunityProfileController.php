<?php
namespace App\Http\Controllers;
use App\Models\Post;use App\Models\User;
class CommunityProfileController extends Controller {
 public function show(User $user){$posts=Post::with(['likes','comments.user'])->where('user_id',$user->id)->where('visibility','public')->latest()->paginate(12);$certificates=$user->certificates()->with('course')->get();return view('community.profile',compact('user','posts','certificates'));}
}
