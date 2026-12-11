<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseExamAttempt extends Model
{
    protected $fillable = ['user_id', 'course_id', 'score', 'total', 'percentage', 'passed', 'attempted_at'];
    protected $casts = ['passed' => 'boolean', 'attempted_at' => 'datetime'];

    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
