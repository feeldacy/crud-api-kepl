<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::create(['status_name' => 'Pending']);
        Status::create(['status_name' => 'In Progress']);
        Status::create(['status_name' => 'Completed']);
        Status::create(['status_name' => 'Overdue']);
        Status::create(['status_name' => 'Cancelled']);
    }
}
