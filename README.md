# Project 1 - TechZone MVC OOP PHP

Bản này là website bán đồ công nghệ hoàn chỉnh hơn, viết theo mô hình **PHP OOP + MVC + MySQL + Bootstrap 5**.

## Cách chạy nhanh trên XAMPP

1. Giải nén thư mục `mvc-oop-basic` vào `C:/xampp/htdocs/`.
2. Mở XAMPP, bật **Apache** và **MySQL**.
3. Vào `http://localhost/phpmyadmin`.
4. Chọn tab **Import**.
5. Import file: `database/project1_shop_full.sql`.
6. Mở trình duyệt: `http://localhost/mvc-oop-basic/`.

Nếu bạn đổi tên thư mục khác `mvc-oop-basic`, sửa dòng này trong `commons/env.php`:

```php
define('BASE_URL', 'http://localhost/mvc-oop-basic/');
```

## Tài khoản mẫu

Admin:
- Email: `admin@gmail.com`
- Mật khẩu: `123456`

Khách hàng:
- Email: `customer@gmail.com`
- Mật khẩu: `123456`

## Chức năng khách hàng

- Trang chủ
- Trang giới thiệu dự án
- Danh sách sản phẩm
- Tìm kiếm sản phẩm
- Lọc theo danh mục
- Lọc theo khoảng giá
- Sắp xếp sản phẩm
- Phân trang sản phẩm
- Chi tiết sản phẩm
- Đăng ký
- Đăng nhập
- Đăng xuất
- Giỏ hàng
- Cập nhật số lượng giỏ hàng
- Xóa sản phẩm khỏi giỏ
- Thanh toán / đặt hàng
- Lịch sử đơn hàng
- Chi tiết đơn hàng
- Gửi đánh giá sản phẩm

## Chức năng quản trị

- Dashboard thống kê
- Quản lý danh mục: thêm, sửa, xóa, ẩn/hiện
- Quản lý sản phẩm: thêm, sửa, xóa, upload ảnh, nổi bật, ẩn/hiện
- Quản lý đơn hàng: lọc trạng thái, xem chi tiết, cập nhật trạng thái
- Quản lý khách hàng: khóa/mở tài khoản
- Quản lý đánh giá: duyệt/xóa đánh giá

## Cấu trúc thư mục

```text
mvc-oop-basic/
├── assets/
├── commons/
├── controllers/
├── database/
├── docs/
├── models/
├── uploads/
├── views/
└── index.php
```

## Gợi ý chia việc nhóm 4-5 người

### Thành viên 1: Auth + User
- Đăng ký, đăng nhập, đăng xuất
- Session, phân quyền admin/customer
- Quản lý khách hàng admin

### Thành viên 2: Sản phẩm + danh mục
- Model Product, Category
- CRUD sản phẩm
- CRUD danh mục
- Upload ảnh sản phẩm
- Tìm kiếm, lọc, phân trang

### Thành viên 3: Giỏ hàng + đơn hàng
- CartController
- OrderController
- Checkout
- Lịch sử đơn hàng
- Cập nhật trạng thái đơn hàng

### Thành viên 4: Giao diện
- Layout header/footer/navbar
- Trang chủ, sản phẩm, chi tiết
- Responsive Bootstrap
- CSS trong `assets/css/style.css`

### Thành viên 5: Database + báo cáo + test
- Thiết kế database
- Import data mẫu
- Test chức năng
- Viết báo cáo, chuẩn bị slide và câu hỏi bảo vệ

Nếu nhóm 4 người thì gộp phần thành viên 5 cho cả nhóm cùng làm.
