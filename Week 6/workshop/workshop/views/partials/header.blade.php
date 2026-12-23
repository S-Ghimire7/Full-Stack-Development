<header class="header">
    <div class="nav-container">
        <a href="index.php" class="logo">Learn<span>ora.</span></a>

        <nav>
            <a href="index.php#home">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="index.php#resources">Resources</a>
            <a href="index.php#media">Media</a>
            <a href="index.php#about">About</a>

            @if ($isLoggedIn)
                <span>{{ $username }}</span>
                <a href="logout.php">Logout</a>
            @else
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            @endif
        </nav>

        @yield('headerButton')
    </div>
</header>
