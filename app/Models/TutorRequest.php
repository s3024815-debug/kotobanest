<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TutorRequest extends Model { protected $fillable=['student_id','teacher_id','message','status','preferred_at']; protected $casts=['preferred_at'=>'datetime']; public function student(){return $this->belongsTo(User::class,'student_id');} public function teacher(){return $this->belongsTo(User::class,'teacher_id');} }
