<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_approvals', function (Blueprint $table) {

            $table->id();

            $table->foreignId('leave_request_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('step');

            $table->foreignId('approver_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('status', [
                'Pending',
                'Approved',
                'Rejected'
            ])->default('Pending');

            $table->text('note')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->unique([
                'leave_request_id',
                'step'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_approvals');
    }
};