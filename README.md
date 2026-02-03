### Hướng Dẫn Cài Đặt và Triển Khai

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
