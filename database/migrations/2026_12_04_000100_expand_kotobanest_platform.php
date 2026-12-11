<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'active_course_id')) {
                $table->foreignId('active_course_id')->nullable()->after('current_jlpt')->constrained('courses')->nullOnDelete();
            }
            if (! Schema::hasColumn('users', 'preferred_currency')) {
                $table->string('preferred_currency', 3)->default('JPY')->after('country');
            }
            if (! Schema::hasColumn('users', 'learning_goal')) {
                $table->string('learning_goal')->nullable()->after('native_language');
            }
            if (! Schema::hasColumn('users', 'email_verification_code')) {
                $table->string('email_verification_code')->nullable();
            }
            if (! Schema::hasColumn('users', 'email_verification_code_expires_at')) {
                $table->timestamp('email_verification_code_expires_at')->nullable();
            }
        });

        Schema::table('courses', function (Blueprint $table) {
            if (! Schema::hasColumn('courses', 'short_description')) $table->string('short_description')->nullable();
            if (! Schema::hasColumn('courses', 'cover_image')) $table->string('cover_image')->nullable();
            if (! Schema::hasColumn('courses', 'price_jpy')) $table->unsignedInteger('price_jpy')->default(0);
            if (! Schema::hasColumn('courses', 'is_premium')) $table->boolean('is_premium')->default(true);
            if (! Schema::hasColumn('courses', 'certificate_enabled')) $table->boolean('certificate_enabled')->default(true);
            if (! Schema::hasColumn('courses', 'final_exam_pass_percent')) $table->unsignedTinyInteger('final_exam_pass_percent')->default(70);
        });

        Schema::table('lessons', function (Blueprint $table) {
            if (! Schema::hasColumn('lessons', 'learning_objectives')) $table->text('learning_objectives')->nullable();
            if (! Schema::hasColumn('lessons', 'lesson_summary')) $table->text('lesson_summary')->nullable();
            if (! Schema::hasColumn('lessons', 'assignment_prompt')) $table->text('assignment_prompt')->nullable();
            if (! Schema::hasColumn('lessons', 'audio_url')) $table->string('audio_url')->nullable();
            if (! Schema::hasColumn('lessons', 'video_url')) $table->string('video_url')->nullable();
            if (! Schema::hasColumn('lessons', 'pass_percent')) $table->unsignedTinyInteger('pass_percent')->default(70);
            if (! Schema::hasColumn('lessons', 'requires_exam')) $table->boolean('requires_exam')->default(true);
        });

        Schema::table('vocabularies', function (Blueprint $table) {
            if (! Schema::hasColumn('vocabularies', 'course_id')) $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            if (! Schema::hasColumn('vocabularies', 'lesson_id')) $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('kanjis', function (Blueprint $table) {
            if (! Schema::hasColumn('kanjis', 'course_id')) $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            if (! Schema::hasColumn('kanjis', 'lesson_id')) $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('quiz_questions', function (Blueprint $table) {
            if (! Schema::hasColumn('quiz_questions', 'course_id')) $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            if (! Schema::hasColumn('quiz_questions', 'lesson_id')) $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            if (! Schema::hasColumn('quiz_questions', 'type')) $table->string('type', 30)->default('practice')->index();
            if (! Schema::hasColumn('quiz_questions', 'points')) $table->unsignedTinyInteger('points')->default(1);
            if (! Schema::hasColumn('quiz_questions', 'difficulty')) $table->unsignedTinyInteger('difficulty')->default(1);
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            if (! Schema::hasColumn('quiz_attempts', 'course_id')) $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            if (! Schema::hasColumn('quiz_attempts', 'lesson_id')) $table->foreignId('lesson_id')->nullable()->constrained()->nullOnDelete();
            if (! Schema::hasColumn('quiz_attempts', 'type')) $table->string('type', 30)->default('practice')->index();
            if (! Schema::hasColumn('quiz_attempts', 'percentage')) $table->unsignedTinyInteger('percentage')->default(0);
            if (! Schema::hasColumn('quiz_attempts', 'passed')) $table->boolean('passed')->default(false);
            if (! Schema::hasColumn('quiz_attempts', 'answers')) $table->json('answers')->nullable();
        });

        if (! Schema::hasTable('certificates')) {
            Schema::create('certificates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('course_id')->constrained()->cascadeOnDelete();
                $table->string('certificate_code')->unique();
                $table->unsignedTinyInteger('final_score')->default(0);
                $table->timestamp('issued_at');
                $table->timestamps();
                $table->unique(['user_id', 'course_id']);
            });
        }

        if (! Schema::hasTable('placement_questions')) {
            Schema::create('placement_questions', function (Blueprint $table) {
                $table->id();
                $table->string('level', 10)->index();
                $table->string('category', 30)->index();
                $table->text('question');
                $table->string('choice_a');
                $table->string('choice_b');
                $table->string('choice_c');
                $table->string('choice_d')->nullable();
                $table->string('correct_choice', 1);
                $table->unsignedTinyInteger('weight')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('placement_attempts')) {
            Schema::create('placement_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedInteger('score')->default(0);
                $table->unsignedInteger('max_score')->default(0);
                $table->unsignedTinyInteger('percentage')->default(0);
                $table->string('estimated_level', 10);
                $table->json('question_ids');
                $table->json('answers')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('teacher_profiles')) {
            Schema::create('teacher_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('headline')->nullable();
                $table->text('introduction')->nullable();
                $table->string('languages')->nullable();
                $table->string('specialties')->nullable();
                $table->unsignedInteger('hourly_rate_jpy')->default(2500);
                $table->string('availability')->nullable();
                $table->unsignedInteger('years_experience')->default(0);
                $table->boolean('is_approved')->default(false)->index();
                $table->decimal('rating', 3, 2)->default(0);
                $table->unsignedInteger('review_count')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tutor_requests')) {
            Schema::create('tutor_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
                $table->text('message')->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->timestamp('preferred_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('friendships')) {
            Schema::create('friendships', function (Blueprint $table) {
                $table->id();
                $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('addressee_id')->constrained('users')->cascadeOnDelete();
                $table->string('status', 20)->default('pending')->index();
                $table->timestamps();
                $table->unique(['requester_id', 'addressee_id']);
            });
        }

        Schema::table('posts', function (Blueprint $table) {
            if (! Schema::hasColumn('posts', 'user_id')) $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            if (! Schema::hasColumn('posts', 'body')) $table->text('body')->nullable();
            if (! Schema::hasColumn('posts', 'image_path')) $table->string('image_path')->nullable();
            if (! Schema::hasColumn('posts', 'visibility')) $table->string('visibility', 20)->default('public')->index();
        });

        if (! Schema::hasTable('post_likes')) {
            Schema::create('post_likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('post_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['post_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('post_comments')) {
            Schema::create('post_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('post_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->text('body');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('direct_messages')) {
            Schema::create('direct_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
                $table->text('body');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
                $table->index(['from_user_id', 'to_user_id']);
            });
        }

        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('course_id')->constrained()->cascadeOnDelete();
                $table->string('provider')->default('stripe');
                $table->string('provider_reference')->nullable()->unique();
                $table->string('currency', 3);
                $table->unsignedInteger('amount');
                $table->string('status', 30)->default('pending')->index();
                $table->json('meta')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('direct_messages');
        Schema::dropIfExists('post_comments');
        Schema::dropIfExists('post_likes');
        Schema::dropIfExists('friendships');
        Schema::dropIfExists('tutor_requests');
        Schema::dropIfExists('teacher_profiles');
        Schema::dropIfExists('placement_attempts');
        Schema::dropIfExists('placement_questions');
        Schema::dropIfExists('certificates');
    }
};
