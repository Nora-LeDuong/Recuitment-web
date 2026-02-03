<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            'Hà Nội',
            'TP. Hồ Chí Minh',
            'Đà Nẵng',
            'Hải Phòng',
            'Cần Thơ',
            'Bình Dương',
            'Đồng Nai',
            'Quảng Ninh',
            'Thanh Hóa',
            'Nghệ An',
            'Khánh Hòa',
            'Bà Rịa - Vũng Tàu',
            'Lâm Đồng',
            'Thừa Thiên Huế',
            'Khác',
        ];

        foreach ($locations as $location) {
            Location::create([
                'name' => $location,
                'slug' => Str::slug($location),
                'is_active' => true,
            ]);
        }
    }
}
