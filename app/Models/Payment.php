<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model { protected $fillable=['user_id','course_id','provider','provider_reference','currency','amount','status','meta','paid_at']; protected $casts=['meta'=>'array','paid_at'=>'datetime']; public function user(){return $this->belongsTo(User::class);} public function course(){return $this->belongsTo(Course::class);} }
