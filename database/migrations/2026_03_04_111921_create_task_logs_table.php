<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('task_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            // A task log should be unique per task and date
            $table->unique(['task_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_logs');
    }
};
