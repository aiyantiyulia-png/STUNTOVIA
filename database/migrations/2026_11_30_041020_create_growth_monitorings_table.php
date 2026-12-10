
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_monitorings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('child_id')
                ->constrained('children')
                ->onDelete('cascade');

            $table->date('measurement_date');
            $table->decimal('weight_kg', 5, 2);
            $table->decimal('height_cm', 5, 2);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['child_id', 'measurement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_monitorings');
    }
};
