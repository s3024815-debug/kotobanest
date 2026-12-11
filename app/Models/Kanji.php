<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kanji extends Model {
    protected $fillable=['character','meaning','onyomi','kunyomi','stroke_count','radical','level','examples','status','course_id','lesson_id'];
    public function course(){return $this->belongsTo(Course::class);} public function lesson(){return $this->belongsTo(Lesson::class);}
}
