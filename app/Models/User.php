<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','username','role','status','country','preferred_currency','native_language','learning_goal','current_jlpt','active_course_id','avatar','bio','xp','streak','last_login_at','placement_test_completed_at','placement_test_result','email_verification_code','email_verification_code_expires_at',
    ];

    protected $hidden = ['password','remember_token','email_verification_code','email_verification_code_expires_at'];

    protected function casts(): array
    {
        return [
            'email_verified_at'=>'datetime','email_verification_code_expires_at'=>'datetime','password'=>'hashed','last_login_at'=>'datetime','placement_test_completed_at'=>'datetime','xp'=>'integer','streak'=>'integer',
        ];
    }

    public function activeCourse(){return $this->belongsTo(Course::class,'active_course_id');}
    public function enrollments(){return $this->hasMany(CourseEnrollment::class);}
    public function certificates(){return $this->hasMany(Certificate::class);}
    public function teacherProfile(){return $this->hasOne(TeacherProfile::class);}
    public function posts(){return $this->hasMany(Post::class);}
    public function payments(){return $this->hasMany(Payment::class);}
}
