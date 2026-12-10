
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_recommendations', function (Blueprint $table) {
            $table->id();

            // Kategori hasil Z-score
            $table->string('category_key');

            // Isi rekomendasi
            $table->string('title');
            $table->text('description');
            $table->text('action')->nullable();

            // Status dan urutan rekomendasi
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['category_key', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_recommendations');
    }
};
