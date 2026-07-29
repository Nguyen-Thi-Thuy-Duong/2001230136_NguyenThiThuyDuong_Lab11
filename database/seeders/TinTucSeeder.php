<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TinTucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tin_tucs')->insert([
            [
                'danh_muc_id' => 1,
                'tieude' => 'Laravel 11 chính thức ra mắt',
                'tomtat' => 'Phiên bản mới với nhiều cải tiến về hiệu năng và bảo mật.',
                'noidung' => 'Laravel 11 mang đến nhiều tính năng hiện đại, hỗ trợ developer tốt hơn với cấu trúc gọn nhẹ, đơn giản hóa cấu hình middleware, tối ưu đường dẫn API và hỗ trợ tốt hơn cho PHP 8.3.',
                'hinhanh' => '1.jpg',
                'ngaydang' => Carbon::now()->subDays(3),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'danh_muc_id' => 2,
                'tieude' => 'PHP 8.3 được cộng đồng đón nhận tích cực',
                'tomtat' => 'Ngôn ngữ PHP tiếp tục phát triển mạnh mẽ với nhiều tính năng mới.',
                'noidung' => 'Cộng đồng mã nguồn mở đánh giá cao tốc độ và khả năng tối ưu hiệu năng của PHP 8.3, cùng với tính năng typed class constants và hàm json_validate() chính thức.',
                'hinhanh' => '2.jpg',
                'ngaydang' => Carbon::now()->subDays(2),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'danh_muc_id' => 3,
                'tieude' => 'MySQL tung ra bản cập nhật 9.0',
                'tomtat' => 'Bản nâng cấp tăng cường khả năng xử lý dữ liệu lớn và tối ưu query.',
                'noidung' => 'Phiên bản mới của MySQL tập trung vào performance tuning, hỗ trợ mã hóa bảo mật tốt hơn và cải thiện hiệu suất câu lệnh JOIN trên tập dữ liệu lớn.',
                'hinhanh' => '3.jpg',
                'ngaydang' => Carbon::now()->subDays(1),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'danh_muc_id' => 4,
                'tieude' => 'VS Code trở thành IDE phổ biến nhất năm 2025',
                'tomtat' => 'Báo cáo từ StackOverflow cho thấy VS Code vẫn dẫn đầu.',
                'noidung' => 'Với hệ sinh thái mở rộng mạnh mẽ, VS Code chiếm lĩnh cộng đồng lập trình viên trên toàn cầu nhờ khả năng tùy biến cao, tích hợp terminal và hỗ trợ đa ngôn ngữ linh hoạt.',
                'hinhanh' => '4.jpg',
                'ngaydang' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'danh_muc_id' => 5,
                'tieude' => 'GitHub ra mắt tính năng AI Commit Summarizer',
                'tomtat' => 'Công cụ giúp tự động sinh mô tả commit bằng AI.',
                'noidung' => 'GitHub tiếp tục mở rộng tính năng Copilot nhằm tăng hiệu suất làm việc cho developer, giúp phân tích các dòng code thay đổi và viết tóm tắt commit tự động chuẩn xác.',
                'hinhanh' => '5.jpg',
                'ngaydang' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
