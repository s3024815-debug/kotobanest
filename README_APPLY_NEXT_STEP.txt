KotobaNest Structured Learning Upgrade
======================================

THIS IS A PATCH FOR YOUR EXISTING MAIN PROJECT:
C:\Users\akash\kotobanest_final

It is NOT a separate project.

What this patch changes
-----------------------
1. Lessons no longer show every JLPT level together.
   - User must be logged in and enrolled in a course.
   - Completed lessons can be reviewed.
   - Only the next lesson is unlocked.
   - Future lessons are locked even if someone types the URL directly.

2. Vocabulary and Kanji are now course-based.
   - If the active course is N5, the learner sees only N5 path content.
   - Raw word lookup remains available in Dictionary.

3. Lesson-by-lesson assignments.
   - Every structured lesson receives an assignment.
   - Student submits the assignment before completing the lesson.
   - Admin can edit the assignment from Curriculum > Edit Lesson.

4. Final course exam.
   - Unlocks after all lessons are completed.
   - Passing score: 70%.
   - N3/N2/N1 final-exam question coverage is added safely.

5. Certificate system.
   - Passing the final exam creates a unique certificate.
   - Certificate has a public verification code.
   - User can Print / Save PDF from the browser.

6. Short lesson improvement.
   - Reading/Listening placeholder lessons are replaced with study material,
     comprehension work, shadowing/reading practice and review tasks.
   - Short Grammar lessons receive an Extended Study Guide.
   - Existing Vocabulary/Kanji lesson tables are preserved.

7. Deployment safety.
   - scripts/01-seed.sh no longer runs the full curriculum seed on every deploy
     when courses already exist. This protects lessons you edited in Admin.
   - Existing sites only run StructuredLearningUpgradeSeeder on deploy.

How to apply on Windows
-----------------------
A. Extract this ZIP.
B. Open the extracted folder.
C. Copy ALL files/folders inside it into:
   C:\Users\akash\kotobanest_final
D. When Windows asks, choose Replace the files in the destination.

Then double-click:
APPLY_STRUCTURED_LEARNING.bat

It runs:
php artisan optimize:clear
php artisan migrate
php artisan db:seed --class=StructuredLearningUpgradeSeeder
npm run build
php artisan serve

For GitHub / Render after local test
------------------------------------
cd C:\Users\akash\kotobanest_final
git add .
git commit -m "Add structured course progression exam assignments and certificates"
git pull --rebase origin main
git push origin main

Render already has migration/seed startup scripts in this project. The updated
scripts/01-seed.sh preserves existing curriculum content and applies only the
safe structured-learning upgrade on an existing database.

Important
---------
- Do NOT run `php artisan migrate:fresh` on your real database.
- Do NOT delete your main folder.
- This patch contains only changed/new files; it does not replace your full project.
