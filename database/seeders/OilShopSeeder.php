<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OilShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Nhớt Xe Ga', 'slug' => 'nhot-xe-ga', 'description' => 'Các loại nhớt dành cho xe tay ga.'],
            ['name' => 'Nhớt Xe Số', 'slug' => 'nhot-xe-so', 'description' => 'Các loại nhớt dành cho xe số và xe côn tay.'],
            ['name' => 'Phụ Gia', 'slug' => 'phu-gia', 'description' => 'Các loại phụ gia vệ sinh động cơ, buồng đốt.'],
            ['name' => 'Nước Làm Mát', 'slug' => 'nuoc-lam-mat', 'description' => 'Dung dịch làm mát động cơ cao cấp.'],
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::create($cat);
        }

        $xeGa = \App\Models\Category::where('slug', 'nhot-xe-ga')->first();
        $xeSo = \App\Models\Category::where('slug', 'nhot-xe-so')->first();

        $products = [
            [
                'category_id' => $xeGa->id,
                'name' => 'Motul Scooter Power LE 5W40',
                'slug' => 'motul-scooter-power-le-5w40',
                'price' => 185000,
                'discount_price' => 165000,
                'is_new' => true,
                'is_featured' => true,
                'is_sale' => true,
                'stock' => 50,
                'description' => 'Nhớt tổng hợp 100% dành cho xe tay ga 4 thì.',
                'image' => 'https://example.com/motul-scooter.jpg'
            ],
            [
                'category_id' => $xeSo->id,
                'name' => 'Motul 7100 4T 10W40',
                'slug' => 'motul-7100-4t-10w40',
                'price' => 250000,
                'discount_price' => 230000,
                'is_new' => true,
                'is_featured' => true,
                'is_sale' => false,
                'stock' => 30,
                'description' => 'Nhớt 100% tổng hợp với công nghệ Ester.',
                'image' => 'https://example.com/motul-7100.jpg'
            ],
            [
                'category_id' => $xeSo->id,
                'name' => 'Voltronic XM Blue',
                'slug' => 'voltronic-xm-blue',
                'price' => 450000,
                'discount_price' => null,
                'is_new' => true,
                'is_featured' => false,
                'is_sale' => false,
                'stock' => 20,
                'description' => 'Nhớt cao cấp đa cấp biến thiên.',
                'image' => 'https://example.com/voltronic-xm.jpg'
            ],
            [
                'category_id' => $xeGa->id,
                'name' => 'Voltronic C+ Granturismo',
                'slug' => 'voltronic-c-granturismo',
                'price' => 350000,
                'discount_price' => 320000,
                'is_new' => false,
                'is_featured' => true,
                'is_sale' => true,
                'stock' => 15,
                'description' => 'Nhớt tổng hợp cao cấp cho xe ga hiện đại.',
                'image' => 'https://example.com/voltronic-c.jpg'
            ],
        ];

        $moreProducts = [
            [
                'category_id' => $xeGa->id,
                'name' => 'Liqui Moly Molygen 5W30',
                'slug' => 'liqui-moly-molygen-5w30',
                'price' => 320000,
                'discount_price' => 295000,
                'is_new' => true,
                'is_featured' => true,
                'is_sale' => true,
                'stock' => 25,
                'description' => 'Nhớt tổng hợp đặc biệt với phụ gia Molygen chống mài mòn.',
                'image' => 'https://example.com/liqui-moly.jpg'
            ],
            [
                'category_id' => $xeSo->id,
                'name' => 'Fuchs Silkolene Pro 4 10W40',
                'slug' => 'fuchs-silkolene-pro-4',
                'price' => 310000,
                'discount_price' => 280000,
                'is_new' => false,
                'is_featured' => true,
                'is_sale' => true,
                'stock' => 40,
                'description' => 'Nhớt 100% Ester tổng hợp cho xe phân khối lớn.',
                'image' => 'https://example.com/fuchs.jpg'
            ],
            [
                'category_id' => \App\Models\Category::where('slug', 'phu-gia')->first()->id,
                'name' => 'Bluechem Fuel System Cleaner',
                'slug' => 'bluechem-cleaner',
                'price' => 120000,
                'discount_price' => null,
                'is_new' => true,
                'is_featured' => false,
                'is_sale' => false,
                'stock' => 100,
                'description' => 'Phụ gia vệ sinh hệ thống nhiên liệu cực mạnh.',
                'image' => 'https://example.com/bluechem.jpg'
            ],
            [
                'category_id' => \App\Models\Category::where('slug', 'nuoc-lam-mat')->first()->id,
                'name' => 'Liqui Moly Coolant Ready to Use',
                'slug' => 'liqui-moly-coolant',
                'price' => 220000,
                'discount_price' => 190000,
                'is_new' => false,
                'is_featured' => true,
                'is_sale' => true,
                'stock' => 60,
                'description' => 'Nước làm mát cao cấp pha sẵn.',
                'image' => 'https://example.com/coolant.jpg'
            ],
        ];

        foreach (array_merge($products, $moreProducts) as $prod) {
            \App\Models\Product::create($prod);
        }

        // Add Slides
        $slides = [
            [
                'title' => 'Chăm sóc xe chuyên nghiệp',
                'description' => 'Dịch vụ thay nhớt và bảo dưỡng định kỳ với phụ tùng chính hãng.',
                'image' => 'https://example.com/slide1.jpg',
                'link' => '/category/nhot-xe-ga',
                'status' => true
            ],
            [
                'title' => 'Khuyến mãi hè rực rỡ',
                'description' => 'Giảm giá lên đến 20% cho tất cả các dòng nhớt Motul.',
                'image' => 'https://example.com/slide2.jpg',
                'link' => '/category/nhot-xe-so',
                'status' => true
            ],
        ];

        foreach ($slides as $slide) {
            \App\Models\Slide::create($slide);
        }

        // Add Coupons
        \App\Models\Coupon::create([
            'code' => 'TYS20',
            'type' => 'fixed',
            'value' => 20000,
            'expiry_date' => now()->addMonths(1),
        ]);

        // Add admin user
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'Ty24092006@gmail.com',
            'password' => bcrypt('admin123'),
            'is_admin' => true,
        ]);

        // Add regular user
        \App\Models\User::create([
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'password' => bcrypt('user123'),
            'is_admin' => false,
        ]);
    }
}
