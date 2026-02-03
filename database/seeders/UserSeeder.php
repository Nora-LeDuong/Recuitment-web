<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Candidate;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@jobportal.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Sample Employer
        $employer = User::create([
            'name' => 'Công ty ABC',
            'email' => 'employer@jobportal.com',
            'password' => bcrypt('password'),
            'role' => 'employer',
            'phone' => '0901234567',
            'is_active' => true,
        ]);

        Company::create([
            'user_id' => $employer->id,
            'name' => 'Công ty TNHH ABC',
            'slug' => 'cong-ty-tnhh-abc',
            'description' => 'Công ty chuyên về phát triển phần mềm và giải pháp công nghệ.',
            'website' => 'https://abc.com.vn',
            'email' => 'contact@abc.com.vn',
            'phone' => '0901234567',
            'address' => '123 Nguyễn Huệ, Quận 1, TP.HCM',
            'company_size' => '50-100',
            'is_verified' => true,
            'is_featured' => true,
        ]);

        // Create Sample Candidate
        $candidate = User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'candidate@jobportal.com',
            'password' => bcrypt('password'),
            'role' => 'candidate',
            'phone' => '0987654321',
            'is_active' => true,
        ]);

        Candidate::create([
            'user_id' => $candidate->id,
            'date_of_birth' => '1995-01-15',
            'gender' => 'male',
            'address' => '456 Lê Lợi, Quận 1, TP.HCM',
            'bio' => 'Lập trình viên với 3 năm kinh nghiệm trong phát triển web.',
            'skills' => 'PHP, Laravel, JavaScript, Vue.js, MySQL',
            'experience_years' => 3,
            'education_level' => 'Đại học',
            'desired_salary' => '15000000-25000000',
            'desired_position' => 'Lập trình viên',
            'is_available' => true,
        ]);
    }
}
