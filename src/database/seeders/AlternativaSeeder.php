<?php

namespace Database\Seeders;

use App\Models\ALTERNATIVA;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlternativaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ALTERNATIVA::factory()->count(9999)->create();
    }
}
