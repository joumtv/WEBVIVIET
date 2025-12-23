HƯỚNG DẪN SỬ DỤNG VÀ THỰC HIỆN DỰ ÁN TRANG WEB HƯỚNG DẪN NẤU ĂN

---

### YÊU CẦU HỆ THỐNG
- **Hệ điều hành**: Windows 10/11 hoặc macOS (đã thử nghiệm trên Windows 10).
- **Phần mềm cần thiết**:
  - XAMPP (phiên bản 8.0.x hoặc mới hơn) để chạy Apache, MySQL và PHP.
  - Trình duyệt web (Chrome, Firefox hoặc Edge) để kiểm tra giao diện.
- **Công cụ bổ sung**: phpMyAdmin (đi kèm XAMPP) để quản lý cơ sở dữ liệu.

---

### HƯỚNG DẪN CÀI ĐẶT VÀ CHẠY DỰ ÁN

#### BƯỚC 1: CÀI ĐẶT XAMPP
1. Tải XAMPP từ trang chính thức (https://www.apachefriends.org/index.html) và cài đặt theo hướng dẫn.
2. Sau khi cài đặt, khởi động XAMPP Control Panel.
3. Bật các module sau:
   - Apache (cho máy chủ web).
   - MySQL (cho cơ sở dữ liệu).
4. Đảm bảo cổng 80 (Apache) và 3306 (MySQL) không bị xung đột với các ứng dụng khác.

#### BƯỚC 2: TẠO CƠ SỞ DỮ LIỆU
1. Mở trình duyệt và truy cập phpMyAdmin qua địa chỉ: `http://localhost/phpmyadmin`.
2. Nhấn vào tab "New" để tạo cơ sở dữ liệu mới.
3. Đặt tên cơ sở dữ liệu là `webviviet` và chọn mã hóa `utf8mb4_general_ci`.
4. Nhấn "Create".
5. Nhập nội dung file `webviviet.sql` (đã cung cấp) vào phần SQL (Import) và nhấn "Go" để tạo bảng và dữ liệu mẫu.

#### BƯỚC 3: CÀI ĐẶT DỰ ÁN
1. Tạo thư mục dự án trong thư mục `htdocs` của XAMPP (thường ở: `C:\xampp\htdocs\` trên Windows).
   - Ví dụ: `C:\xampp\htdocs\web`.
2. Sao chép tất cả các file trong thư mục webviviet (đã cung cấp) vào thư mục `web`.
3. Đảm bảo file `connect.php` được cấu hình đúng với thông tin kết nối MySQL:
   - Mặc định:
     ```php
     $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "webviviet";
     ```
   - Nếu bạn thay đổi mật khẩu root hoặc tên cơ sở dữ liệu, hãy cập nhật tương ứng.

#### BƯỚC 4: CHẠY DỰ ÁN
1. Mở trình duyệt và truy cập: `http://localhost/webviviet/recipe_detail.php?id=8`.
   - Thay `id=8` bằng ID công thức bạn muốn xem (ví dụ: 3, 14, v.v.).
2. Trang web sẽ tải danh sách bình luận và cho phép bạn:
   - Gửi bình luận mới với tên, nội dung và đánh giá (1-5 sao).
   - Xem thêm hoặc ẩn bớt bình luận.
   - Xóa bình luận (chức năng yêu cầu xác nhận).

#### BƯỚC 5: KIỂM TRA CHỨC NĂNG
- **Gửi bình luận**:
  1. Nhập tên, nội dung và chọn số sao.
  2. Nhấn "Gửi bình luận" để kiểm tra.
  3. Xác nhận bình luận mới xuất hiện trong danh sách.
- **Tải thêm bình luận**:
  1. Cuộn xuống và nhấn "Xem thêm" để tải 6 bình luận tiếp theo.
  2. Nhấn "Ẩn bớt" để quay lại danh sách ban đầu.
- **Xóa bình luận**:
  1. Nhấn nút 3 chấm (⋮) trên bình luận.
  2. Chọn "Xóa" và xác nhận để kiểm tra.
- **Cập nhật tự động**:
  1. Mở hai tab trình duyệt với cùng URL.
  2. Gửi bình luận từ tab thứ nhất và kiểm tra tab thứ hai tự động cập nhật.

---

### LƯU Ý
- Đảm bảo XAMPP đang chạy khi thực hiện các bước trên.
- Nếu gặp lỗi kết nối cơ sở dữ liệu, kiểm tra lại thông tin trong `connect.php`.
- File CSS (`recipe_detail.css`) và hình ảnh cần được đặt đúng thư mục tương ứng (ví dụ: `assets/img/`) để giao diện hiển thị đúng.

---

### LIÊN HỆ HỖ TRỢ
Nếu có vấn đề, vui lòng kiểm tra lại các bước hoặc liên hệ với tác giả qua email: chudinhminhquan1002@gmail.com, tthuuttrangg08022005@gmail.com.

Chúc bạn thực hiện thành công!