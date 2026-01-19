<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitsTableSeeder extends Seeder
{
    public function run(): void
    {
        Unit::create(['name' => 'Algorithms']);
        Unit::create(['name' => 'Calculus']);
        Unit::create(['name' => 'Quantum Mechanics']);
    }
}
