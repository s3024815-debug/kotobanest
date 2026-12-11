<?php
namespace App\Http\Controllers;
use App\Models\DirectMessage; use App\Models\User; use Illuminate\Http\Request;
class MessageController extends Controller {
 public function index(){
   $id=auth()->id();$messages=DirectMessage::where('from_user_id',$id)->orWhere('to_user_id',$id)->latest()->get();
   $partnerIds=$messages->flatMap(fn($m)=>[$m->from_user_id,$m->to_user_id])->reject(fn($x)=>$x===$id)->unique();$partners=User::whereIn('id',$partnerIds)->get();
   return view('messages.index',compact('partners'));
 }
 public function show(User $user){abort_if($user->id===auth()->id(),404);$id=auth()->id();$messages=DirectMessage::where(fn($q)=>$q->where('from_user_id',$id)->where('to_user_id',$user->id))->orWhere(fn($q)=>$q->where('from_user_id',$user->id)->where('to_user_id',$id))->oldest()->get();DirectMessage::where('from_user_id',$user->id)->where('to_user_id',$id)->whereNull('read_at')->update(['read_at'=>now()]);return view('messages.show',['partner'=>$user,'messages'=>$messages]);}
 public function store(Request $request,User $user){$request->validate(['body'=>'required|string|max:2000']);DirectMessage::create(['from_user_id'=>auth()->id(),'to_user_id'=>$user->id,'body'=>$request->body]);return back();}
}
