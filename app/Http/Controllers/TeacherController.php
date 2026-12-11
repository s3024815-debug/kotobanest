<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;
use App\Models\TutorRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query=TeacherProfile::with('user')->where('is_approved',true)->whereHas('user',fn($q)=>$q->where('status','active'));
        if($request->filled('q')){$term=$request->q;$query->where(function($q)use($term){$q->where('headline','like','%'.$term.'%')->orWhere('specialties','like','%'.$term.'%')->orWhereHas('user',fn($u)=>$u->where('name','like','%'.$term.'%'));});}
        $teachers=$query->orderByDesc('rating')->paginate(12)->withQueryString();
        return view('teachers.index',compact('teachers'));
    }
    public function show(User $teacher)
    {
        $teacher->load('teacherProfile'); abort_unless($teacher->role==='teacher' && $teacher->teacherProfile?->is_approved,404);
        return view('teachers.show',compact('teacher'));
    }
    public function edit(){abort_unless(auth()->user()->role==='teacher',403);$profile=TeacherProfile::firstOrCreate(['user_id'=>auth()->id()]);return view('teachers.edit',compact('profile'));}
    public function update(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->role==='teacher',403);
        $data=$request->validate(['headline'=>'nullable|string|max:160','introduction'=>'nullable|string|max:3000','languages'=>'nullable|string|max:255','specialties'=>'nullable|string|max:255','hourly_rate_jpy'=>'required|integer|min:500|max:100000','availability'=>'nullable|string|max:255','years_experience'=>'required|integer|min:0|max:80']);
        TeacherProfile::updateOrCreate(['user_id'=>auth()->id()],$data); return back()->with('success','Teacher profile updated. Admin approval is required before it becomes public.');
    }
    public function request(Request $request, User $teacher): RedirectResponse
    {
        abort_unless($teacher->role==='teacher' && $teacher->teacherProfile?->is_approved,404);
        $data=$request->validate(['message'=>'required|string|max:2000','preferred_at'=>'nullable|date']);
        TutorRequest::create(['student_id'=>auth()->id(),'teacher_id'=>$teacher->id,'message'=>$data['message'],'preferred_at'=>$data['preferred_at']??null]);
        return back()->with('success','Tutor request sent.');
    }
    public function requests(){
        $user=auth()->user();
        $requests=$user->role==='teacher'?TutorRequest::with('student')->where('teacher_id',$user->id)->latest()->paginate(20):TutorRequest::with('teacher')->where('student_id',$user->id)->latest()->paginate(20);
        return view('teachers.requests',compact('requests'));
    }
    public function updateRequest(Request $request,TutorRequest $tutorRequest): RedirectResponse
    {
        abort_unless(auth()->id()===$tutorRequest->teacher_id,403);$request->validate(['status'=>'required|in:accepted,declined,completed']);$tutorRequest->update(['status'=>$request->status]);return back()->with('success','Tutor request updated.');
    }
    public function approve(User $teacher): RedirectResponse
    {
        abort_unless($teacher->role==='teacher',422);$profile=TeacherProfile::firstOrCreate(['user_id'=>$teacher->id]);$profile->update(['is_approved'=>!$profile->is_approved]);return back()->with('success','Teacher approval updated.');
    }
}
