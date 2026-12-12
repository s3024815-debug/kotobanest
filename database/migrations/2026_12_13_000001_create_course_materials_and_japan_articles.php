<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('course_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('title', 160);
            $table->string('disk', 32);
            $table->string('path');
            $table->unsignedBigInteger('size_bytes');
            $table->timestamps();
        });
        Schema::create('japan_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('category', 60);
            $table->text('body');
            $table->string('video_url', 2048)->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('japan_articles');
        Schema::dropIfExists('course_materials');
    }
};
