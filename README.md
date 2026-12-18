@'

# Bookstore (Đề 03)

Ứng dụng web PHP + MySQL hiển thị danh sách sách và quản lý người dùng.

## Cấu trúc thư mục

- `index.php`: Trang chủ hiển thị danh sách sách.
- `config.php`: Cấu hình kết nối cơ sở dữ liệu MySQL (PDO).
- `database/bookstore.sql`: File tạo bảng và dữ liệu mẫu.
- `css/`, `image_data/`: Giao diện và hình ảnh sách.

## Cách chạy Local (WampServer)

1. Copy thư mục dự án vào thư mục `www` của WampServer (VD: `C:\wamp64\www\bookstore` hoặc `C:\wamp\www\bookstore`).
2. Khởi động **WampServer**, đợi biểu tượng WAMP ở góc dưới màn hình chuyển sang **màu xanh lá**.
3. Mở **phpMyAdmin** (`http://localhost/phpmyadmin`, đăng nhập user `root`, mật khẩu để trống):
   - Tạo database mới tên `bookstore_vn`.
   - Chọn database `bookstore_vn` -> tab **Import** -> chọn `database/bookstore.sql` -> bấm **Go**.
4. Kiểm tra thông số trong `config.php` (`HOST=localhost`, `DATABASE=bookstore_vn`, `USERNAME=root`, `PASSWORD=""`).
5. Mở trình duyệt truy cập: `http://localhost/bookstore/`.

## Cách Deploy (InfinityFree + GitHub Actions CI/CD)

1. Tạo database trên **InfinityFree Control Panel** -> vào **phpMyAdmin** import `database/bookstore.sql`.
2. Cập nhật thông số kết nối DB trong `config.php` theo thông tin hosting.
3. Trên GitHub vào **Settings -> Secrets and variables -> Actions -> Repository secrets**, tạo 3 biến: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`.
4. Cấu hình `.github/workflows/deploy.yml` dùng `SamKirkland/FTP-Deploy-Action@v4.3.5` (trỏ `server-dir: /htdocs/de03/`).
5. Push lên `main`, đợi tab **Actions** chuyển xanh rồi truy cập `http://<ten-mien>/de03/`.
   '@ | Set-Content -Encoding UTF8 .\README.md
