<x-app-layout><div class="kb-shell">@include('admin.curriculum._styles')<div class="kb-wrap">
<div class="kb-crumb"><a href="{{ route('admin.curriculum') }}">Courses</a><span>›</span><strong>{{ $course->title }}</strong></div>
<div class="kb-top"><div><div class="kb-title">{{ $course->title }}</div><div class="kb-muted">Manage pricing, certificate rules, sections and lessons.</div></div><form class="kb-search"><input class="kb-input" name="q" value="{{ $search }}" placeholder="Search section"><button class="kb-btn kb-dark">Search</button></form></div>
@include('admin.curriculum._flash')
<section class="kb-card kb-pad" style="margin-bottom:18px"><div class="kb-section-head"><h3 style="font-weight:900;font-size:18px">Course settings</h3></div>
<form method="POST" action="{{ route('admin.curriculum.courses.update',$course) }}" class="kb-form-grid">@csrf @method('PUT')
<input class="kb-input" name="title" value="{{ old('title',$course->title) }}" required placeholder="Course title">
<input class="kb-input" name="level" value="{{ old('level',$course->level) }}" required placeholder="N5">
<input class="kb-input" type="number" name="price_jpy" value="{{ old('price_jpy',$course->price_jpy) }}" placeholder="Price JPY">
<input class="kb-input" type="number" min="1" max="100" name="final_exam_pass_percent" value="{{ old('final_exam_pass_percent',$course->final_exam_pass_percent) }}" placeholder="Final exam pass %">
<input class="kb-input" name="short_description" value="{{ old('short_description',$course->short_description) }}" placeholder="Short description">
<textarea class="kb-textarea wide" name="description" placeholder="Full description">{{ old('description',$course->description) }}</textarea>
<div class="wide" style="display:flex;gap:20px;flex-wrap:wrap"><label><input type="checkbox" name="is_published" value="1" @checked($course->is_published)> Published</label><label><input type="checkbox" name="is_premium" value="1" @checked($course->is_premium)> Paid / Premium</label><label><input type="checkbox" name="certificate_enabled" value="1" @checked($course->certificate_enabled)> Certificate enabled</label></div>
<button class="kb-btn kb-primary wide">Save Course</button></form></section>
@include('admin.curriculum._materials',['uploadRoute'=>route('admin.materials.course.store',$course)])
<details class="kb-card kb-pad kb-modal"><summary class="kb-btn kb-primary">＋ Add section</summary><form method="POST" action="{{ route('admin.curriculum.courses.sections.store',$course) }}" class="kb-form-two" style="margin-top:16px">@csrf<input class="kb-input" name="icon" placeholder="📖"><input class="kb-input" name="name" required placeholder="Unit 1, Core Path, Review..."><button class="kb-btn kb-primary">Add Section</button></form></details>
<div class="kb-grid">@forelse($sections as $section)<article class="kb-card kb-item"><div class="kb-row"><div class="kb-icon">{{ $section->icon ?: '📘' }}</div><div class="kb-actions">@include('admin.curriculum._move',['type'=>'section','id'=>$section->id])</div></div><h2 style="font-size:20px;font-weight:900;margin:14px 0 5px">{{ $section->name }}</h2><div class="kb-stat">{{ $section->modules_count }} modules · {{ $section->lessons_count }} lessons</div><div style="margin-top:16px"><a class="kb-btn kb-primary" href="{{ route('admin.curriculum.sections.show',$section) }}">Open section →</a></div></article>@empty<div class="kb-card kb-empty" style="grid-column:1/-1">No sections found.</div>@endforelse</div>
<form method="POST" action="{{ route('admin.curriculum.courses.destroy',$course) }}" onsubmit="return confirm('Delete this whole course and all content?')" style="margin-top:24px">@csrf @method('DELETE')<button class="kb-btn kb-danger">Delete entire course</button></form>
</div></div></x-app-layout>
