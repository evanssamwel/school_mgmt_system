<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompetencyAssessmentsTable extends Migration
{
    public function up()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('senior_school_pathway')->nullable();
        });

        Schema::create('competency_assessments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('student_id')->index();
            $table->unsignedBigInteger('class_id')->index();
            $table->unsignedBigInteger('subject_id')->index();
            $table->unsignedBigInteger('recorded_by')->index();
            $table->unsignedSmallInteger('school_year');
            $table->string('term', 10);
            $table->date('assessment_date');
            $table->string('strand');
            $table->string('learning_outcome');
            $table->enum('achievement_level', [
                'emerging',
                'approaching',
                'meeting',
                'exceeding',
            ]);
            $table->text('evidence')->nullable();
            $table->text('next_steps')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'school_year', 'term']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('competency_assessments');

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('senior_school_pathway');
        });
    }
}
