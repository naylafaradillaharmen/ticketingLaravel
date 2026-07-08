<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            array(
                'name' => 'Kursus',
                'description' => 'Kursus',
                'price' => 100000,
                'stock' => 10,
                'category_id' => 2,
                'status' => 'published',
                'criteria' => 'grup'
            ),
            array(
                'name' => 'Waterboom',
                'description' => 'Waterboom',
                'price' => 35000,
                'stock' => 20,
                'category_id' => 1,
                'status' => 'published',
                'criteria' => 'grup'
            ),
            array(
                'name' => 'Jungle Land',
                'description' => 'Jungle Land',
                'price' => 150000,
                'stock' => 30,
                'category_id' => 3,
                'status' => 'published',
                'criteria' => 'single'
            ),
        ]);
    }
}
