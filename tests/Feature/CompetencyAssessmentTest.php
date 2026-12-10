<?php

namespace Tests\Feature;

use App\CompetencyAssessment;
use App\Grade;
use App\Parents;
use App\Student;
use App\Subject;
use App\Teacher;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Http\Middleware\VerifyCsrfToken;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class CompetencyAssessmentTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(VerifyCsrfToken::class);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_teacher_can_record_progress_for_an_assigned_learner_and_subject()
    {
        $teacher = $this->createTeacher('teacher-assessment@example.test');
        $class = $this->createClass($teacher, 'Grade 7');
        $subject = $this->createSubject($teacher, 'Mathematics');
        $class->subjects()->attach($subject->id);
        $student = $this->createStudent($class, 'learner-assessment@example.test');

        $response = $this->actingAs($teacher->user)->post(route('assessments.store'), [
            'class_id' => $class->id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'school_year' => date('Y'),
            'term' => 'Term 1',
            'assessment_date' => date('Y-m-d'),
            'strand' => 'Numbers',
            'learning_outcome' => 'Applies multiplication to solve practical problems',
            'achievement_level' => 'meeting',
            'evidence' => 'Solved the class activity independently.',
            'next_steps' => 'Practise multi-step word problems.',
        ]);

        $response->assertRedirect(route('assessments.index'));
        $this->assertDatabaseHas('competency_assessments', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'recorded_by' => $teacher->user_id,
            'achievement_level' => 'meeting',
        ]);
    }

    public function test_teacher_cannot_record_progress_for_an_unassigned_class()
    {
        $teacher = $this->createTeacher('teacher-unassigned@example.test');
        $otherTeacher = $this->createTeacher('teacher-owner@example.test');
        $class = $this->createClass($otherTeacher, 'Grade 8');
        $subject = $this->createSubject($otherTeacher, 'Science');
        $class->subjects()->attach($subject->id);
        $student = $this->createStudent($class, 'learner-unassigned@example.test');

        $response = $this->actingAs($teacher->user)->post(route('assessments.store'), [
            'class_id' => $class->id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'school_year' => date('Y'),
            'term' => 'Term 1',
            'assessment_date' => date('Y-m-d'),
            'strand' => 'Investigation',
            'learning_outcome' => 'Uses evidence to explain observations',
            'achievement_level' => 'meeting',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('competency_assessments', [
            'student_id' => $student->id,
            'learning_outcome' => 'Uses evidence to explain observations',
        ]);
    }

    public function test_assessment_rejects_levels_outside_the_cbe_scale()
    {
        $teacher = $this->createTeacher('teacher-invalid-level@example.test');
        $class = $this->createClass($teacher, 'Grade 9');
        $subject = $this->createSubject($teacher, 'Integrated Science');
        $class->subjects()->attach($subject->id);
        $student = $this->createStudent($class, 'learner-invalid-level@example.test');

        $response = $this->actingAs($teacher->user)->post(route('assessments.store'), [
            'class_id' => $class->id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'school_year' => date('Y'),
            'term' => 'Term 1',
            'assessment_date' => date('Y-m-d'),
            'strand' => 'Investigation',
            'learning_outcome' => 'Uses evidence to explain observations',
            'achievement_level' => 'emerging',
        ]);

        $response->assertSessionHasErrors('achievement_level');
        $this->assertDatabaseMissing('competency_assessments', [
            'student_id' => $student->id,
            'achievement_level' => 'emerging',
        ]);
    }

    public function test_parent_dashboard_only_shows_assessments_for_their_children()
    {
        $parentUser = $this->createUser('parent-assessment@example.test');
        $parentUser->assignRole($this->role('Parent'));
        $parent = Parents::create([
            'user_id' => $parentUser->id,
            'gender' => 'female',
            'phone' => '0712345678',
            'current_address' => 'Nairobi',
            'permanent_address' => 'Nairobi',
        ]);

        $teacher = $this->createTeacher('teacher-report@example.test');
        $class = $this->createClass($teacher, 'Grade 6');
        $subject = $this->createSubject($teacher, 'English');
        $class->subjects()->attach($subject->id);
        $ownChild = $this->createStudent($class, 'own-child-assessment@example.test', $parent);
        $otherChild = $this->createStudent($class, 'other-child-assessment@example.test');

        $this->createAssessment($ownChild, $class, $subject, $teacher->user, 'Own learner outcome');
        $this->createAssessment($otherChild, $class, $subject, $teacher->user, 'Unrelated learner outcome');

        $response = $this->actingAs($parentUser)->get(route('home'));

        $response->assertOk()
            ->assertSee('Own learner outcome')
            ->assertDontSee('Unrelated learner outcome');
        $this->get(route('assessments.index'))->assertForbidden();

        $studentUser = User::findOrFail($ownChild->user_id);
        $studentResponse = $this->actingAs($studentUser)->get(route('home'));

        $studentResponse->assertOk()
            ->assertSee('Own learner outcome')
            ->assertDontSee('Unrelated learner outcome');
    }

    private function role($name)
    {
        return Role::firstOrCreate([
            'name' => $name,
            'guard_name' => 'web',
        ]);
    }

    private function createUser($email)
    {
        return User::create([
            'name' => 'Test User',
            'email' => $email,
            'password' => bcrypt('password'),
        ]);
    }

    private function createTeacher($email)
    {
        $user = $this->createUser($email);
        $user->assignRole($this->role('Teacher'));

        $teacher = Teacher::create([
            'user_id' => $user->id,
            'gender' => 'female',
            'phone' => '0712345678',
            'dateofbirth' => '1990-01-01',
            'current_address' => 'Nairobi',
            'permanent_address' => 'Nairobi',
        ]);
        $teacher->setRelation('user', $user);

        return $teacher;
    }

    private function createClass(Teacher $teacher, $name)
    {
        return Grade::create([
            'teacher_id' => $teacher->id,
            'class_numeric' => random_int(1, 100000),
            'class_name' => $name,
            'class_description' => 'Assessment test class',
        ]);
    }

    private function createSubject(Teacher $teacher, $name)
    {
        return Subject::create([
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)),
            'subject_code' => random_int(1, 100000),
            'teacher_id' => $teacher->id,
            'description' => 'Assessment test subject',
        ]);
    }

    private function createStudent(Grade $class, $email, Parents $parent = null)
    {
        if (!$parent) {
            $parentUser = $this->createUser('parent-' . $email);
            $parentUser->assignRole($this->role('Parent'));
            $parent = Parents::create([
                'user_id' => $parentUser->id,
                'gender' => 'female',
                'phone' => '0712345678',
                'current_address' => 'Nairobi',
                'permanent_address' => 'Nairobi',
            ]);
        }

        $user = $this->createUser($email);
        $user->assignRole($this->role('Student'));

        return Student::create([
            'user_id' => $user->id,
            'parent_id' => $parent->id,
            'class_id' => $class->id,
            'roll_number' => random_int(1, 100000),
            'gender' => 'female',
            'phone' => '0712345678',
            'dateofbirth' => '2014-01-01',
            'current_address' => 'Nairobi',
            'permanent_address' => 'Nairobi',
        ]);
    }

    private function createAssessment(Student $student, Grade $class, Subject $subject, User $recorder, $outcome)
    {
        return CompetencyAssessment::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'recorded_by' => $recorder->id,
            'school_year' => date('Y'),
            'term' => 'Term 1',
            'assessment_date' => date('Y-m-d'),
            'strand' => 'Reading',
            'learning_outcome' => $outcome,
            'achievement_level' => 'meeting',
        ]);
    }
}
