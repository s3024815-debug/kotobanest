<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Lesson extends Model {
    protected $fillable=['course_module_id','title','category','level','content','rich_content','status','position','estimated_minutes','xp_reward','learning_objectives','lesson_summary','assignment_prompt','audio_url','video_url','pass_percent','requires_exam'];
    protected $casts=['requires_exam'=>'boolean'];
    public function module(): BelongsTo{return $this->belongsTo(CourseModule::class,'course_module_id');}
    public function completions(): HasMany{return $this->hasMany(LessonCompletion::class);}
    public function quizQuestions(): HasMany{return $this->hasMany(QuizQuestion::class);}
    public function vocabularies(): HasMany{return $this->hasMany(Vocabulary::class);}
    public function kanjis(): HasMany{return $this->hasMany(Kanji::class);}
    public function course(){return $this->module?->section?->course;}
}
