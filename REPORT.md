# BÁO CÁO ĐỒ ÁN
# HỆ THỐNG WEBSITE TUYỂN DỤNG VIỆC LÀM (RECRUITMENT WEB)

---

## MỤC LỤC

1. [Giới thiệu đề tài](#1-giới-thiệu-đề-tài)
2. [Mục tiêu dự án](#2-mục-tiêu-dự-án)
3. [Công nghệ sử dụng](#3-công-nghệ-sử-dụng)
4. [Kiến trúc hệ thống](#4-kiến-trúc-hệ-thống)
5. [Thiết kế cơ sở dữ liệu](#5-thiết-kế-cơ-sở-dữ-liệu)
6. [Phân tích chức năng](#6-phân-tích-chức-năng)
7. [Giao diện người dùng](#7-giao-diện-người-dùng)
8. [Hướng dẫn triển khai](#8-hướng-dẫn-triển-khai)
9. [Kết luận](#9-kết-luận)

---

## 1. Giới thiệu đề tài

### 1.1. Tổng quan
Dự án **Recruitment Web** là một nền tảng tuyển dụng trực tuyến được xây dựng trên nền tảng Laravel Framework. Hệ thống cung cấp môi trường kết nối giữa **ứng viên tìm việc** và **nhà tuyển dụng**, đồng thời có **quản trị viên** giám sát và kiểm duyệt nội dung.

### 1.2. Lý do chọn đề tài
- Nhu cầu tìm việc và tuyển dụng trực tuyến ngày càng tăng cao.
- Các nền tảng tuyển dụng hiện có thường phức tạp và tốn phí.
- Cần một hệ thống đơn giản, dễ sử dụng, phù hợp với doanh nghiệp vừa và nhỏ.

### 1.3. Phạm vi dự án
- Hệ thống web-based, hoạt động trên trình duyệt.
- Hỗ trợ 3 vai trò: Ứng viên (Candidate), Nhà tuyển dụng (Employer), Quản trị viên (Admin).
- Tích hợp quản lý CV, đăng tin tuyển dụng, và quy trình ứng tuyển.

---

## 2. Mục tiêu dự án

| STT | Mục tiêu | Mô tả |
|-----|----------|-------|
| 1 | Kết nối | Tạo cầu nối giữa ứng viên và nhà tuyển dụng |
| 2 | Quản lý CV | Cho phép ứng viên tạo và quản lý nhiều hồ sơ |
| 3 | Đăng tin | Nhà tuyển dụng dễ dàng đăng và quản lý tin tuyển dụng |
| 4 | Kiểm duyệt | Admin kiểm tra, phê duyệt tin trước khi công khai |
| 5 | Theo dõi | Ứng viên theo dõi trạng thái đơn ứng tuyển |

---

## 3. Công nghệ sử dụng

### 3.1. Backend Stack
| Công nghệ | Phiên bản | Mục đích |
|-----------|-----------|----------|
| **PHP** | 8.2+ | Ngôn ngữ lập trình chính |
| **Laravel** | 12.0 | Framework MVC |
| **MySQL** | 8.0+ | Hệ quản trị cơ sở dữ liệu |
| **Laravel Breeze** | 2.3 | Xác thực người dùng |

### 3.2. Frontend Stack
| Công nghệ | Phiên bản | Mục đích |
|-----------|-----------|----------|
| **Blade Templates** | - | Template engine của Laravel |
| **Tailwind CSS** | 3.1+ | Framework CSS utility-first |
| **Alpine.js** | 3.4+ | JavaScript framework nhẹ |
| **Vite** | 7.0+ | Build tool và dev server |

### 3.3. Công cụ phát triển
| Công cụ | Mục đích |
|---------|----------|
| **Composer** | Quản lý package PHP |
| **NPM** | Quản lý package JavaScript |
| **PHPUnit** | Unit testing |
| **Laravel Pint** | Code style & formatting |

---

## 4. Kiến trúc hệ thống

### 4.1. Mô hình MVC
```
┌─────────────────────────────────────────────────────────────┐
│                        CLIENT (Browser)                      │
└──────────────────────────────┬──────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────┐
│                      ROUTES (web.php)                        │
│  • Public Routes (/jobs, /)                                  │
│  • Candidate Routes (/candidate/*)                           │
│  • Employer Routes (/employer/*)                             │
│  • Admin Routes (/admin/*)                                   │
└──────────────────────────────┬──────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────┐
│                      MIDDLEWARE                              │
│  • auth (xác thực)                                          │
│  • verified (email đã xác nhận)                             │
│  • role:candidate|employer|admin (phân quyền)               │
└──────────────────────────────┬──────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────┐
│                      CONTROLLERS                             │
│  ├── HomeController, JobController, ProfileController       │
│  ├── Candidate/ (Dashboard, Cv, Application, SavedJob)      │
│  ├── Employer/ (Dashboard, Company, JobPost, Application)   │
│  └── Admin/ (Dashboard, User, JobPost, Category, Location)  │
└──────────────────────────────┬──────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────┐
│                        MODELS                                │
│  User, Company, Candidate, JobPost, Cv, Application,        │
│  Category, Location, SavedJob                               │
└──────────────────────────────┬──────────────────────────────┘
                               │
                               ▼
┌─────────────────────────────────────────────────────────────┐
│                    DATABASE (MySQL)                          │
└─────────────────────────────────────────────────────────────┘
```

### 4.2. Cấu trúc thư mục
```
Recuitment-web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Controllers cho admin
│   │   │   ├── Candidate/       # Controllers cho ứng viên
│   │   │   ├── Employer/        # Controllers cho nhà tuyển dụng
│   │   │   ├── HomeController.php
│   │   │   ├── JobController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/          # Middleware xác thực & phân quyền
│   └── Models/                  # 9 Eloquent Models
├── database/
│   ├── migrations/              # 12 migration files
│   ├── factories/               # Factory classes
│   └── seeders/                 # Database seeders
├── resources/
│   └── views/                   # Blade templates
├── routes/
│   ├── web.php                  # Main routes
│   └── auth.php                 # Authentication routes
└── public/                      # Public assets
```

---

## 5. Thiết kế cơ sở dữ liệu

### 5.1. Sơ đồ quan hệ (ERD)

```mermaid
erDiagram
    users ||--o| candidates : "has"
    users ||--o| companies : "owns"
    candidates ||--o{ cvs : "has"
    candidates ||--o{ applications : "submits"
    candidates ||--o{ saved_jobs : "saves"
    companies ||--o{ job_posts : "posts"
    job_posts ||--o{ applications : "receives"
    job_posts ||--o{ saved_jobs : "saved_by"
    job_posts }o--|| categories : "belongs_to"
    job_posts }o--|| locations : "located_at"
    applications }o--o| cvs : "uses"
```

### 5.2. Chi tiết các bảng dữ liệu

#### Bảng `users`
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| id | BIGINT (PK) | ID người dùng |
| name | VARCHAR | Họ tên |
| email | VARCHAR (UNIQUE) | Email đăng nhập |
| password | VARCHAR | Mật khẩu đã băm |
| role | ENUM | Vai trò: admin, employer, candidate |
| email_verified_at | TIMESTAMP | Thời gian xác thực email |

#### Bảng `companies`
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| id | BIGINT (PK) | ID công ty |
| user_id | BIGINT (FK) | ID chủ sở hữu |
| name | VARCHAR | Tên công ty |
| slug | VARCHAR (UNIQUE) | URL-friendly name |
| logo | VARCHAR | Đường dẫn logo |
| description | TEXT | Giới thiệu công ty |
| website, email, phone | VARCHAR | Thông tin liên hệ |
| company_size | VARCHAR | Quy mô (nhân viên) |
| is_verified, is_featured | BOOLEAN | Trạng thái |

#### Bảng `candidates`
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| id | BIGINT (PK) | ID ứng viên |
| user_id | BIGINT (FK) | ID tài khoản |
| date_of_birth | DATE | Ngày sinh |
| gender | ENUM | Giới tính: male, female, other |
| skills | TEXT | Kỹ năng |
| experience_years | INT | Số năm kinh nghiệm |
| education_level | VARCHAR | Trình độ học vấn |
| desired_salary | VARCHAR | Mức lương mong muốn |
| is_available | BOOLEAN | Đang tìm việc |

#### Bảng `job_posts`
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| id | BIGINT (PK) | ID tin tuyển dụng |
| company_id | BIGINT (FK) | ID công ty |
| category_id | BIGINT (FK) | ID danh mục ngành nghề |
| location_id | BIGINT (FK) | ID địa điểm |
| title, slug | VARCHAR | Tiêu đề và URL |
| description | TEXT | Mô tả công việc |
| requirements | TEXT | Yêu cầu |
| benefits | TEXT | Phúc lợi |
| salary_min, salary_max | DECIMAL | Khoảng lương |
| salary_type | ENUM | Loại lương: hourly, monthly, yearly, negotiable |
| job_type | ENUM | Loại việc: full-time, part-time, contract, internship, remote |
| experience_required | INT | Yêu cầu kinh nghiệm |
| vacancies | INT | Số lượng tuyển |
| deadline | DATE | Hạn nộp hồ sơ |
| status | ENUM | Trạng thái: pending, approved, rejected, closed |
| is_featured | BOOLEAN | Tin nổi bật |
| views | INT | Lượt xem |

#### Bảng `cvs`
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| id | BIGINT (PK) | ID CV |
| candidate_id | BIGINT (FK) | ID ứng viên |
| title | VARCHAR | Tiêu đề CV |
| file_path | VARCHAR | Đường dẫn file |
| summary | TEXT | Tóm tắt |
| education | TEXT | Học vấn |
| experience | TEXT | Kinh nghiệm |
| skills | TEXT | Kỹ năng |
| is_default | BOOLEAN | CV mặc định |
| is_public | BOOLEAN | Công khai |

#### Bảng `applications`
| Cột | Kiểu dữ liệu | Mô tả |
|-----|--------------|-------|
| id | BIGINT (PK) | ID đơn ứng tuyển |
| job_post_id | BIGINT (FK) | ID tin tuyển dụng |
| candidate_id | BIGINT (FK) | ID ứng viên |
| cv_id | BIGINT (FK, nullable) | ID CV sử dụng |
| cover_letter | TEXT | Thư xin việc |
| status | ENUM | Trạng thái: pending, reviewed, shortlisted, interviewed, accepted, rejected |
| employer_notes | TEXT | Ghi chú của NTD |

#### Bảng `categories` & `locations`
- **categories**: id, name, slug, is_active (Danh mục ngành nghề)
- **locations**: id, name, slug, is_active (Địa điểm làm việc)

#### Bảng `saved_jobs`
- **saved_jobs**: id, candidate_id (FK), job_post_id (FK) (Việc làm đã lưu)

---

## 6. Phân tích chức năng

### 6.1. Sơ đồ Use Case tổng quát

```mermaid
graph TD
    subgraph Guest["Khách (Guest)"]
        G1[Xem danh sách việc làm]
        G2[Xem chi tiết việc làm]
        G3[Đăng ký tài khoản]
        G4[Đăng nhập]
    end
    
    subgraph Candidate["Ứng viên (Candidate)"]
        C1[Quản lý hồ sơ cá nhân]
        C2[Tạo/Sửa/Xóa CV]
        C3[Tìm kiếm việc làm]
        C4[Ứng tuyển việc làm]
        C5[Lưu việc làm yêu thích]
        C6[Theo dõi đơn ứng tuyển]
    end
    
    subgraph Employer["Nhà tuyển dụng (Employer)"]
        E1[Quản lý thông tin công ty]
        E2[Đăng tin tuyển dụng]
        E3[Chỉnh sửa/Đóng tin]
        E4[Xem danh sách ứng viên]
        E5[Cập nhật trạng thái ứng viên]
    end
    
    subgraph Admin["Quản trị viên (Admin)"]
        A1[Dashboard thống kê]
        A2[Quản lý người dùng]
        A3[Kiểm duyệt tin tuyển dụng]
        A4[Quản lý danh mục ngành nghề]
        A5[Quản lý địa điểm làm việc]
    end
```

### 6.2. Chi tiết chức năng theo vai trò

#### A. Ứng viên (Candidate)

| Chức năng | Mô tả | Route |
|-----------|-------|-------|
| Dashboard | Tổng quan hoạt động | `/candidate/dashboard` |
| Quản lý CV | CRUD hồ sơ cá nhân | `/candidate/cvs` |
| Danh sách ứng tuyển | Xem các đơn đã nộp | `/candidate/applications` |
| Chi tiết đơn | Xem trạng thái đơn | `/candidate/applications/{id}` |
| Việc làm đã lưu | Quản lý bookmark | `/candidate/saved-jobs` |

#### B. Nhà tuyển dụng (Employer)

| Chức năng | Mô tả | Route |
|-----------|-------|-------|
| Dashboard | Tổng quan tuyển dụng | `/employer/dashboard` |
| Hồ sơ công ty | Tạo/cập nhật thông tin | `/employer/company` |
| Đăng tin | Tạo tin tuyển dụng mới | `/employer/jobs/create` |
| Quản lý tin | Sửa/đóng tin | `/employer/jobs` |
| Xem ứng viên | Danh sách theo tin | `/employer/jobs/{id}/applications` |
| Cập nhật trạng thái | Duyệt/từ chối ứng viên | `/employer/applications/{id}/status` |

#### C. Quản trị viên (Admin)

| Chức năng | Mô tả | Route |
|-----------|-------|-------|
| Dashboard | Thống kê hệ thống | `/admin/dashboard` |
| Quản lý users | Khóa/mở khóa tài khoản | `/admin/users` |
| Kiểm duyệt tin | Phê duyệt/từ chối tin | `/admin/jobs` |
| Danh mục | CRUD categories | `/admin/categories` |
| Địa điểm | CRUD locations | `/admin/locations` |

### 6.3. Luồng xử lý chính

#### Quy trình ứng tuyển việc làm
```mermaid
sequenceDiagram
    participant UV as Ứng viên
    participant HT as Hệ thống
    participant NTD as Nhà tuyển dụng
    
    UV->>HT: Tìm kiếm việc làm
    HT-->>UV: Hiển thị danh sách
    UV->>HT: Xem chi tiết
    HT-->>UV: Hiển thị thông tin
    UV->>HT: Nhấn "Ứng tuyển"
    HT->>HT: Kiểm tra đã có CV?
    alt Có CV
        HT-->>UV: Form chọn CV & Cover letter
        UV->>HT: Gửi đơn ứng tuyển
        HT->>HT: Lưu Application (status: pending)
        HT-->>UV: Thông báo thành công
        HT-->>NTD: Thông báo có ứng viên mới
    else Chưa có CV
        HT-->>UV: Yêu cầu tạo CV trước
    end
    
    NTD->>HT: Xem danh sách ứng viên
    HT-->>NTD: Hiển thị applications
    NTD->>HT: Cập nhật trạng thái
    HT->>HT: Update status
    HT-->>UV: Thông báo kết quả
```

#### Quy trình đăng tin tuyển dụng
```mermaid
sequenceDiagram
    participant NTD as Nhà tuyển dụng
    participant HT as Hệ thống
    participant AD as Admin
    
    NTD->>HT: Tạo tin tuyển dụng
    HT->>HT: Lưu với status: pending
    HT-->>NTD: Thông báo chờ duyệt
    HT-->>AD: Có tin mới cần duyệt
    
    AD->>HT: Xem tin tuyển dụng
    HT-->>AD: Hiển thị nội dung
    
    alt Phê duyệt
        AD->>HT: Approve
        HT->>HT: Update status: approved
        HT-->>NTD: Thông báo đã duyệt
        HT->>HT: Hiển thị công khai
    else Từ chối
        AD->>HT: Reject
        HT->>HT: Update status: rejected
        HT-->>NTD: Thông báo từ chối
    end
```

---

## 7. Giao diện người dùng

### 7.1. Thiết kế giao diện
- **Framework CSS**: Tailwind CSS với utility-first approach
- **Responsive Design**: Hỗ trợ đa thiết bị (desktop, tablet, mobile)
- **Component-based**: Sử dụng Blade components tái sử dụng

### 7.2. Các trang chính
| Trang | Mô tả |
|-------|-------|
| Trang chủ | Hiển thị việc làm nổi bật, tìm kiếm nhanh |
| Danh sách việc | Grid/list view với bộ lọc |
| Chi tiết việc | Thông tin đầy đủ, nút ứng tuyển |
| Dashboard | Tùy theo vai trò người dùng |
| Quản lý (CRUD) | Form tạo/sửa với validation |

---

## 8. Hướng dẫn triển khai

### 8.1. Yêu cầu hệ thống
- PHP >= 8.2
- Composer >= 2.0
- Node.js >= 18.x
- MySQL >= 8.0

### 8.2. Cài đặt

```bash
# 1. Clone repository
git clone <repo-url>
cd Recuitment-web

# 2. Cài đặt dependencies
composer install
npm install

# 3. Cấu hình môi trường
cp .env.example .env
# Chỉnh sửa .env với thông tin database

# 4. Tạo app key
php artisan key:generate

# 5. Chạy migration
php artisan migrate

# 6. (Tùy chọn) Seed dữ liệu mẫu
php artisan db:seed

# 7. Chạy ứng dụng
npm run dev          # Terminal 1: Vite
php artisan serve    # Terminal 2: Laravel
```

### 8.3. Lệnh hữu ích
```bash
# Chạy development script (all-in-one)
composer dev

# Chạy tests
composer test

# Format code
./vendor/bin/pint
```

---

## 9. Kết luận

### 9.1. Kết quả đạt được
- ✅ Xây dựng thành công hệ thống tuyển dụng với 3 vai trò người dùng
- ✅ Thiết kế cơ sở dữ liệu quan hệ đầy đủ và chuẩn hóa
- ✅ Áp dụng kiến trúc MVC theo chuẩn Laravel
- ✅ Phân quyền rõ ràng với middleware
- ✅ Giao diện responsive với Tailwind CSS

### 9.2. Hướng phát triển
- 🔜 Tích hợp thanh toán cho tin tuyển dụng premium
- 🔜 Thêm tính năng chat giữa NTD và ứng viên
- 🔜 Gợi ý việc làm thông minh (AI/ML)
- 🔜 Ứng dụng mobile (React Native/Flutter)
- 🔜 Tích hợp đăng nhập qua mạng xã hội

---

*Báo cáo được tạo ngày: 02/02/2026*
