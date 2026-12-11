<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Course extends Model {
    protected $fillable=['title','slug','level','description','short_description','cover_image','price_jpy','is_premium','certificate_enabled','final_exam_pass_percent','position','is_published'];
    protected $casts=['is_published'=>'boolean','is_premium'=>'boolean','certificate_enabled'=>'boolean'];
    public function getRouteKeyName(): string{return 'slug';}
    public function sections(): HasMany{return $this->hasMany(CourseSection::class)->orderBy('position');}
    public function enrollments(): HasMany{return $this->hasMany(CourseEnrollment::class);}
    public function payments(): HasMany{return $this->hasMany(Payment::class);}
    public function certificates(): HasMany{return $this->hasMany(Certificate::class);}
}
