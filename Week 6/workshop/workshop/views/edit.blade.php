@extends('layout')

@section('title', 'Edit Course | Learnora')

@section('headerButton')
    <a href="index.php#courses" class="header-btn">Back to Courses</a>
@endsection

@section('content')
<main class="form-page">

    <div class="form-heading">

        <p class="eyebrow">UPDATE YOUR LEARNING PLAN</p>

        <h1>Edit Course</h1>

        <p>Change the course information below.</p>

    </div>

    @if ($errors)

        <ul class="form-errors">

            @foreach ($errors as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    @endif

    <form class="course-form"
          method="post"
          action="edit.php?id={{ (int)$id }}"
          enctype="multipart/form-data">

        <label for="title">Course Title</label>

        <input type="text"
               id="title"
               name="title"
               maxlength="150"
               value="{{ $title }}"
               required>

        <label for="description">Description</label>

        <textarea id="description"
                  name="description"
                  rows="4"
                  required>{{ $description }}</textarea>

        <label for="duration">Duration (weeks)</label>

        <input type="number" id="duration" name="duration" min="1" max="104"
               value="{{ $duration }}" required>

        <label for="levelID">Learning Level</label>

        <select id="levelID" name="levelID" required>

            <option value="">Select a level</option>

            @foreach ($levels as $level)

                <option value="{{ (int)$level['LevelID'] }}"
                    {{ $levelID === (string)$level['LevelID'] ? 'selected' : '' }}>

                    {{ $level['LevelName'] }}

                </option>

            @endforeach

        </select>

        @if (!empty($record['ImageURL']))

            <p class="current-image-label">
                Current course image:
            </p>

            <img class="current-image"
                 src="uploads/{{ rawurlencode(basename($record['ImageURL'])) }}"
                 alt="Current course image">

        @endif

        <label for="file">
            New image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input type="file"
               id="file"
               name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit" class="primary-btn form-submit">
            Save Changes
        </button>

        <a href="index.php#courses" class="cancel-link">Cancel</a>

    </form>

</main>
@endsection
