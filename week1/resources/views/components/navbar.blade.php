<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Training Institute</a>

        <div class="ms-auto d-flex align-items-center gap-2">
            @guest
                <a class="nav-link text-white" href="{{ url('/register') }}">Register</a>
                <a class="nav-link text-white" href="{{ url('/login') }}">Login</a>
            @endguest

            @auth
                <a class="nav-link text-white" href="{{ route('courses.index') }}">Courses</a>
                <a class="nav-link text-white" href="{{ route('students.index') }}">Students</a>
                <form method="POST" action="{{ url('/logout') }}" class="d-inline mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>