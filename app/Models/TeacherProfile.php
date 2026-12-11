<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TeacherProfile extends Model { protected $fillable=['user_id','headline','introduction','languages','specialties','hourly_rate_jpy','availability','years_experience','is_approved','rating','review_count']; protected $casts=['is_approved'=>'boolean','rating'=>'float']; public function user(){return $this->belongsTo(User::class);} }
