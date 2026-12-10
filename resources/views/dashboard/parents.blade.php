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
                    @if ($child->senior_school_pathway)
                        <div>
                            <span>Senior School pathway</span>
                            <strong>{{ [
                                'stem' => 'STEM',
                                'social_sciences' => 'Social Sciences',
                                'arts_sports_science' => 'Arts and Sports Science',
                            ][$child->senior_school_pathway] ?? 'Not selected' }}</strong>
                        </div>
                    @endif
                </div>
                <div class="mt-4 border-t border-gray-200 pt-4">
                    <h4 class="text-sm font-semibold text-gray-700">Recent learning progress</h4>
                    @forelse ($child->competencyAssessments->take(3) as $assessment)
                        <div class="mt-3 text-sm">
                            <div class="flex flex-wrap justify-between gap-1">
                                <strong>{{ optional($assessment->subject)->name ?? 'Former subject' }} · {{ $assessment->strand }}</strong>
                                <span class="text-xs font-semibold text-indigo-700">
                                    {{ [
                                        'below' => 'Below Expectations',
                                        'approaching' => 'Approaching Expectations',
                                        'meeting' => 'Meeting Expectations',
                                        'exceeding' => 'Exceeding Expectations',
                                    ][$assessment->achievement_level] }}
                                </span>
                            </div>
                            <p class="text-gray-600">{{ $assessment->learning_outcome }}</p>
                            <p class="text-xs text-gray-500">{{ $assessment->term }}, {{ $assessment->school_year }}</p>
                            @if ($assessment->next_steps)
                                <p class="mt-1 text-gray-600"><strong>Next steps:</strong> {{ $assessment->next_steps }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="mt-2 text-sm text-gray-500">No assessments recorded yet.</p>
                    @endforelse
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
