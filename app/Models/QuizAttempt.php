<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QuizAttempt extends Model {
    protected $fillable=['user_id','score','total','xp_earned','course_id','lesson_id','type','percentage','passed','answers'];
    protected $casts=['passed'=>'boolean','answers'=>'array'];
    public function user(){return $this->belongsTo(User::class);} public function course(){return $this->belongsTo(Course::class);} public function lesson(){return $this->belongsTo(Lesson::class);}
}
