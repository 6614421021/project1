<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DessertsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('desserts')->insert([
            [
                'name' => 'Chocolate Cake',
                'category' => 'Cake',
                'description' => 'เค้กช็อกโกแลตเข้มข้น',
                'price' => 120,
                'stock' => 20,
                'flavor' => 'Chocolate',
                'size' => 'Medium',
                'calories' => 350,
                'is_available' => true,
                'image' => 'chocolate_cake.jpg',
                'production_date' => '2026-03-01',
                'expiry_date' => '2026-03-05',
                'origin' => 'France',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Strawberry Donut',
                'category' => 'Donut',
                'description' => 'โดนัทสตรอเบอร์รี่หวานหอม',
                'price' => 45,
                'stock' => 50,
                'flavor' => 'Strawberry',
                'size' => 'Small',
                'calories' => 200,
                'is_available' => true,
                'image' => 'strawberry_donut.jpg',
                'production_date' => '2026-03-02',
                'expiry_date' => '2026-03-04',
                'origin' => 'USA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mango Sticky Rice',
                'category' => 'Thai Dessert',
                'description' => 'ข้าวเหนียวมะม่วง',
                'price' => 80,
                'stock' => 30,
                'flavor' => 'Mango',
                'size' => 'Medium',
                'calories' => 250,
                'is_available' => true,
                'image' => 'mango_sticky_rice.jpg',
                'production_date' => '2026-03-01',
                'expiry_date' => '2026-03-03',
                'origin' => 'Thailand',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}