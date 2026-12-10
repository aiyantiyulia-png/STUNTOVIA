
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_standards', function (Blueprint $table) {
            $table->id();

            // Indikator: weight_for_age atau weight_for_height
            $table->enum('indicator', [
                'weight_for_age',
                'weight_for_height'
            ]);

            // Jenis kelamin
            $table->enum('gender', ['L', 'P']);

            // Umur (hari) untuk BB/U atau tinggi badan (cm) untuk BB/TB
            $table->decimal('measurement', 8, 2);

            // Parameter LMS WHO
            $table->decimal('l_value', 10, 6);
            $table->decimal('m_value', 10, 4);
            $table->decimal('s_value', 10, 6);

            $table->timestamps();

            // Mencegah referensi ganda
            $table->unique(
                ['indicator', 'gender', 'measurement'],
                'growth_standards_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_standards');
    }
};
