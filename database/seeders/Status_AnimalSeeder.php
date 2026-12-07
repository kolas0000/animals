<?php

namespace Database\Seeders;

use App\Models\StatusAnimal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Status_AnimalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusAnimal::insert([
           ['name' => 'В приюте'],
           ['name' => 'Забрали'],

        ]);
    }
}
