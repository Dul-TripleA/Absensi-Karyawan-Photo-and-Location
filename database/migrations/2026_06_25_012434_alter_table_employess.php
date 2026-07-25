<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('base_location');
            $table->date('join_date')->nullable()->after('phone');
            $table->softDeletes();
            $table->string('photo')->nullable()->after('join_date');
            $table->date('birth_date')->nullable()->after('photo');
            $table->string('address')->nullable()->after('birth_date');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('phone');
            $table->dropColumn('join_date');
            $table->dropSoftDeletes();
            $table->dropColumn('photo');
            $table->dropColumn('birth_date');
            $table->dropColumn('address');

        });
    }
};
