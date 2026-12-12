<?php
namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use App\Services\LearningAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
class CourseMaterialController extends Controller {
    public function storeCourse(Request $request, Course $course) {
        return $this->store($request,$course,null);
    }
    public function storeLesson(Request $request, Lesson $lesson) {
        $lesson->loadMissing('module.section.course');
        $course=$lesson->module?->section?->course;
        abort_unless($course,404);
        return $this->store($request,$course,$lesson);
    }
    private function store(Request $request, Course $course, ?Lesson $lesson) {
        $data=$request->validate([
            'title'=>['required','string','max:160'],
            'media_kind'=>['nullable','in:pdf,image,audio'],
        ]);
        $kind = $data['media_kind'] ?? 'pdf';
        if (!$lesson && $kind !== 'pdf') abort(422, 'Course materials must be PDF. Add media to a lesson.');
        $field = $kind === 'pdf' ? 'pdf' : 'media';
        $rules = match ($kind) {
            'image' => ['required', File::types(['jpg','jpeg','png','webp'])->max(5*1024), 'extensions:jpg,jpeg,png,webp'],
            'audio' => ['required', File::types(['mp3','wav','ogg'])->max(15*1024), 'extensions:mp3,wav,ogg'],
            default => ['required', File::types(['pdf'])->max(10*1024), 'extensions:pdf'],
        };
        $request->validate([$field=>$rules]);
        $file = $request->file($field);
        $allowed = ['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','audio/mpeg'=>'mp3','audio/wav'=>'wav','audio/x-wav'=>'wav','audio/vnd.wave'=>'wav','audio/ogg'=>'ogg','application/ogg'=>'ogg'];
        $type = $allowed[$file->getMimeType()] ?? null;
        if (!$type || !in_array($type, match($kind){'image'=>['jpg','png','webp'],'audio'=>['mp3','wav','ogg'],default=>['pdf']}, true)) throw ValidationException::withMessages([$field=>'File type not allowed.']);
        $disk=config('kotobanest.materials_disk','local');
        abort_unless(in_array($disk,['local','s3'],true),503);
        $path=$file->store('kotobanest/course-materials', ['disk'=>$disk,'visibility'=>'private']);
        if (!$path) throw ValidationException::withMessages([$field=>'Upload failed. Check private storage configuration.']);
        try {
            CourseMaterial::create(['course_id'=>$course->id,'lesson_id'=>$lesson?->id,'title'=>$data['title'],'disk'=>$disk,'path'=>$path,'size_bytes'=>$file->getSize(),'media_type'=>$type]);
        } catch (\Throwable $e) {
            Storage::disk($disk)->delete($path);
            throw $e;
        }
        return back()->with('success','Study material uploaded.');
    }
    public function download(Request $request, CourseMaterial $material) {
        $user=$request->user();
        $material->loadMissing('course','lesson.module.section.course');
        abort_unless($user->status==='active',403);
        $admin=in_array($user->role,['admin','super_admin'],true);
        if (!$admin) {
            abort_unless($user->status==='active' && $material->course?->is_published,403);
            abort_unless(CourseEnrollment::where('user_id',$user->id)->where('course_id',$material->course_id)->exists(),403);
            if ($material->lesson_id) {
                $lesson=$material->lesson;
                abort_unless($lesson && $lesson->status==='published' && $lesson->module?->section?->course?->id===$material->course_id && LearningAccess::isLessonAccessible($user,$lesson),403);
            }
        }
        abort_unless(in_array($material->disk,['local','s3'],true),404);
        $storage=Storage::disk($material->disk);
        abort_unless($storage->exists($material->path),404);
        $type=$material->media_type ?? 'pdf';
        $mime=['pdf'=>'application/pdf','jpg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp','mp3'=>'audio/mpeg','wav'=>'audio/wav','ogg'=>'audio/ogg'][$type] ?? null;
        abort_unless($mime,404);
        $headers=['Content-Type'=>$mime,'Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff','Content-Security-Policy'=>"default-src 'none'; sandbox"];
        $name='kotobanest-material-'.$material->id.'.'.$type;
        if ($type === 'pdf' || $request->boolean('download')) return $storage->download($material->path,$name,$headers);
        if ($material->disk === 'local') return response()->file($storage->path($material->path),$headers);
        return $storage->response($material->path,$name,$headers,'inline');
    }
    public function destroy(CourseMaterial $material) {
        $disk=$material->disk; $path=$material->path;
        abort_unless(in_array($disk,['local','s3'],true),404);
        $material->delete();
        try { if (!Storage::disk($disk)->delete($path)) report(new \RuntimeException('PDF cleanup failed: material '.$material->id)); } catch (\Throwable $e) { report($e); }
        return back()->with('success','Material removed.');
    }
}
