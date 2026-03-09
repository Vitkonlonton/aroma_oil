PHP MVC Project

##  Giới thiệu dự án

Đây là một dự án **PHP thuần được xây dựng theo mô hình MVC (Model – View – Controller)**.  
Mục tiêu của dự án là xây dựng một cấu trúc web rõ ràng, dễ mở rộng và dễ bảo trì.

Mô hình **MVC** giúp tách biệt các thành phần trong hệ thống:

- **Model:** xử lý dữ liệu và làm việc với cơ sở dữ liệu  
- **View:** hiển thị giao diện cho người dùng  
- **Controller:** xử lý logic và điều hướng giữa Model và View  

Nhờ đó dự án có:

- Cấu trúc code rõ ràng
- Dễ phát triển thêm tính năng
- Dễ bảo trì và nâng cấp

Dự án phù hợp để phát triển các hệ thống web như:

- Website bán hàng
- Hệ thống quản lý sản phẩm
- Website thương mại điện tử
- Các ứng dụng web quy mô vừa và nhỏ

---

#  Công nghệ sử dụng

- **PHP (Pure PHP)**
- **MySQL**
- **Laragon**
- **HTML / CSS / JavaScript**
- **MVC Architecture**

---

#  Cấu trúc thư mục dự án
project_name/
│
├── app/
│ ├── controllers/ # Controller xử lý logic
│ ├── models/ # Model thao tác database
│ ├── views/ # Giao diện người dùng
│ ├── core/ # Router, Base Controller, Model
│
├── public/
│ ├── css/
│ ├── js/
│ ├── images/
│
├── config/
│ └── database.php # Cấu hình database
│
├── index.php # Điểm khởi chạy ứng dụng
└── .htaccess # Rewrite URL


---

#  Yêu cầu hệ thống

Trước khi chạy dự án cần chuẩn bị:

- **Windows 10 / Windows 11**
- **Laragon (Apache + PHP + MySQL)**
- **Trình duyệt:** Google Chrome hoặc Microsoft Edge
- **IDE:** Visual Studio Code (khuyến nghị)

---

#  Hướng dẫn cài đặt và chạy dự án

## 1. Cài đặt Laragon

Tải và cài đặt Laragon tại: https://laragon.org/download/

## 2. Đưa dự án vào Laragon

Mở thư mục: C:\laragon\www

Sau đó copy toàn bộ thư mục dự án vào đây.

Ví dụ: C:\laragon\www\mvc_project

## 3. Tạo Database

Mở: Laragon → Menu → Database → HeidiSQL

Tạo database mới: mvc_project

Nếu có file `.sql`:

1. Chọn database vừa tạo
2. Chọn **File → Run SQL file**
3. Import file `.sql`

---

## 4. Cấu hình Database

Mở file: app/core/Model.php

Cấu hình kết nối:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "mvc_project";

## 5. Cấu hình đường dẫn dự án 

Mở file: index.php

Sửa biến:

define("BASE_URL", "/mvc_project/");

## 6. Chạy dự án

Mở trình duyệt và truy cập: http://localhost/mvc_project

Nếu website hiển thị giao diện bình thường nghĩa là dự án đã chạy thành công.
