<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Vocabulary extends Model {
    protected $fillable=['word','furigana','meaning_en','meaning_bn','example','level','category','status','course_id','lesson_id'];
    public function course(){return $this->belongsTo(Course::class);} public function lesson(){return $this->belongsTo(Lesson::class);}
}
