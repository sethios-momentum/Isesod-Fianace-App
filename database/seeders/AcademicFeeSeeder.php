<?php

namespace Database\Seeders;

use App\Models\AcademicFee;
use Illuminate\Database\Seeder;

class AcademicFeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected $model = AcademicFee::class;

    public function run(): void
    {
        //

        AcademicFee::factory()->count(10)->create();
    }
}
