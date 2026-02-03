<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Công nghệ thông tin', 'icon' => 'bi-pc-display'],
            ['name' => 'Marketing', 'icon' => 'bi-megaphone'],
            ['name' => 'Kế toán / Tài chính', 'icon' => 'bi-calculator'],
            ['name' => 'Nhân sự', 'icon' => 'bi-people'],
            ['name' => 'Kinh doanh / Bán hàng', 'icon' => 'bi-cart'],
            ['name' => 'Hành chính / Văn phòng', 'icon' => 'bi-building'],
            ['name' => 'Thiết kế / Đồ họa', 'icon' => 'bi-palette'],
            ['name' => 'Xây dựng / Kiến trúc', 'icon' => 'bi-building-add'],
            ['name' => 'Y tế / Dược phẩm', 'icon' => 'bi-hospital'],
            ['name' => 'Giáo dục / Đào tạo', 'icon' => 'bi-mortarboard'],
            ['name' => 'Du lịch / Nhà hàng / Khách sạn', 'icon' => 'bi-airplane'],
            ['name' => 'Vận tải / Logistics', 'icon' => 'bi-truck'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'icon' => $category['icon'],
                'is_active' => true,
            ]);
        }
    }
}
