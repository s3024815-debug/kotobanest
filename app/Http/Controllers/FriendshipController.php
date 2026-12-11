<?php
namespace App\Http\Controllers;
use App\Models\Friendship; use App\Models\User; use Illuminate\Http\Request;
class FriendshipController extends Controller {
 public function index(Request $request){
   $id=auth()->id();
   $friends=Friendship::with('requester','addressee')->where('status','accepted')->where(fn($q)=>$q->where('requester_id',$id)->orWhere('addressee_id',$id))->latest()->get();
   $incoming=Friendship::with('requester')->where('addressee_id',$id)->where('status','pending')->latest()->get();
   $people=User::where('id','!=',$id)->where('status','active')->when($request->q,fn($q,$v)=>$q->where('name','like','%'.$v.'%'))->limit(30)->get();
   return view('friends.index',compact('friends','incoming','people'));
 }
 public function store(User $user){abort_if($user->id===auth()->id(),422);$reverse=Friendship::where('requester_id',$user->id)->where('addressee_id',auth()->id())->first();if($reverse){$reverse->update(['status'=>'accepted']);}else{Friendship::firstOrCreate(['requester_id'=>auth()->id(),'addressee_id'=>$user->id],['status'=>'pending']);}return back()->with('success','Friend request updated.');}
 public function accept(Friendship $friendship){abort_unless($friendship->addressee_id===auth()->id(),403);$friendship->update(['status'=>'accepted']);return back()->with('success','You are now friends.');}
 public function destroy(Friendship $friendship){abort_unless(in_array(auth()->id(),[$friendship->requester_id,$friendship->addressee_id]),403);$friendship->delete();return back()->with('success','Friendship removed.');}
}
