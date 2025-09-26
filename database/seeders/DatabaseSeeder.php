<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'كاميرات', 'description' => 'احدث الكاميرات', 'imagepath' => 'assets/img/burker2.jpeg'],
            ['id' => 2, 'name' => 'مأكولات', 'description' => '', 'imagepath' => 'assets/img/download (3).jpeg'],
            ['id' => 3, 'name' => 'مكياج', 'description' => '', 'imagepath' => 'assets/img/download (1).jpeg'],
            ['id' => 4, 'name' => 'الكترونيات', 'description' => '', 'imagepath' => 'assets/img/download (2).jpeg'],
            ['id' => 5, 'name' => 'شنط', 'description' => '', 'imagepath' => 'assets/img/download (4).jpeg'],
        ];

        DB::table('categories')->insertOrIgnore($categories);

        for ($i = 1; $i <= 25; $i++) {
            product::create([
                'name' => 'product' . $i,
                'description' => 'this is product' . $i,
                'price' => rand(10, 100),
                'quantity' => rand(1, 50),
                'category_id' => rand(1, 5),
            ]);
        }

        // 👉 Seeder الأدمن
        $this->call(AdminUserSeeder::class);
    }
}
