<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        $tables = [
            'assessment_answers',
            'assessment_results',
            'assessments',
            'cf_rules',
            'criterion_cf_rules',
            'criterion_values',
            'criteria',
            'criterion_categories',
            'stage_recommendations',
            'stages',
            'recommendations',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Tabel SPK lama tidak dibuat ulang secara otomatis.
    }
};
