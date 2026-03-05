<?php

namespace Database\Seeders\Unites;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unit;
use App\Models\UnitFactory;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected $model = Unit::class;

    public function run(): void
    {
        Unit::factory()->count(10)->create();
    }
}
