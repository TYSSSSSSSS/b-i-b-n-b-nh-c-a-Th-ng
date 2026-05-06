<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;

$updates = [
    1 => 'Phụ tùng máy',
    2 => 'Hệ thống phanh',
    3 => 'Đồ chơi xe',
    4 => 'Hệ thống điện',
    5 => 'Nhông sên dĩa'
];

foreach ($updates as $id => $name) {
    $category = Category::find($id);
    if ($category) {
        $category->name = $name;
        $category->save();
        echo "Updated category $id to $name\n";
    }
}
