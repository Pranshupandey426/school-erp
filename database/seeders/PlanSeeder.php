<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run()
    {
        Plan::create([
            'name' => 'Basic',
            'max_students' => 100,
            'max_staff' => 10,
            'max_classes' => 5,
            'price' => 999
        ]);

        Plan::create([
            'name' => 'Standard',
            'max_students' => 300,
            'max_staff' => 30,
            'max_classes' => 15,
            'price' => 1999
        ]);

        Plan::create([
            'name' => 'Premium',
            'max_students' => 1000,
            'max_staff' => 100,
            'max_classes' => 50,
            'price' => 4999
        ]);
    }
}