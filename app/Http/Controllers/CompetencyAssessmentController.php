<?php

namespace App\Http\Controllers;

use App\CompetencyAssessment;
use App\Grade;
use App\Student;
use App\Subject;
use App\Teacher;
use Illuminate\Http\Request;

class CompetencyAssessmentController extends Controller
{
    private $achievementLevels = [
        'below',
        'approaching',
        'meeting',
        'exceeding',
    ];

    public function index()
    {
        $user = auth()->user();
        $assessmentsQuery = CompetencyAssessment::with([
            'student.user',
            'class',
            'subject',
            'recorder',
        ])->latest('assessment_date')->latest('id');

        if ($user->hasRole('Teacher')) {
            $teacher = Teacher::where('user_id', $user->id)->firstOrFail();
            $assessmentsQuery->where(function ($query) use ($teacher) {
                $query->whereHas('class', function ($classQuery) use ($teacher) {
                    $classQuery->where('teacher_id', $teacher->id);
                })->orWhereHas('subject', function ($subjectQuery) use ($teacher) {
                    $subjectQuery->where('teacher_id', $teacher->id);
                });
            });
        }

        $assessments = $assessmentsQuery->paginate(15);

        return view('assessments.index', compact('assessments'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $classesQuery = Grade::with(['students.user', 'subjects']);

        if ($user->hasRole('Teacher')) {
            $teacher = Teacher::where('user_id', $user->id)->firstOrFail();
            $classesQuery->where(function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id)
                    ->orWhereHas('subjects', function ($subjectQuery) use ($teacher) {
                        $subjectQuery->where('teacher_id', $teacher->id);
                    });
            });
        }

        $classes = $classesQuery->orderBy('class_numeric')->get();
        $subjectOptions = [];

        foreach ($classes as $class) {
            foreach ($class->subjects as $subject) {
                if (!isset($subjectOptions[$subject->id])) {
                    $subjectOptions[$subject->id] = [
                        'subject' => $subject,
                        'class_ids' => [],
                    ];
                }

                $subjectOptions[$subject->id]['class_ids'][] = $class->id;
            }
        }

        $subjects = collect($subjectOptions)->values();
        $selectedClassId = old('class_id', $request->query('class_id'));

        return view('assessments.create', compact('classes', 'subjects', 'selectedClassId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|integer|exists:grades,id',
            'student_id' => 'required|integer|exists:students,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'school_year' => 'required|integer|min:2020|max:' . (date('Y') + 5),
            'term' => 'required|in:Term 1,Term 2,Term 3',
            'assessment_date' => 'required|date',
            'strand' => 'required|string|max:255',
            'learning_outcome' => 'required|string|max:255',
            'achievement_level' => 'required|in:' . implode(',', $this->achievementLevels),
            'evidence' => 'nullable|string|max:5000',
            'next_steps' => 'nullable|string|max:5000',
        ]);

        $class = Grade::with('subjects')->findOrFail($validated['class_id']);
        $student = Student::where('id', $validated['student_id'])
            ->where('class_id', $class->id)
            ->firstOrFail();
        $subject = Subject::findOrFail($validated['subject_id']);

        abort_unless($class->subjects->contains('id', $subject->id), 403);

        $user = auth()->user();
        if ($user->hasRole('Teacher')) {
            $teacher = Teacher::where('user_id', $user->id)->firstOrFail();
            $isClassTeacher = (int) $class->teacher_id === (int) $teacher->id;
            $isSubjectTeacher = (int) $subject->teacher_id === (int) $teacher->id;

            abort_unless($isClassTeacher || $isSubjectTeacher, 403);
        }

        CompetencyAssessment::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'recorded_by' => $user->id,
            'school_year' => $validated['school_year'],
            'term' => $validated['term'],
            'assessment_date' => $validated['assessment_date'],
            'strand' => $validated['strand'],
            'learning_outcome' => $validated['learning_outcome'],
            'achievement_level' => $validated['achievement_level'],
            'evidence' => $validated['evidence'] ?? null,
            'next_steps' => $validated['next_steps'] ?? null,
        ]);

        return redirect()->route('assessments.index')
            ->with('status', 'Learning progress recorded.');
    }
}
