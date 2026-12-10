<section class="dashboard-section">
    <div class="section-heading">
        <div>
            <p class="section-kicker">Family overview</p>
            <h3>Your children</h3>
        </div>
        <span class="dashboard-date">{{ date('F j, Y') }}</span>
    </div>

    <div class="dashboard-grid dashboard-grid-three">
        <div class="metric-card metric-indigo">
            <span class="metric-icon metric-icon-indigo" aria-hidden="true">CH</span>
            <span class="metric-label">Children</span>
            <strong>{{ number_format($parents->children_count) }}</strong>
            <span class="metric-note">Linked to your account</span>
        </div>
        <div class="metric-card metric-teal">
            <span class="metric-icon metric-icon-teal" aria-hidden="true">SC</span>
            <span class="metric-label">School</span>
            <strong class="metric-word">Learning</strong>
            <span class="metric-note">Stay close to their progress</span>
        </div>
    </div>
</section>

<section class="dashboard-panel family-panel">
    <div class="panel-heading">
        <div>
            <p class="section-kicker">Student profiles</p>
            <h3>Connected children</h3>
        </div>
    </div>

    <div class="family-grid">
        @forelse ($parents->children as $child)
            <article class="family-card">
                <div class="family-card-heading">
                    <span class="student-avatar">{{ strtoupper(substr($child->user->name, 0, 1)) }}</span>
                    <div>
                        <strong>{{ $child->user->name }}</strong>
                        <small>{{ $child->user->email }}</small>
                    </div>
                </div>
                <div class="family-details">
                    <div><span>Class</span><strong>{{ $child->class->class_name ?? 'Not assigned' }}</strong></div>
                    <div><span>Roll number</span><strong>{{ $child->roll_number }}</strong></div>
                    <div><span>Student contact</span><strong>{{ $child->phone }}</strong></div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <strong>No student profiles linked yet</strong>
                <span>Contact the school administrator to connect your child's account.</span>
            </div>
        @endforelse
    </div>
</section>
