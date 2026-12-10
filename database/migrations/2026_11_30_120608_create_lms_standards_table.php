
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lms_standards', function (Blueprint $table) {
            $table->id();

            // Jenis kelamin: L = Laki-laki, P = Perempuan
            $table->enum('gender', ['L', 'P']);

            // Umur anak dalam hari
            $table->unsignedSmallInteger('day');

            // Parameter LMS
            $table->decimal('l_value', 10, 6);
            $table->decimal('m_value', 10, 4);
            $table->decimal('s_value', 10, 6);

            $table->timestamps();

            // Setiap umur dan jenis kelamin hanya memiliki satu referensi
            $table->unique(['gender', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_standards');
    }
};
