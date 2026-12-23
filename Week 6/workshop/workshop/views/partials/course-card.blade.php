<article class="course-card">

                    @if (!empty($course['ImageURL']))

                        <img class="course-image"
                             src="uploads/{{ rawurlencode(basename($course['ImageURL'])) }}"
                             alt="{{ $course['Title'] }}">

                    @else

                        <img class="course-image"
                             src="{{ $defaultHeroImage }}"
                             alt="Course image">

                    @endif

                    <div class="course-body">

                        <span class="course-level">
                            {{ $course['LevelName'] ?? 'All Levels' }}
                        </span>

                        <h3>{{ $course['Title'] }}</h3>

                        <p class="course-description">
                            {{ $course['Description'] ?? '' }}
                        </p>

                        <div class="course-bottom">

                            <span>
                                {{ $course['LevelName'] ?? '' }}
                            </span>

                            <a href="#about">Explore Topic →</a>

                        </div>

                        <div class="course-actions">

                            <a class="edit-btn"
                               href="edit.php?id={{ (int)$course['CourseID'] }}">
                                Edit
                            </a>

                            <a class="delete-link"
                               href="delete.php?id={{ (int)$course['CourseID'] }}">
                                Delete
                            </a>

                        </div>

                    </div>

                </article>
