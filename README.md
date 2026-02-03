# Hệ Thống Website Tuyển Dụng (Recruitment Web)

## 1. Giới Thiệu Đề Tài
Dự án này là một nền tảng website tuyển dụng trực tuyến được xây dựng trên framework Laravel, nhằm mục đích kết nối giữa ứng viên tìm việc làm và các nhà tuyển dụng. Hệ thống cung cấp một môi trường chuyên nghiệp để:
- **Ứng viên:** Tìm kiếm việc làm, quản lý hồ sơ (CV) và ứng tuyển trực tiếp.
- **Nhà tuyển dụng:** Xây dựng thương hiệu công ty, đăng tin tuyển dụng và quản lý hồ sơ ứng viên.
- **Quản trị viên:** Kiểm duyệt tin đăng và quản lý toàn bộ hệ thống.

## 2. Các Công Nghệ Sử Dụng

### Backend
-   **PHP**: Phiên bản 8.2 trở lên
-   **Laravel Framework**: Phiên bản 12.0
-   **MySQL**: Hệ quản trị cơ sở dữ liệu

### Frontend
-   **Blade Templates**: Engine template mặc định của Laravel
-   **Tailwind CSS**: Framework CSS utility-first để thiết kế giao diện
-   **Alpine.js**: Framework JavaScript nhẹ cho các tương tác phía client
-   **Vite**: Build tool hiện đại và nhanh chóng

## 3. Các Tính Năng Chính

Hệ thống được phân quyền thành 3 vai trò chính với các chức năng cụ thể:

### A. Dành cho Ứng viên (Candidate)
-   **Tìm kiếm việc làm**: Xem danh sách việc làm, tìm kiếm và lọc theo tiêu chí.
-   **Quản lý CV**: Tạo mới, chỉnh sửa và quản lý nhiều hồ sơ cá nhân.
-   **Ứng tuyển (Apply)**: Nộp hồ sơ vào các vị trí tuyển dụng.
-   **Việc làm đã lưu**: Lưu lại các công việc quan tâm để xem sau.
-   **Theo dõi đơn ứng tuyển**: Xem trạng thái các đơn đã nộp.

### B. Dành cho Nhà tuyển dụng (Employer)
-   **Profile Công ty**: Tạo và cập nhật thông tin giới thiệu công ty, logo, địa chỉ.
-   **Quản lý tin tuyển dụng**: Đăng tin mới, chỉnh sửa nội dung, đóng/mở tin tuyển dụng.
-   **Quản lý ứng viên**: Xem danh sách ứng viên đã nộp hồ sơ, xem chi tiết CV và cập nhật trạng thái ứng tuyển (Duyệt/Từ chối).

### C. Dành cho Quản trị viên (Admin)
-   **Dashboard thống kê**: Tổng quan về hệ thống.
-   **Quản lý người dùng**: Quản lý danh sách người dùng (khóa/mở khóa tài khoản).
-   **Kiểm duyệt tin**: Duyệt hoặc từ chối các tin tuyển dụng trước khi hiển thị công khai.
-   **Quản lý danh mục & Địa điểm**: Thêm, sửa, xóa các danh mục ngành nghề và địa điểm làm việc.

## 4. Hướng Dẫn Cài Đặt và Triển Khai

Để chạy dự án trên máy cục bộ (Localhost), vui lòng thực hiện các bước sau:

### Bước 1: Clone dự án
```bash
git clone <đường-dẫn-repo-của-bạn>
cd Recuitment-web
```

### Bước 2: Cài đặt các thư viện phụ thuộc
Cài đặt thư viện PHP thông qua Composer:
```bash
composer install
```

Cài đặt thư viện Frontend thông qua NPM:
```bash
npm install
```

### Bước 3: Cấu hình môi trường
Copy file cấu hình mẫu và tạo file `.env`:
```bash
cp .env.example .env
```
Mở file `.env` và cấu hình thông tin kết nối cơ sở dữ liệu (Database):
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=recruitment_db
DB_USERNAME=root
DB_PASSWORD=
```

### Bước 4: Tạo Key và Cơ sở dữ liệu
Tạo Application Key:
```bash
php artisan key:generate
```

Chạy migration để cấu trúc bảng dữ liệu:
```bash
php artisan migrate
```
*(Tùy chọn) Chạy Seeder nếu muốn có dữ liệu mẫu:*
```bash
php artisan db:seed
```

### Bước 5: Khởi chạy dự án
Bạn cần mở 2 cửa sổ terminal (hoặc tab):

**Terminal 1: Chạy Vite server (Frontend assets)**
```bash
npm run dev
```

**Terminal 2: Chạy Laravel server**
```bash
php artisan serve
```

Truy cập vào địa chỉ: `http://localhost:8000`

---
*Dự án được phát triển với mục đích học tập và tham khảo.*
