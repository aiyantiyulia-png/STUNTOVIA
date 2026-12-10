<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('narrative_templates', function (Blueprint $table) {
            $table->dropForeign(['recommendation_id']);
            $table->dropColumn('recommendation_id');
        });

        Schema::table('narrative_templates', function (Blueprint $table) {
            $table->string('type')->default('normal')->change();
        });
    }

    public function down(): void
    {
        Schema::table('narrative_templates', function (Blueprint $table) {
            $table->enum('type', ['opening', 'closing'])->default('opening')->change();
            $table->foreignId('recommendation_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });
    }
};