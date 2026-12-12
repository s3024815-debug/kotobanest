<a href="{{ route('home') }}">Home</a>
<a href="{{ route('courses.index') }}">Courses</a>
<a href="{{ route('lessons.index') }}">Lessons</a>
<a href="{{ route('dictionary.index') }}">Dictionary</a>
<a href="{{ route('quiz') }}">Quiz</a>
<a href="{{ route('premium') }}">Pricing</a>
<a href="{{ route('japan-life.index') }}">Japan Life</a>
@auth
    <a href="{{ route('dashboard') }}">Dashboard</a>
    @if(in_array(auth()->user()->role, ['admin', 'super_admin'], true))
        <a href="{{ route('admin.dashboard') }}">Admin</a>
    @endif
@else
    <a href="{{ route('login') }}">Log in</a>
    <a class="kb-login" href="{{ route('register') }}">Start free</a>
@endauth
