<section class="dashboard-section">
    <div class="section-heading">
        <div>
            <p class="section-kicker">School overview</p>
            <h3>At a glance</h3>
        </div>
        <a class="section-link" href="{{ route('classes.index') }}">Manage classes <span aria-hidden="true">→</span></a>
    </div>

    <div class="dashboard-grid">
        <a class="metric-card metric-indigo" href="{{ route('student.index') }}">
            <span class="metric-icon metric-icon-indigo" aria-hidden="true">ST</span>
            <span class="metric-label">Students</span>
            <strong>{{ number_format($studentCount) }}</strong>
            <span class="metric-link">Browse students <b aria-hidden="true">→</b></span>
        </a>
        <a class="metric-card metric-teal" href="{{ route('teacher.index') }}">
            <span class="metric-icon metric-icon-teal" aria-hidden="true">TC</span>
            <span class="metric-label">Teachers</span>
            <strong>{{ number_format($teacherCount) }}</strong>
            <span class="metric-link">Browse teachers <b aria-hidden="true">→</b></span>
        </a>
        <a class="metric-card metric-amber" href="{{ route('parents.index') }}">
            <span class="metric-icon metric-icon-amber" aria-hidden="true">PT</span>
            <span class="metric-label">Parents</span>
            <strong>{{ number_format($parentCount) }}</strong>
            <span class="metric-link">Browse parents <b aria-hidden="true">→</b></span>
        </a>
        <a class="metric-card metric-blue" href="{{ route('subject.index') }}">
            <span class="metric-icon metric-icon-blue" aria-hidden="true">CL</span>
            <span class="metric-label">Classes &amp; subjects</span>
            <strong>{{ number_format($classCount) }} <small>/ {{ number_format($subjectCount) }}</small></strong>
            <span class="metric-link">Explore curriculum <b aria-hidden="true">→</b></span>
        </a>
    </div>
</section>

<section class="dashboard-lower">
    <div class="dashboard-panel recent-panel">
        <div class="panel-heading">
            <div>
                <p class="section-kicker">Latest enrolments</p>
                <h3>Recently added students</h3>
            </div>
            <a class="section-link" href="{{ route('student.index') }}">View all <span aria-hidden="true">→</span></a>
        </div>
        @forelse ($recentStudents as $student)
            <a class="student-row" href="{{ route('student.show', $student->id) }}">
                <span class="student-avatar">{{ strtoupper(substr($student->user->name, 0, 1)) }}</span>
                <span class="student-row-main">
                    <strong>{{ $student->user->name }}</strong>
                    <small>{{ $student->user->email }}</small>
                </span>
                <span class="student-class">{{ $student->class->class_name ?? 'Unassigned' }}</span>
                <span class="row-arrow" aria-hidden="true">→</span>
            </a>
        @empty
            <div class="empty-state">
                <strong>No students yet</strong>
                <span>Add your first student to get started.</span>
            </div>
        @endforelse
    </div>

    <aside class="dashboard-panel overview-panel">
        <div class="panel-heading">
            <div>
                <p class="section-kicker">Today</p>
                <h3>Quick actions</h3>
            </div>
            <span class="today-indicator" aria-hidden="true"></span>
        </div>
        <div class="today-summary">
            <strong>{{ number_format($attendanceToday) }}</strong>
            <span>attendance records logged today</span>
        </div>
        <div class="quick-actions">
            <a href="{{ route('student.create') }}"><span class="quick-action-icon">+</span><span><strong>Add a student</strong><small>Enroll a learner</small></span><b aria-hidden="true">→</b></a>
            <a href="{{ route('teacher.create') }}"><span class="quick-action-icon quick-action-teal">+</span><span><strong>Add a teacher</strong><small>Update your staff</small></span><b aria-hidden="true">→</b></a>
            <a href="{{ route('classes.create') }}"><span class="quick-action-icon quick-action-amber">+</span><span><strong>Create a class</strong><small>Organize learning</small></span><b aria-hidden="true">→</b></a>
        </div>
    </aside>
</section>
