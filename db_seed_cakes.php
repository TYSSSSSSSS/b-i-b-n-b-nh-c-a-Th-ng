<?php
use App\Models\Food;

Food::truncate(); // Reset table

$cakes = [
    [
        'name' => 'Strawberry Shortcake',
        'price' => 150000,
        'old_price' => 180000,
        'category' => 'Bánh kem',
        'image' => 'assets/dest/images/cakes/cake1.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Chocolate Mousse Cake',
        'price' => 200000,
        'old_price' => 250000,
        'category' => 'Bánh kem',
        'image' => 'assets/dest/images/cakes/cake1.png', // using same image for now
         'created_at' => now(),
         'updated_at' => now(),
    ],
    [
        'name' => 'Matcha Crepe Cake',
        'price' => 180000,
        'old_price' => 0,
        'category' => 'Bánh crepe',
        'image' => 'assets/dest/images/cakes/cake1.png',
         'created_at' => now(),
         'updated_at' => now(),
    ],
    [
        'name' => 'Red Velvet Cupcake',
        'price' => 45000,
        'old_price' => 50000,
        'category' => 'Cupcake',
        'image' => 'assets/dest/images/cakes/cake1.png',
         'created_at' => now(),
         'updated_at' => now(),
    ]
];

Food::insert($cakes);
echo "Seeded cakes successfully.\n";
