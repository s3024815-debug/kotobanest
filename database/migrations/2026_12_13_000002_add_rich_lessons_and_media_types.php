<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('lessons', fn (Blueprint $table) => $table->longText('rich_content')->nullable());
        Schema::table('course_materials', fn (Blueprint $table) => $table->string('media_type', 32)->default('pdf'));
    }
    public function down(): void {
        Schema::table('course_materials', fn (Blueprint $table) => $table->dropColumn('media_type'));
        Schema::table('lessons', fn (Blueprint $table) => $table->dropColumn('rich_content'));
    }
};
