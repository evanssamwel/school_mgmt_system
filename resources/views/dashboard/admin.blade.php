<div class="dashboard-grid">
    <a class="metric-card metric-indigo" href="{{ route('student.index') }}">
        <span class="metric-label">Students</span>
        <strong>{{ sprintf("%02d", count($students)) }}</strong>
        <span class="metric-link">View students <b aria-hidden="true">→</b></span>
    </a>
    <a class="metric-card metric-teal" href="{{ route('teacher.index') }}">
        <span class="metric-label">Teachers</span>
        <strong>{{ sprintf("%02d", count($teachers)) }}</strong>
        <span class="metric-link">View teachers <b aria-hidden="true">→</b></span>
    </a>
    <a class="metric-card metric-amber" href="{{ route('parents.index') }}">
        <span class="metric-label">Parents</span>
        <strong>{{ sprintf("%02d", count($parents)) }}</strong>
        <span class="metric-link">View parents <b aria-hidden="true">→</b></span>
    </a>
</div>