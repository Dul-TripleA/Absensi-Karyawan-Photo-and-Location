<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\leaveType;

class LeavePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leave_types = [
            ['leave_type' => 'Cuti Tahunan'],
            ['leave_type' => 'Sakit'],
            ['leave_type' => 'Melahirkan'],
            ['leave_type' => 'CTO'],
            ['leave_type' => 'Cuti Tanpa Gaji'],
            ['leave_type' => 'Lainnya'],
        ];

        foreach ($leave_types as $leave_type) {
            leaveType::create($leave_type);
        }
    }
}
