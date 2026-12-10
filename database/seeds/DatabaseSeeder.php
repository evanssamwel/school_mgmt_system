<?php

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $admin = User::updateOrCreate(
            ['email' => 'admin@demo.com'],
            [
            'name'          => 'Admin',
            'password'      => bcrypt('12345678'),
            'created_at'    => date("Y-m-d H:i:s")
            ]
        );
        $admin->assignRole('Admin');

        $demoTeacher = User::updateOrCreate(
            ['email' => 'teacher@demo.com'],
            [
            'name'          => 'Teacher',
            'password'      => bcrypt('12345678'),
            'created_at'    => date("Y-m-d H:i:s")
            ]
        );
        $demoTeacher->assignRole('Teacher');

        $demoParent = User::updateOrCreate(
            ['email' => 'parent@demo.com'],
            [
            'name'          => 'Parent',
            'password'      => bcrypt('12345678'),
            'created_at'    => date("Y-m-d H:i:s")
            ]
        );
        $demoParent->assignRole('Parent');

        $demoStudent = User::updateOrCreate(
            ['email' => 'student@demo.com'],
            [
            'name'          => 'Student',
            'password'      => bcrypt('12345678'),
            'created_at'    => date("Y-m-d H:i:s")
            ]
        );
        $demoStudent->assignRole('Student');

        $now = date('Y-m-d H:i:s');

        DB::table('teachers')->updateOrInsert(
            ['user_id' => $demoTeacher->id],
            [
                'gender' => 'male',
                'phone' => '0123456789',
                'dateofbirth' => '1993-04-11',
                'current_address' => 'Dhaka-1215',
                'permanent_address' => 'Dhaka-1215',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $demoTeacherRecord = DB::table('teachers')->where('user_id', $demoTeacher->id)->first();

        DB::table('parents')->updateOrInsert(
            ['user_id' => $demoParent->id],
            [
                'gender' => 'male',
                'phone' => '0123456789',
                'current_address' => 'Dhaka-1215',
                'permanent_address' => 'Dhaka-1215',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $demoParentRecord = DB::table('parents')->where('user_id', $demoParent->id)->first();

        $teacherProfiles = [
            ['name' => 'Amina Hassan', 'email' => 'amina.hassan@demo.com', 'gender' => 'female', 'phone' => '01710000001', 'dob' => '1988-06-14'],
            ['name' => 'James Mwangi', 'email' => 'james.mwangi@demo.com', 'gender' => 'male', 'phone' => '01710000002', 'dob' => '1990-09-22'],
            ['name' => 'Grace Njeri', 'email' => 'grace.njeri@demo.com', 'gender' => 'female', 'phone' => '01710000003', 'dob' => '1992-02-08'],
        ];

        $teacherRecords = [];
        foreach ($teacherProfiles as $profile) {
            $user = User::updateOrCreate(
                ['email' => $profile['email']],
                ['name' => $profile['name'], 'password' => bcrypt('12345678'), 'created_at' => $now]
            );
            $user->assignRole('Teacher');

            DB::table('teachers')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'gender' => $profile['gender'],
                    'phone' => $profile['phone'],
                    'dateofbirth' => $profile['dob'],
                    'current_address' => 'Nairobi',
                    'permanent_address' => 'Nairobi',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $teacherRecords[] = DB::table('teachers')->where('user_id', $user->id)->first();
        }

        $gradeDefinitions = [
            ['numeric' => 1, 'name' => 'One', 'description' => 'Primary class one', 'teacher' => $demoTeacherRecord],
            ['numeric' => 2, 'name' => 'Two', 'description' => 'Primary class two', 'teacher' => $teacherRecords[0]],
            ['numeric' => 3, 'name' => 'Three', 'description' => 'Primary class three', 'teacher' => $teacherRecords[1]],
        ];

        $gradeRecords = [];
        foreach ($gradeDefinitions as $grade) {
            DB::table('grades')->updateOrInsert(
                ['class_numeric' => $grade['numeric']],
                [
                    'teacher_id' => $grade['teacher']->id,
                    'class_name' => $grade['name'],
                    'class_description' => $grade['description'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $gradeRecords[] = DB::table('grades')->where('class_numeric', $grade['numeric'])->first();
        }

        $subjectDefinitions = [
            ['name' => 'Mathematics', 'code' => 1001, 'teacher' => $demoTeacherRecord, 'description' => 'Numbers, operations, geometry and problem solving'],
            ['name' => 'English', 'code' => 1002, 'teacher' => $teacherRecords[0], 'description' => 'Reading, writing, grammar and speaking'],
            ['name' => 'Science', 'code' => 1003, 'teacher' => $teacherRecords[1], 'description' => 'Scientific concepts and practical investigation'],
            ['name' => 'Social Studies', 'code' => 1004, 'teacher' => $teacherRecords[2], 'description' => 'Community, culture and geography'],
            ['name' => 'Creative Arts', 'code' => 1005, 'teacher' => $teacherRecords[2], 'description' => 'Music, drawing and creative expression'],
        ];

        $subjectRecords = [];
        foreach ($subjectDefinitions as $subject) {
            DB::table('subjects')->updateOrInsert(
                ['subject_code' => $subject['code']],
                [
                    'name' => $subject['name'],
                    'slug' => Str::slug($subject['name']),
                    'teacher_id' => $subject['teacher']->id,
                    'description' => $subject['description'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $subjectRecords[] = DB::table('subjects')->where('subject_code', $subject['code'])->first();
        }

        foreach ($gradeRecords as $grade) {
            foreach ($subjectRecords as $subject) {
                DB::table('grade_subject')->updateOrInsert(
                    ['grade_id' => $grade->id, 'subject_id' => $subject->id],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }
        }

        $parentProfiles = [
            ['name' => 'Peter Otieno', 'email' => 'peter.otieno@demo.com', 'gender' => 'male', 'phone' => '01810000001'],
            ['name' => 'Mary Kamau', 'email' => 'mary.kamau@demo.com', 'gender' => 'female', 'phone' => '01810000002'],
            ['name' => 'Samuel Wanjala', 'email' => 'samuel.wanjala@demo.com', 'gender' => 'male', 'phone' => '01810000003'],
        ];

        $parentRecords = [$demoParentRecord];
        foreach ($parentProfiles as $profile) {
            $user = User::updateOrCreate(
                ['email' => $profile['email']],
                ['name' => $profile['name'], 'password' => bcrypt('12345678'), 'created_at' => $now]
            );
            $user->assignRole('Parent');
            DB::table('parents')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'gender' => $profile['gender'],
                    'phone' => $profile['phone'],
                    'current_address' => 'Nairobi',
                    'permanent_address' => 'Nairobi',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $parentRecords[] = DB::table('parents')->where('user_id', $user->id)->first();
        }

        $studentProfiles = [
            ['name' => 'Liam Otieno', 'email' => 'liam.otieno@demo.com', 'gender' => 'male', 'grade' => 0, 'parent' => 1, 'dob' => '2014-03-12'],
            ['name' => 'Emma Kamau', 'email' => 'emma.kamau@demo.com', 'gender' => 'female', 'grade' => 0, 'parent' => 2, 'dob' => '2014-07-19'],
            ['name' => 'Noah Wanjala', 'email' => 'noah.wanjala@demo.com', 'gender' => 'male', 'grade' => 0, 'parent' => 3, 'dob' => '2014-11-05'],
            ['name' => 'Ava Njeri', 'email' => 'ava.njeri@demo.com', 'gender' => 'female', 'grade' => 1, 'parent' => 1, 'dob' => '2013-01-24'],
            ['name' => 'Ethan Mwangi', 'email' => 'ethan.mwangi@demo.com', 'gender' => 'male', 'grade' => 1, 'parent' => 2, 'dob' => '2013-05-17'],
            ['name' => 'Mia Achieng', 'email' => 'mia.achieng@demo.com', 'gender' => 'female', 'grade' => 1, 'parent' => 3, 'dob' => '2013-09-30'],
            ['name' => 'Lucas Kiptoo', 'email' => 'lucas.kiptoo@demo.com', 'gender' => 'male', 'grade' => 2, 'parent' => 1, 'dob' => '2012-02-13'],
            ['name' => 'Sophia Mutua', 'email' => 'sophia.mutua@demo.com', 'gender' => 'female', 'grade' => 2, 'parent' => 2, 'dob' => '2012-08-21'],
            ['name' => 'Leo Kariuki', 'email' => 'leo.kariuki@demo.com', 'gender' => 'male', 'grade' => 2, 'parent' => 3, 'dob' => '2012-12-09'],
        ];

        $studentRecords = [];
        foreach ($studentProfiles as $index => $profile) {
            $user = User::updateOrCreate(
                ['email' => $profile['email']],
                ['name' => $profile['name'], 'password' => bcrypt('12345678'), 'created_at' => $now]
            );
            $user->assignRole('Student');

            DB::table('students')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'parent_id' => $parentRecords[$profile['parent']]->id,
                    'class_id' => $gradeRecords[$profile['grade']]->id,
                    'roll_number' => ($index % 3) + 1,
                    'gender' => $profile['gender'],
                    'phone' => '0191000000' . ($index + 1),
                    'dateofbirth' => $profile['dob'],
                    'current_address' => 'Nairobi',
                    'permanent_address' => 'Nairobi',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $studentRecords[] = DB::table('students')->where('user_id', $user->id)->first();
        }

        DB::table('students')->updateOrInsert(
            ['user_id' => $demoStudent->id],
            [
                'parent_id' => $demoParentRecord->id,
                'class_id' => $gradeRecords[0]->id,
                'roll_number' => 4,
                'gender' => 'male',
                'phone' => '0123456789',
                'dateofbirth' => '2014-04-11',
                'current_address' => 'Dhaka-1215',
                'permanent_address' => 'Dhaka-1215',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
        $studentRecords[] = DB::table('students')->where('user_id', $demoStudent->id)->first();

        foreach ($studentRecords as $student) {
            $grade = $gradeRecords[array_search($student->class_id, array_map(function ($record) {
                return $record->id;
            }, $gradeRecords))];
            for ($day = 1; $day <= 10; $day++) {
                $date = '2026-12-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                DB::table('attendances')->updateOrInsert(
                    [
                        'class_id' => $grade->id,
                        'student_id' => $student->id,
                        'attendence_date' => $date,
                    ],
                    [
                        'teacher_id' => $grade->teacher_id,
                        'attendence_status' => ($student->id + $day) % 5 !== 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

    }
}
