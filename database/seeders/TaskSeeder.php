<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'Belajar Laravel API',
            'description' => 'Mempelajari cara membuat REST API dengan Laravel',
            'status' => 'pending',
        ]);

        Task::create([
            'title' => 'Membuat Task Tracker',
            'description' => 'Membuat aplikasi manajemen task sederhana',
            'status' => 'completed',
        ]);

        Task::create([
            'title' => 'Integrasi dengan Frontend',
            'description' => 'Menghubungkan API dengan tampilan frontend',
            'status' => 'pending',
        ]);
    }
}
