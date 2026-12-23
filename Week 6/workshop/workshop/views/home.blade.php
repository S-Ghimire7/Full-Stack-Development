@extends('layout')

@section('title', 'Learnora | Learn Today. Lead Tomorrow.')

@section('headerButton')
    <a href="#courses" class="header-btn">Start Learning</a>
@endsection

@section('content')
<main>

    <section class="hero" id="home">
        <div class="hero-content">

            <div class="hero-text">
                <p class="eyebrow">YOUR JOURNEY STARTS HERE</p>

                <h1>Learn Today.<br>
                    <span>Lead Tomorrow.</span>
                </h1>

                <p>
                    Explore exciting courses, discover helpful resources
                    and build skills that prepare you for the future.
                </p>

                <a href="#courses" class="primary-btn">
                    Explore Courses →
                </a>
            </div>

            <div class="hero-image">
                <img src="{{ $defaultHeroImage }}"
                     alt="Student learning">
            </div>

        </div>
    </section>

    <section class="stats">

        <div class="stat-item">
            <h2>24/7</h2>
            <p>Learn Anytime</p>
        </div>

        <div class="stat-item">
            <h2>{{ sprintf('%02d', $totalLevels) }}</h2>
            <p>Learning Topics</p>
        </div>

        <div class="stat-item">
            <h2>{{ number_format($availableCourses) }}</h2>
            <p>Available Courses</p>
        </div>

    </section>

    <section class="courses-section" id="courses">

        <div class="section-heading">
            <p class="eyebrow">EXPLORE AND GROW</p>
            <h2>Discover Our Courses</h2>
            <p>
                Choose a subject and take the next step in your learning journey.
            </p>
        </div>

        <div class="course-toolbar">
            <h3>Available Courses</h3>
            <a href="add.php" class="primary-btn small-btn">
                + Add Course
            </a>
        </div>

        <form class="search-form" method="get" action="index.php">

            <input type="search"
                   name="q"
                   placeholder="Search courses"
                   value="{{ $search }}">

            <select name="filter" aria-label="Filter by learning level">

                <option value="">All Levels</option>

                @foreach ($levels as $level)

                    <option value="{{ (int)$level['LevelID'] }}"
                        {{ $filter === (string)$level['LevelID'] ? 'selected' : '' }}>

                        {{ $level['LevelName'] }}

                    </option>

                @endforeach

            </select>

            <button type="submit" class="primary-btn small-btn">
                Search
            </button>

            <a href="index.php" class="reset-link">Reset</a>

        </form>

        <div class="courses-grid">

            @forelse ($courses as $course)
                @include('partials.course-card', ['course' => $course])
            @empty
                <p class="empty-message">No courses match your search.</p>
            @endforelse

        </div>

        @if ($totalPages > 1)

            <nav class="pagination" aria-label="Course pages">

                @foreach ($pageLinks as $number => $url)
                    <a class="{{ $number === $page ? 'active' : '' }}" href="{{ $url }}">{{ $number }}</a>
                @endforeach

            </nav>

        @endif

    </section>

    <section class="glance-section" id="media">

        <div class="glance-content">

            <p class="eyebrow">YOUR LEARNING PLAN</p>

            <h2>Course at a Glance</h2>

            <p>
                Get a quick look at the courses available on Learnora.
            </p>

            <ul>

                @foreach ($overviewCourses as $item)

                    <li>
                        {{ $item['Title'] }}

                        @if (!empty($item['LevelName']))
                            ({{ $item['LevelName'] }})
                        @endif

                    </li>

                @endforeach

            </ul>

        </div>

    </section>

    <section class="resources-section" id="resources">

        <div class="section-heading">
            <p class="eyebrow">KEEP EXPLORING</p>
            <h2>Learning Resources</h2>
            <p>
                Useful websites to help you learn beyond the classroom.
            </p>
        </div>

        <div class="resource-list">

            <div class="resource-item">
                <h3>HTML &amp; CSS Notes</h3>
                <p>Learn the basics of building websites.</p>
                <a href="https://www.w3schools.com/html/"
                   target="_blank" rel="noopener">
                    Open Resource →
                </a>
            </div>

            <div class="resource-item">
                <h3>Study Skills Guide</h3>
                <p>Discover ways to improve your learning habits.</p>
                <a href="https://www.khanacademy.org/"
                   target="_blank" rel="noopener">
                    Open Resource →
                </a>
            </div>

            <div class="resource-item">
                <h3>Computer Science</h3>
                <p>Explore computing lessons and activities.</p>
                <a href="https://www.computerscience.org/"
                   target="_blank" rel="noopener">
                    Open Resource →
                </a>
            </div>

        </div>

    </section>

    <section class="about-section" id="about">

        <p class="eyebrow">ABOUT LEARNORA</p>

        <h2>A Better Way to Learn</h2>

        <p>
            Learnora is a student learning platform designed to bring
            courses, study materials and educational resources together
            in one place.
        </p>

        <p>Stay curious. Keep learning. Keep growing.</p>

        <a href="#courses" class="primary-btn small-btn">
            Start Exploring →
        </a>

    </section>

    <section class="useful-websites">

        <h3>Useful Websites</h3>

        <div>
            <a href="https://www.khanacademy.org/"
               target="_blank" rel="noopener">Khan Academy</a>

            <a href="https://www.w3schools.com/"
               target="_blank" rel="noopener">W3Schools</a>

            <a href="https://www.coursera.org/"
               target="_blank" rel="noopener">Coursera</a>
        </div>

    </section>

</main>
@endsection
