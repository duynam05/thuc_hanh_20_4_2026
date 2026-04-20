# Họ tên: Trịnh Duy Nam
# Mã sinh viên: 23810310255
# Lớp: D18CNPM2

## Giới thiệu

Đây là ứng dụng web Laravel tích hợp đăng nhập bằng tài khoản bên thứ ba thông qua OAuth 2.0 với hai nhà cung cấp:

- Google
- Facebook

Sau khi người dùng đăng nhập thành công, hệ thống sẽ:

- Lưu thông tin cơ bản vào database: tên, email, avatar, provider, provider_id
- Tự động tạo tài khoản mới nếu chưa tồn tại
- Đăng nhập nếu tài khoản đã tồn tại
- Hiển thị thông tin người dùng sau khi đăng nhập
- Hỗ trợ đăng xuất
- Xử lý các trường hợp lỗi như từ chối cấp quyền hoặc đăng nhập thất bại

## Công nghệ sử dụng

- PHP 8.2+
- Laravel 12
- Laravel Socialite
- SQLite hoặc MySQL
- Google OAuth 2.0
- Facebook OAuth 2.0

## Cấu trúc chính

- `app/Http/Controllers/Auth/SocialAuthController.php`: xử lý redirect, callback, logout
- `app/Services/SocialAuthService.php`: xử lý logic đăng nhập hoặc tạo mới người dùng
- `app/Models/User.php`: model người dùng
- `database/migrations/0001_01_01_000000_create_users_table.php`: migration bảng `users`
- `resources/views/Auth/login.blade.php`: giao diện đăng nhập
- `resources/views/dashboard.blade.php`: giao diện hiển thị thông tin người dùng

## Chức năng đã hoàn thành

- Đăng nhập bằng Google
- Đăng nhập bằng Facebook
- Lưu người dùng vào database
- Đăng nhập lại nếu tài khoản đã tồn tại
- Tự động tạo tài khoản mới nếu chưa tồn tại
- Hiển thị avatar, tên, email, provider
- Hiển thị họ tên sinh viên và mã sinh viên
- Đăng xuất
- Xử lý lỗi đăng nhập cơ bản
- Không hard-code `client_id` và `client_secret` trong source code

## Cấu trúc dữ liệu người dùng

Bảng `users` có các trường chính:

- `name`
- `student_id`
- `email`
- `avatar`
- `provider`
- `provider_id`
- `password`
- `remember_token`
- `timestamps`

## Cài đặt dự án

### 1. Clone source code

```bash
git clone <repository-url>
cd social-login-app
```

### 2. Cài dependency

```bash
composer install
```

### 3. Tạo file môi trường

```bash
copy .env.example .env
php artisan key:generate
```

Nếu dùng PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 4. Cấu hình database

Có thể dùng `sqlite` hoặc `mysql`.

Ví dụ với SQLite:

```bash
type nul > database/database.sqlite
```

Sau đó cập nhật `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Hoặc cấu hình MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=social_login_app
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Chạy migration

```bash
php artisan migrate
```

### 6. Chạy ứng dụng

```bash
php artisan serve
```

Ứng dụng mặc định chạy tại:

```text
http://127.0.0.1:8000
```

## Cấu hình Google OAuth

### 1. Tạo ứng dụng trên Google Cloud Console

- Truy cập Google Cloud Console
- Tạo project mới
- Bật Google Identity / OAuth consent screen
- Tạo OAuth Client ID loại Web Application

### 2. Khai báo callback URL

Ví dụ khi chạy local:

```text
http://localhost:8000/auth/google/callback
```

Hoặc khi dùng ngrok:

```text
https://your-subdomain.ngrok-free.app/auth/google/callback
```

### 3. Cập nhật `.env`

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Nếu dùng ngrok:

```env
GOOGLE_REDIRECT_URI=https://your-subdomain.ngrok-free.app/auth/google/callback
```

## Cấu hình Facebook OAuth

### 1. Tạo ứng dụng trên Meta for Developers

- Truy cập Meta for Developers
- Tạo App mới
- Thêm sản phẩm Facebook Login
- Bật `Client OAuth Login` và `Web OAuth Login`

### 2. Khai báo callback URL

Khi dùng `localhost`:

```text
http://localhost:8000/auth/facebook/callback
```

Khi dùng ngrok:

```text
https://your-subdomain.ngrok-free.app/auth/facebook/callback
```

### 3. Cập nhật `.env`

```env
FACEBOOK_CLIENT_ID=your_facebook_client_id
FACEBOOK_CLIENT_SECRET=your_facebook_client_secret
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

Nếu dùng ngrok:

```env
FACEBOOK_REDIRECT_URI=https://your-subdomain.ngrok-free.app/auth/facebook/callback
```

### 4. Lưu ý khi cấu hình Facebook

- Nếu Facebook yêu cầu HTTPS, nên dùng ngrok để tạo URL HTTPS
- Callback URL trong `.env` phải khớp chính xác với URL cấu hình trên Facebook
- Với app ở chế độ development, tài khoản đăng nhập phải là tài khoản có role trong app như Admin, Developer hoặc Tester
- Facebook có thể không trả về `email`, ứng dụng đã xử lý fallback bằng `provider_id`

## Cấu hình APP URL

Trong `.env`, cấu hình:

```env
APP_URL=http://localhost:8000
```

Khi dùng ngrok:

```env
APP_URL=https://your-subdomain.ngrok-free.app
```

## Tài khoản sinh viên hiển thị trên giao diện

Sau khi đăng nhập thành công, hệ thống hiển thị:

- Họ tên sinh viên: Trịnh Duy Nam
- Mã sinh viên: 23810310255

Trường `student_id` cũng được lưu trong database.

## Luồng xử lý đăng nhập

1. Người dùng chọn đăng nhập bằng Google hoặc Facebook
2. Laravel Socialite chuyển hướng đến nhà cung cấp OAuth
3. Sau khi xác thực thành công, hệ thống nhận thông tin người dùng từ provider
4. Service kiểm tra:
   - Nếu email tồn tại thì đăng nhập tài khoản cũ
   - Nếu chưa tồn tại thì tạo mới tài khoản
   - Nếu provider không trả email thì dò theo `provider` và `provider_id`
5. Hệ thống tạo session đăng nhập
6. Chuyển người dùng đến trang dashboard

## Một số lỗi thường gặp

### Facebook báo lỗi `Invalid Scopes: email`

Nguyên nhân:

- Facebook app không chấp nhận scope `email` trong cấu hình hiện tại

Cách xử lý trong dự án này:

- Luồng Facebook đã được chỉnh để không ép dùng scope `email`
- Nếu Facebook không trả email thì hệ thống vẫn đăng nhập bằng `provider_id`

### Facebook yêu cầu HTTPS

Nguyên nhân:

- Meta yêu cầu redirect URL an toàn cho nhiều app mới

Cách xử lý:

- Dùng `localhost` ở môi trường development nếu được phép
- Hoặc dùng ngrok để tạo HTTPS URL

### Callback URL không khớp

Nguyên nhân:

- URL trong `.env` khác với URL khai báo trong Google/Facebook Developer Console

Cách xử lý:

- Đồng bộ chính xác domain, port, path và scheme (`http` hoặc `https`)

## Lệnh hữu ích

```bash
php artisan optimize:clear
php artisan route:list
php artisan migrate
php artisan serve
```

## Kết quả mong đợi

- Người dùng đăng nhập được bằng Google
- Người dùng đăng nhập được bằng Facebook
- Hệ thống lưu dữ liệu người dùng vào database
- Dashboard hiển thị thông tin người dùng và thông tin sinh viên
- Người dùng có thể đăng xuất an toàn
