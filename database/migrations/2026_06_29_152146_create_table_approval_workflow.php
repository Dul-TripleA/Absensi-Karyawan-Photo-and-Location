<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_workflows', function (Blueprint $table) {

            $table->id();

            $table->foreignId('leave_type_id')
                ->constrained('leave_types')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('step');

            $table->foreignId('division_id')
                ->constrained('divisions')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'leave_type_id',
                'step'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_workflows');
    }
};