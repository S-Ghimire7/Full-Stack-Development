@extends('layout')

@section('title', 'Delete Course | Learnora')

@section('headerButton')
    <a href="index.php#courses" class="header-btn">Back to Courses</a>
@endsection

@section('content')
<main class="form-page">

    <div class="form-heading">

        <p class="eyebrow">MANAGE YOUR COURSES</p>

        <h1>Delete Course</h1>

    </div>

    @if ($error !== '')

        <p class="form-errors">{{ $error }}</p>

    @endif

    <div class="delete-confirm">

        <p>
            Are you sure you want to delete
            <strong>{{ $record['Title'] }}</strong>?
        </p>

        <p>
            This will also remove the course image from the uploads folder.
        </p>

        <form method="post">

            <button type="submit" class="delete-btn">
                Yes, delete
            </button>

            <a href="index.php#courses" class="cancel-link">
                Cancel
            </a>

        </form>

    </div>

</main>
@endsection
