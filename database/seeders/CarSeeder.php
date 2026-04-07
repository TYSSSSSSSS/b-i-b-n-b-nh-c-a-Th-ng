<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = [
            [
                'make' => 'Porsche',
                'model' => '911 GT3 RS',
                'produced_on' => '2023-05-12',
                'description' => "The 911 GT3 RS is as close to a race car as you can get in a street-legal vehicle. It boasts a naturally aspirated 4.0-liter flat-six engine that screams to 9,000 rpm, delivering 518 horsepower.\n\nAerodynamics play a huge role, producing incredible downforce for track dominance. Carbon fiber components ensure it remains extremely lightweight.",
                'image' => 'https://images.unsplash.com/photo-1503376712351-1cb8f4b01e35?auto=format&fit=crop&q=80&w=1200',
                'price' => 223800
            ],
            [
                'make' => 'Ferrari',
                'model' => 'F8 Tributo',
                'produced_on' => '2021-11-20',
                'description' => "The F8 Tributo represents the highest expression of the Prancing Horse's classic two-seater berlinetta. It is a car with unique characteristics and pays homage to the most powerful V8 in Ferrari history.\n\nDelivering 710 hp, it blasts from 0 to 60 mph in just 2.9 seconds.",
                'image' => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?auto=format&fit=crop&q=80&w=1200',
                'price' => 276550
            ],
            [
                'make' => 'Lamborghini',
                'model' => 'Aventador SVJ',
                'produced_on' => '2020-08-15',
                'description' => "The Aventador SVJ is a masterpiece of engineering. With its V12 engine producing 770 CV, it reigns supreme as the pinnacle of Lamborghini V12 super sports cars.\n\nFeatures the ALA 2.0 active aerodynamics system to maximize cornering speed and top speed.",
                'image' => 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&q=80&w=1200',
                'price' => 517770
            ],
            [
                'make' => 'Mercedes-Benz',
                'model' => 'G63 AMG',
                'produced_on' => '2022-03-10',
                'description' => "The G-Class needs no introduction. The G63 AMG combines extreme off-road capability with luxury and an aggressive 577-hp biturbo V8.\n\nInside, you're greeted with rich leather, advanced infotainment, and incredible craftsmanship.",
                'image' => 'https://images.unsplash.com/photo-1520031441872-265e4ff70366?auto=format&fit=crop&q=80&w=1200',
                'price' => 179000
            ],
            [
                'make' => 'McLaren',
                'model' => '720S',
                'produced_on' => '2019-06-25',
                'description' => "Lighter, stronger, faster. The 720S is purposeful and radical. Its twin-turbo 4.0L V8 delivers 710 horsepower.\n\nIts striking design isn't just for show—every curve and air intake serves an aerodynamic purpose.",
                'image' => 'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?auto=format&fit=crop&q=80&w=1200',
                'price' => 299000
            ],
            [
                'make' => 'Aston Martin',
                'model' => 'Valkyrie',
                'produced_on' => '2024-01-05',
                'description' => "An F1 car for the road. The Valkyrie is born from a collaboration with Red Bull Racing. Its hybrid V12 powertrain generates a mind-bending 1139 hp.\n\nA true hypercar with extreme aerodynamics and unparalleled performance.",
                'image' => 'https://images.unsplash.com/photo-1600705663673-4554868de65e?auto=format&fit=crop&q=80&w=1200',
                'price' => 3000000
            ]
        ];

        $mfs = \App\Models\Mf::all();

        foreach ($cars as $car) {
            $car['mf_id'] = $mfs->random()->id;
            Car::create($car);
        }

        Car::factory()->count(10)->create();
    }
}
