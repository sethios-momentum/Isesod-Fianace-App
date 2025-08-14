<?php

namespace Database\Seeders;

use App\Models\AdministrativeExpence;
use Illuminate\Database\Seeder;

class AdministrativeExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        AdministrativeExpence::factory()->count(20)->create();
    }
}
