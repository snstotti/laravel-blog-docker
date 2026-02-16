<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TasksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('tasks')->insert([
            'title' => 'Первая задача',
            'description' => 'Тестовое описание',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
