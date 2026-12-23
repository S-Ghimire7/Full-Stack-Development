@extends('layout')

@section('title', 'Register | Learnora')

@section('headerButton')
    <a href="login.php" class="header-btn">Login</a>
@endsection

@section('content')
<main class="form-page">
    <div class="form-heading">
        <p class="eyebrow">JOIN LEARNORA</p>
        <h1>Create an Account</h1>
        <p>Register to manage your learning courses.</p>
    </div>
    @if ($error !== '')
        <ul class="form-errors"><li>{{ $error }}</li></ul>
    @endif
    <form class="course-form" method="post" action="register.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50"
               value="{{ $username }}" autocomplete="username" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               autocomplete="new-password" minlength="8" required>
        <button type="submit" class="primary-btn form-submit">Register</button>
        <a href="login.php" class="cancel-link">Already have an account? Login</a>
    </form>
</main>
@endsection
