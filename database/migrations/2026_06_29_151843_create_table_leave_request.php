<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();

            $table->string('employee_code');

            $table->foreignId('leave_type_id')
                ->constrained('leave_types')
                ->cascadeOnDelete();

            $table->string('other_leave_type')->nullable();

            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');

            $table->string('replacement_employee');
            $table->string('emergency_contact');
            $table->text('emergency_address');
            $table->text('reason');

            $table->string('medical_attachment')->nullable();
            $table->string('signature');

            // posisi approval saat ini
            $table->unsignedTinyInteger('current_step')->default(1);

            $table->enum('status', [
                'Pending',
                'Approved',
                'Rejected',
                'Cancelled'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};