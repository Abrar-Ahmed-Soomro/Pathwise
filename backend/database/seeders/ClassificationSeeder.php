<?php

namespace Database\Seeders;

use App\Models\Classification;
use Illuminate\Database\Seeder;

class ClassificationSeeder extends Seeder
{
    public function run(): void
    {
        $classifications = ['Frontend', 'Backend', 'DevOps', 'Data', 'Soft Skills'];

        foreach ($classifications as $name) {
            Classification::firstOrCreate(['name' => $name]);
        }
    }
}
