# BÁO CÁO DỰ ÁN 1

## 1. Tên đề tài

Xây dựng website bán đồ công nghệ TechZone bằng PHP OOP theo mô hình MVC.

## 2. Mục tiêu

Xây dựng website thương mại điện tử cơ bản có đầy đủ phần khách hàng và quản trị viên. Website cho phép khách hàng xem sản phẩm, tìm kiếm, thêm vào giỏ hàng, đặt hàng và xem lịch sử đơn hàng. Quản trị viên có thể quản lý danh mục, sản phẩm, đơn hàng, khách hàng và đánh giá.

## 3. Công nghệ sử dụng

- PHP OOP
- MySQL
- PDO
- Bootstrap 5
- HTML, CSS, JavaScript
- XAMPP

## 4. Phân tích chức năng

### 4.1. Khách hàng

- Đăng ký tài khoản
- Đăng nhập / đăng xuất
- Xem trang chủ
- Xem danh sách sản phẩm
- Tìm kiếm sản phẩm
- Lọc theo danh mục và khoảng giá
- Sắp xếp sản phẩm
- Xem chi tiết sản phẩm
- Thêm sản phẩm vào giỏ hàng
- Cập nhật số lượng giỏ hàng
- Đặt hàng
- Xem lịch sử đơn hàng
- Xem chi tiết đơn hàng
- Gửi đánh giá sản phẩm

### 4.2. Quản trị viên

- Đăng nhập trang quản trị
- Xem dashboard thống kê
- Quản lý danh mục
- Quản lý sản phẩm
- Quản lý đơn hàng
- Quản lý khách hàng
- Quản lý đánh giá sản phẩm

## 5. Thiết kế cơ sở dữ liệu

Các bảng chính:

- `users`: lưu tài khoản admin và khách hàng
- `categories`: lưu danh mục sản phẩm
- `products`: lưu sản phẩm
- `orders`: lưu đơn hàng
- `order_details`: lưu chi tiết đơn hàng
- `reviews`: lưu đánh giá sản phẩm

## 6. Mô hình MVC

- `index.php`: front controller, nhận biến `act` và điều hướng request
- `controllers`: xử lý logic request
- `models`: thao tác database qua PDO
- `views`: hiển thị giao diện
- `commons`: cấu hình và hàm dùng chung

## 7. Phân công nhóm

| Thành viên | Nhiệm vụ |
|---|---|
| Thành viên 1 | Auth, đăng nhập, đăng ký, phân quyền, quản lý user |
| Thành viên 2 | Sản phẩm, danh mục, tìm kiếm, lọc, phân trang, upload ảnh |
| Thành viên 3 | Giỏ hàng, checkout, đơn hàng, trạng thái đơn |
| Thành viên 4 | Giao diện khách hàng, layout, responsive, CSS |
| Thành viên 5 | Database, dữ liệu mẫu, test, báo cáo, slide |

## 8. Kết quả đạt được

- Website chạy được trên XAMPP
- Có database mẫu đầy đủ
- Có tài khoản admin và khách hàng
- Có đầy đủ chức năng mua hàng cơ bản
- Có trang quản trị riêng
- Code tổ chức theo MVC OOP, dễ bảo vệ và mở rộng

## 9. Hướng phát triển

- Thêm mã giảm giá
- Thêm thanh toán online thật
- Xuất hóa đơn PDF
- Thống kê doanh thu bằng biểu đồ
- Gửi email xác nhận đơn hàng
