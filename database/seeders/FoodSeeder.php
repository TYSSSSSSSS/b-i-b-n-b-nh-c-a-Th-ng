<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        // Truncate existing data to have exactly 7 per category
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('T_food')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categories = ['Hoa quả', 'Thực phẩm khô', 'Thực phẩm hữu cơ', 'Sản phẩm nổi bật'];
        $foodImages = [
            'https://media.istockphoto.com/id/1157946861/photo/red-berry-strawberry-isolated.webp?b=1&s=170667a&w=0&k=20&c=qYtJ_O_G7r4yYn1E-qQ-G88qPjYc5O4j6y432Z8mXlM=',
            'https://media.istockphoto.com/id/524371177/photo/spinach.webp?b=1&s=170667a&w=0&k=20&c=a4I2XmG3E4Z1u9yH6V3u9G6CjK6y7f8T0_A8XQ-wB4M=',
            'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZnJ1aXR8ZW58MHx8MHx8fDA%3D',
            'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8ZnJ1aXR8ZW58MHx8MHx8fDA%3D',
            'https://images.unsplash.com/photo-1528825871115-3581a5387919?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGZydWl0fGVufDB8fDB8fHww',
            'https://media.istockphoto.com/id/183300149/photo/bunch-of-bananas-isolated-on-white.webp?b=1&s=170667a&w=0&k=20&c=L2-1M6M-aZ1H0lX9U4XlM2j1A-4q301U-Wz2E4CqZ8w=',
            'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGZydWl0fGVufDB8fDB8fHww',
            'https://images.unsplash.com/photo-1519996529931-28324d5a630e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTh8fGZydWl0fGVufDB8fDB8fHww',
            'https://media.istockphoto.com/id/175496464/photo/red-apple.webp?b=1&s=170667a&w=0&k=20&c=S0BvA1K_Q-s9M9E0tZ8u_w9J1R9W3mE_9T1X_P6S_V0=',
            'https://media.istockphoto.com/id/1183955681/photo/oranges.webp?b=1&s=170667a&w=0&k=20&c=N5P0yZ_M7V8L4C9O2c4z9b7d5n0F0K4y9W2h9g1A_X8='
        ];

        foreach ($categories as $category) {
            for ($i = 0; $i < 7; $i++) {
                $price = $faker->numberBetween(10, 50) * 1000;
                $old_price = $price + ($faker->numberBetween(5, 15) * 1000);
                DB::table('T_food')->insert([
                    'name' => ucfirst($faker->word) . ' Hữu Cơ',
                    'price' => $price,
                    'old_price' => $old_price, // Optionally nullable occasionally but fine to populate
                    'category' => $category,
                    'image' => $faker->randomElement($foodImages),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
