<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PlacementQuestion extends Model { protected $fillable=['level','category','question','choice_a','choice_b','choice_c','choice_d','correct_choice','weight','is_active']; protected $casts=['is_active'=>'boolean']; }
