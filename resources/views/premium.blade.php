<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Courses - KotobaNest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="kb-body">
    <header class="kb-nav"><a href="{{ route('home') }}" class="kb-logo"><span>あ</span>KotobaNest</a>@include('partials.public-menu')</header>
    <main class="kb-section" style="max-width:760px;margin:4rem auto;text-align:center;">
        <p class="kb-badge">KotobaNest Premium</p>
        <h1>Choose your N5–N1 learning path</h1>
        <p class="kb-lead">Each premium course combines vocabulary, kanji, grammar, reading, listening, lesson exams, progress tracking and a downloadable certificate after the final exam.</p>
        <a class="kb-btn kb-primary" href="{{ route('courses.index') }}">View Courses & Pricing →</a>
    </main>
</body>
</html>
