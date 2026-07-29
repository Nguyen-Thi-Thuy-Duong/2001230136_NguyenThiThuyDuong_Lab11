<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DanhMucSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['ten_danh_muc' => 'Công nghệ', 'slug' => 'cong-nghe'],
            ['ten_danh_muc' => 'Lập trình', 'slug' => 'lap-trinh'],
            ['ten_danh_muc' => 'Cơ sở dữ liệu', 'slug' => 'co-so-du-lieu'],
            ['ten_danh_muc' => 'Công cụ phát triển', 'slug' => 'cong-cu-phat-trien'],
            ['ten_danh_muc' => 'Trí tuệ nhân tạo', 'slug' => 'tri-tue-nhan-tao'],
        ];

        foreach ($categories as $category) {
            DB::table('danh_mucs')->updateOrInsert(
                ['slug' => $category['slug']],
                [
                    'ten_danh_muc' => $category['ten_danh_muc'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
