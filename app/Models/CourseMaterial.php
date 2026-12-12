<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CourseMaterial extends Model {
    protected $fillable = ['course_id','lesson_id','title','disk','path','size_bytes','media_type'];
    protected $hidden = ['disk','path'];
    public function course() { return $this->belongsTo(Course::class); }
    public function lesson() { return $this->belongsTo(Lesson::class); }
}
