<nav class="navbar">
    <div class="navbar-container">

        <a href="{{ route('dashboard') }}" class="navbar-logo">
            Pointage QR
        </a>

        <div class="navbar-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.students.index') }}">
                    Gestion des étudiants
                </a>
            @endif

            <a href="{{ route('profile.edit') }}">Profile</a>
        </div>

        <div class="navbar-user">
            <span>{{ Auth::user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    Log Out
                </button>
            </form>
        </div>

    </div>
</nav>
