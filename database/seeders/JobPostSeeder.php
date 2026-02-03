<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\Company;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();
        $categories = Category::all();
        $locations = Location::all();

        if (!$company || $categories->isEmpty() || $locations->isEmpty()) {
            return;
        }

        $jobs = [
            [
                'title' => 'Lập trình viên PHP Laravel',
                'description' => 'Chúng tôi đang tìm kiếm lập trình viên PHP Laravel có kinh nghiệm để gia nhập đội ngũ phát triển sản phẩm.',
                'requirements' => "- Tối thiểu 2 năm kinh nghiệm với PHP Laravel\n- Thành thạo MySQL, RESTful API\n- Có kinh nghiệm với Git, Docker là lợi thế",
                'benefits' => "- Lương thưởng cạnh tranh\n- Bảo hiểm sức khỏe\n- Môi trường làm việc năng động",
                'salary_min' => 15000000,
                'salary_max' => 30000000,
                'category' => 'Công nghệ thông tin',
                'location' => 'TP. Hồ Chí Minh',
                'job_type' => 'full-time',
                'experience_required' => 2,
            ],
            [
                'title' => 'Nhân viên Marketing Online',
                'description' => 'Tuyển nhân viên Marketing Online phụ trách quảng cáo Facebook, Google Ads.',
                'requirements' => "- Có kinh nghiệm chạy quảng cáo Facebook, Google\n- Kỹ năng phân tích dữ liệu\n- Sáng tạo nội dung",
                'benefits' => "- Lương cứng + hoa hồng\n- Đào tạo chuyên môn\n- Cơ hội thăng tiến",
                'salary_min' => 10000000,
                'salary_max' => 18000000,
                'category' => 'Marketing',
                'location' => 'Hà Nội',
                'job_type' => 'full-time',
                'experience_required' => 1,
            ],
            [
                'title' => 'Kế toán tổng hợp',
                'description' => 'Tuyển kế toán tổng hợp có kinh nghiệm làm việc tại công ty thương mại.',
                'requirements' => "- Tốt nghiệp chuyên ngành Kế toán\n- Thành thạo phần mềm kế toán MISA\n- Tối thiểu 2 năm kinh nghiệm",
                'benefits' => "- Lương tháng 13\n- Bảo hiểm đầy đủ\n- Nghỉ phép năm",
                'salary_min' => 12000000,
                'salary_max' => 20000000,
                'category' => 'Kế toán / Tài chính',
                'location' => 'Đà Nẵng',
                'job_type' => 'full-time',
                'experience_required' => 2,
            ],
            [
                'title' => 'Thực tập sinh Frontend Developer',
                'description' => 'Chương trình thực tập dành cho sinh viên năm cuối yêu thích lập trình web.',
                'requirements' => "- Sinh viên năm cuối ngành CNTT\n- Có kiến thức HTML, CSS, JavaScript\n- Ham học hỏi",
                'benefits' => "- Phụ cấp thực tập\n- Mentor hướng dẫn 1-1\n- Cơ hội trở thành nhân viên chính thức",
                'salary_min' => 3000000,
                'salary_max' => 5000000,
                'category' => 'Công nghệ thông tin',
                'location' => 'TP. Hồ Chí Minh',
                'job_type' => 'internship',
                'experience_required' => 0,
            ],
            [
                'title' => 'Nhân viên kinh doanh B2B',
                'description' => 'Tuyển nhân viên kinh doanh phụ trách mảng khách hàng doanh nghiệp.',
                'requirements' => "- Kỹ năng giao tiếp tốt\n- Có xe máy và laptop\n- Chịu được áp lực công việc",
                'benefits' => "- Lương cứng + hoa hồng không giới hạn\n- Thưởng theo quý\n- Du lịch công ty hàng năm",
                'salary_min' => 8000000,
                'salary_max' => 15000000,
                'category' => 'Kinh doanh / Bán hàng',
                'location' => 'Bình Dương',
                'job_type' => 'full-time',
                'experience_required' => 1,
            ],
        ];

        foreach ($jobs as $job) {
            $category = $categories->where('name', $job['category'])->first();
            $location = $locations->where('name', $job['location'])->first();

            JobPost::create([
                'company_id' => $company->id,
                'category_id' => $category->id,
                'location_id' => $location->id,
                'title' => $job['title'],
                'slug' => Str::slug($job['title']) . '-' . time() . rand(1, 100),
                'description' => $job['description'],
                'requirements' => $job['requirements'],
                'benefits' => $job['benefits'],
                'salary_min' => $job['salary_min'],
                'salary_max' => $job['salary_max'],
                'salary_type' => 'monthly',
                'job_type' => $job['job_type'],
                'experience_required' => $job['experience_required'],
                'vacancies' => rand(1, 5),
                'deadline' => now()->addMonths(2),
                'status' => 'approved',
                'is_featured' => rand(0, 1),
            ]);
        }
    }
}
