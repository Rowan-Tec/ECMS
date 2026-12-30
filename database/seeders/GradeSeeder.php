<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        for ($grade = 7; $grade <= 12; $grade++) {
            Grade::updateOrCreate(
                ['grade_number' => $grade],
                [
                    'name' => 'Grade ' . $grade,
                    'is_active' => true,
                ]
            );
        }
    }
}