<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateCompetencyAssessmentLevels extends Migration
{
    public function up()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE competency_assessments MODIFY achievement_level ENUM('emerging', 'below', 'approaching', 'meeting', 'exceeding') NOT NULL");
        }

        DB::table('competency_assessments')
            ->where('achievement_level', 'emerging')
            ->update(['achievement_level' => 'below']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE competency_assessments MODIFY achievement_level ENUM('below', 'approaching', 'meeting', 'exceeding') NOT NULL");
        }
    }

    public function down()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE competency_assessments MODIFY achievement_level ENUM('emerging', 'below', 'approaching', 'meeting', 'exceeding') NOT NULL");
        }

        DB::table('competency_assessments')
            ->where('achievement_level', 'below')
            ->update(['achievement_level' => 'emerging']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE competency_assessments MODIFY achievement_level ENUM('emerging', 'approaching', 'meeting', 'exceeding') NOT NULL");
        }
    }
}
