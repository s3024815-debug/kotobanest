<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonAssignmentSubmission extends Model
{
    protected $fillable = ['user_id', 'lesson_id', 'answer', 'submitted_at'];
    protected $casts = ['submitted_at' => 'datetime'];

    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
