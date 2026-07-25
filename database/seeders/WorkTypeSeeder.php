<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkType;

class WorkTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workTypes = [
            ['work_type' => 'Work From Office (WFO)'],
            ['work_type' => 'Work From Home (WFH)'],
            ['work_type' => 'Business Trip'],
            ['work_type' => 'Field Work'],
            ['work_type' => 'Emergency Response'],
        ];

        foreach ($workTypes as $workType) {
            WorkType::create($workType);
        }

        
    }
}