@php
    $studentCount = $teacher->classes->sum('students_count');
@endphp

<section class="dashboard-section">
    <div class="section-heading">
        <div>
            <p class="section-kicker">Your teaching workspace</p>
            <h3>My classes and subjects</h3>
        </div>
        <span class="dashboard-date">{{ date('F j, Y') }}</span>
    </div>

    <div class="dashboard-grid dashboard-grid-three">
        <div class="metric-card metric-indigo">
            <span class="metric-icon metric-icon-indigo" aria-hidden="true">CL</span>
            <span class="metric-label">Classes</span>
            <strong>{{ number_format($teacher->classes_count) }}</strong>
            <span class="metric-note">Assigned to you</span>
        </div>
        <div class="metric-card metric-teal">
            <span class="metric-icon metric-icon-teal" aria-hidden="true">ST</span>
            <span class="metric-label">Students</span>
            <strong>{{ number_format($studentCount) }}</strong>
            <span class="metric-note">Across your classes</span>
        </div>
        <div class="metric-card metric-amber">
            <span class="metric-icon metric-icon-amber" aria-hidden="true">SB</span>
            <span class="metric-label">Subjects</span>
            <strong>{{ number_format($teacher->subjects_count) }}</strong>
            <span class="metric-note">In your teaching list</span>
        </div>
    </div>
</section>

<section class="dashboard-lower teacher-lower">
    <div class="dashboard-panel">
        <div class="panel-heading">
            <div>
                <p class="section-kicker">Teaching schedule</p>
                <h3>Your classes</h3>
            </div>
        </div>
        <div class="class-card-grid">
            @forelse ($teacher->classes as $class)
                <article class="class-card">
                    <span class="class-card-mark">{{ strtoupper(substr($class->class_name, 0, 1)) }}</span>
                    <div class="class-card-content">
                        <strong>Class {{ $class->class_name }}</strong>
                        <span>{{ number_format($class->students_count) }} students <span aria-hidden="true">·</span> {{ $class->subjects->count() }} subjects</span>
                    </div>
                    <a class="button-primary button-small" href="{{ route('teacher.attendance.create', $class->id) }}">Take attendance</a>
                    <a class="button-primary button-small" href="{{ route('assessments.create', ['class_id' => $class->id]) }}">Record progress</a>
                </article>
            @empty
                <div class="empty-state">
                    <strong>No classes assigned</strong>
                    <span>Classes assigned to you will appear here.</span>
                </div>
            @endforelse
        </div>
    </div>

    <div class="dashboard-panel">
        <div class="panel-heading">
            <div>
                <p class="section-kicker">Curriculum</p>
                <h3>Your subjects</h3>
            </div>
            <a class="button-primary button-small" href="{{ route('assessments.index') }}">View progress records</a>
        </div>
        <div class="subject-list">
            @forelse ($teacher->subjects as $subject)
                <div class="subject-row">
                    <span class="subject-code">{{ $subject->subject_code }}</span>
                    <span><strong>{{ $subject->name }}</strong><small>{{ $subject->description }}</small></span>
                </div>
            @empty
                <div class="empty-state">
                    <strong>No subjects assigned</strong>
                    <span>Your subjects will appear here.</span>
                </div>
            @endforelse
        </div>
    </div>
</section>
