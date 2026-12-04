
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();

            // Reporte que analiza la IA
            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();

            // Usuario que solicita la recomendación
            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            // Resultado del análisis
            $table->text('problem');
            $table->json('possible_causes')->nullable();
            $table->text('recommendation');
            $table->json('actions')->nullable();

            // Priorización y seguimiento
            $table->string('priority', 20)->nullable();
            $table->text('validation')->nullable();
            $table->string('status', 20)->default('pending');

            $table->timestamps();

            $table->index('report_id');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
