@extends('layout')

@section('title', 'Login | Learnora')

@section('headerButton')
    <a href="register.php" class="header-btn">Register</a>
@endsection

@section('content')
<main class="form-page">
    <div class="form-heading">
        <p class="eyebrow">WELCOME BACK</p>
        <h1>Login</h1>
        <p>Sign in to manage your Learnora courses.</p>
    </div>
    @if ($error !== '')
        <ul class="form-errors"><li>{{ $error }}</li></ul>
    @endif
    <form class="course-form" method="post" action="login.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               value="{{ $username }}" autocomplete="username" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               autocomplete="current-password" required>
        <button type="submit" class="primary-btn form-submit">Login</button>
        <a href="register.php" class="cancel-link">Don't have an account? Register</a>
    </form>
</main>
@endsection
