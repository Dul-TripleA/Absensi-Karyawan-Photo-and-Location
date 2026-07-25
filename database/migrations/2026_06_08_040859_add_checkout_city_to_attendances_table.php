<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('checkout_city')->nullable()->after('check_out_time');
            $table->decimal('checkout_latitude', 10, 8)->nullable()->after('checkout_city');
            $table->decimal('checkout_longitude', 11, 8)->nullable()->after('checkout_latitude');
            $table->longText('daily_report')->nullable()->after('checkout_longitude');
            $table->set('status', ['checkin', 'checkout'])->default('checkin')->after('daily_report');
            $table->foreignId('id_work_type')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'checkout_city',
                'checkout_latitude',
                'checkout_longitude',
                'daily_report',
                'status',
                'id_work_type',
            ]);
        });
    }
};
