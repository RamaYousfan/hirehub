<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        Skill::insert([
            ['name' => 'Laravel'],
            ['name' => 'Vue'],
            ['name' => 'React'],
        ]);
    }
}