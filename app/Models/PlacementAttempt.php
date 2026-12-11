<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PlacementAttempt extends Model { protected $fillable=['user_id','score','max_score','percentage','estimated_level','question_ids','answers']; protected $casts=['question_ids'=>'array','answers'=>'array']; public function user(){return $this->belongsTo(User::class);} }
