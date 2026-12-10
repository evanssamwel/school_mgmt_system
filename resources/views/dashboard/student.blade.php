@php
    $attendanceCount = $student->attendances->count();
    $presentCount = $student->attendances->where('attendence_status', true)->count();
    $attendanceRate = $attendanceCount ? round(($presentCount / $attendanceCount) * 100) : null;
    $subjects = $student->class ? $student->class->subjects : collect();
@endphp

<section class="dashboard-section">
    <div class="section-heading">
        <div>
            <p class="section-kicker">Your learning space</p>
            <h3>Student overview</h3>
        </div>
        <span class="class-pill">
            Class {{ $student->class->class_name ?? 'Not assigned' }}
            @if ($student->senior_school_pathway)
                · {{ [
                    'stem' => 'STEM',
                    'social_sciences' => 'Social Sciences',
                    'arts_sports_science' => 'Arts and Sports Science',
                ][$student->senior_school_pathway] ?? '' }}
            @endif
        </span>
    </div>

    <div class="dashboard-grid dashboard-grid-three">
        <div class="metric-card metric-indigo">
            <span class="metric-icon metric-icon-indigo" aria-hidden="true">RN</span>
            <span class="metric-label">Roll number</span>
            <strong>{{ sprintf('%02d', $student->roll_number) }}</strong>
            <span class="metric-note">Your class number</span>
        </div>
        <div class="metric-card metric-teal">
            <span class="metric-icon metric-icon-teal" aria-hidden="true">SB</span>
            <span class="metric-label">Subjects</span>
            <strong>{{ $student->class ? $student->class->subjects->count() : 0 }}</strong>
            <span class="metric-note">On your timetable</span>
        </div>
        <div class="metric-card metric-amber">
            <span class="metric-icon metric-icon-amber" aria-hidden="true">AT</span>
            <span class="metric-label">Attendance</span>
            <strong>{{ $attendanceRate === null ? '--' : $attendanceRate . '%' }}</strong>
            <span class="metric-note">{{ $presentCount }} of {{ $attendanceCount }} recorded days present</span>
        </div>
    </div>
</section>

<section class="dashboard-lower student-lower">
    <div class="dashboard-panel">
        <div class="panel-heading">
            <div>
                <p class="section-kicker">Keep learning</p>
                <h3>Your subjects</h3>
            </div>
        </div>
        <div class="subject-list">
            @forelse ($subjects as $subject)
                <div class="subject-row">
                    <span class="subject-code">{{ $subject->subject_code }}</span>
                    <span><strong>{{ $subject->name }}</strong><small>Teacher: {{ $subject->teacher->user->name ?? 'To be assigned' }}</small></span>
                </div>
            @empty
                <div class="empty-state">
                    <strong>No subjects available</strong>
                    <span>Your class subjects will appear here.</span>
                </div>
            @endforelse
        </div>
    </div>

    <div class="dashboard-panel">
        <div class="panel-heading">
            <div>
                <p class="section-kicker">Recent records</p>
                <h3>Attendance history</h3>
            </div>
        </div>
        <div class="attendance-list">
            @forelse ($student->attendances->take(6) as $attendance)
                <div class="attendance-row">
                    <span class="attendance-date">{{ \Carbon\Carbon::parse($attendance->attendence_date)->format('M j') }}</span>
                    <span class="attendance-teacher">{{ $attendance->teacher->user->name ?? 'School staff' }}</span>
                    @if ($attendance->attendence_status)
                        <span class="attendance-status status-present">Present</span>
                    @else
                        <span class="attendance-status status-absent">Absent</span>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    <strong>No attendance records yet</strong>
                    <span>Your attendance will show here once it is recorded.</span>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="dashboard-panel mt-6">
    <div class="panel-heading">
        <div>
            <p class="section-kicker">Competency-based learning</p>
            <h3>Recent learning progress</h3>
        </div>
    </div>
    <div class="divide-y divide-gray-200">
        @forelse ($student->competencyAssessments->take(5) as $assessment)
            <article class="py-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <strong>{{ optional($assessment->subject)->name ?? 'Former subject' }}</strong>
                        <p class="text-sm text-gray-600">{{ $assessment->strand }} · {{ $assessment->learning_outcome }}</p>
                    </div>
                    <span class="rounded bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                        {{ [
                            'below' => 'Below Expectations',
                            'approaching' => 'Approaching Expectations',
                            'meeting' => 'Meeting Expectations',
                            'exceeding' => 'Exceeding Expectations',
                        ][$assessment->achievement_level] }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-gray-500">{{ $assessment->term }}, {{ $assessment->school_year }} · {{ $assessment->assessment_date->format('M j, Y') }}</p>
                @if ($assessment->evidence)
                    <p class="mt-2 text-sm text-gray-700"><strong>Observation:</strong> {{ $assessment->evidence }}</p>
                @endif
                @if ($assessment->next_steps)
                    <p class="mt-1 text-sm text-gray-700"><strong>Next steps:</strong> {{ $assessment->next_steps }}</p>
                @endif
            </article>
        @empty
            <div class="empty-state">
                <strong>No learning progress recorded yet</strong>
                <span>Your teacher's competency assessments will appear here.</span>
            </div>
        @endforelse
    </div>
</section>

<section class="student-support">
    <div>
        <p class="section-kicker">Need a hand?</p>
        <h3>Keep your school details up to date</h3>
        <p>Your parent or guardian is {{ $student->parent->user->name ?? 'linked to your account' }}.</p>
    </div>
    <a class="button-primary" href="{{ route('profile') }}">View your profile <span aria-hidden="true">→</span></a>
</section>
