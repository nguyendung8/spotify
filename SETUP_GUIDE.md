# Spotify - Hướng dẫn Setup & Sử dụng


## Cách chạy project

### 1. Import Database

### 2. Cấu hình .env
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spotify
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Khởi động server
```bash
# Với XAMPP (đã chạy Apache & MySQL)
# Truy cập: http://localhost/spotify/public

# Hoặc dùng Laravel built-in server
php artisan serve
# Truy cập: http://localhost:8000
```


