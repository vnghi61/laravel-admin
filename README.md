# Laravel Admin - Booking Management System

Hệ thống quản lý đặt lịch dịch vụ được xây dựng bằng Laravel và Laravel Admin.

## Tính năng

### API (Mobile App)
- **Xác thực**: Đăng ký, đăng nhập, quên mật khẩu
- **Dịch vụ**: Xem danh sách dịch vụ theo danh mục
- **Giỏ hàng**: Thêm, sửa, xóa dịch vụ
- **Đặt lịch**: Tạo booking với thông tin khách hàng
- **Khuyến mãi**: Áp dụng mã giảm giá
- **Lịch sử**: Xem lịch sử đặt lịch

### Admin Panel
- **Dashboard**: Thống kê tổng quan
- **Quản lý dịch vụ**: Danh mục và dịch vụ
- **Quản lý booking**: Xác nhận, hủy, thanh toán
- **Quản lý khuyến mãi**: Tạo và quản lý mã giảm giá
- **Quản lý tin tức**: Đăng tin tức và danh mục
- **Hóa đơn**: Quản lý hóa đơn thanh toán

## Cài đặt

```bash
# Clone project
git clone <repository-url>
cd laravel-admin

# Cài đặt dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Cấu hình database trong .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_admin
DB_USERNAME=root
DB_PASSWORD=

# Chạy migration và seeder
php artisan migrate
php artisan db:seed

# Cài đặt Laravel Admin
php artisan admin:install

# Chạy server
php artisan serve
```

## API Endpoints

### Authentication
- `POST /api/register` - Đăng ký
- `POST /api/login` - Đăng nhập
- `POST /api/logout` - Đăng xuất

### Services
- `GET /api/services` - Danh sách dịch vụ
- `GET /api/service-categories` - Danh mục dịch vụ

### Booking
- `GET /api/bookings` - Lịch sử booking
- `POST /api/bookings` - Tạo booking mới
- `PUT /api/bookings/{id}/cancel` - Hủy booking

### Cart
- `POST /api/cart/add` - Thêm vào giỏ hàng
- `PUT /api/cart/update` - Cập nhật giỏ hàng
- `DELETE /api/cart/{id}` - Xóa khỏi giỏ hàng

### Promotions
- `POST /api/promotions/check` - Kiểm tra mã khuyến mãi

## Admin Panel

Truy cập: `http://localhost:8000/admin`

**Tài khoản mặc định:**
- Email: admin@admin.com
- Password: password

## Database Schema

### Bảng chính
- `users` - Người dùng
- `service_categories` - Danh mục dịch vụ
- `services` - Dịch vụ
- `bookings` - Đặt lịch
- `booking_items` - Chi tiết booking
- `promotions` - Khuyến mãi
- `invoices` - Hóa đơn
- `news` - Tin tức

## Công nghệ sử dụng

- **Backend**: Laravel 10
- **Admin Panel**: Laravel Admin
- **Database**: MySQL
- **Authentication**: Laravel Sanctum
- **File Storage**: Local Storage

## Cấu trúc thư mục

```
app/
├── Http/Controllers/
│   ├── Api/          # API Controllers
│   └── Admin/        # Admin Controllers
├── Models/           # Eloquent Models
├── Requests/         # Form Requests
└── Helpers/          # Helper Classes

database/
├── migrations/       # Database Migrations
└── seeders/         # Database Seeders
```

## License

MIT License