Tạo website “Thông tin công nghệ” bằng PHP + MySQL, tương thích WAMP cũ:

* phpMyAdmin 2.11.6
* MySQL 5.0.51
* PHP 5.2.6

Yêu cầu:

* Dùng mysqli
* Không dùng PDO
* Không dùng framework
* Không dùng Bootstrap
* Giao diện đơn giản bằng table giống đề thi
* Code ngắn gọn, dễ nhớ
* Không dùng cú pháp PHP mới

Database:

* databasetest

Bảng:

1. chude(idchude, tenchude)
2. taikhoan(idtaikhoan, masv, hodem, ten)
3. baiviet(idbaiviet, tenbaiviet, tomtat, noidung, ngaydang, hinh, idchude, idtaikhoan)

Tạo class ketnoi gồm:

* connect()
* laydulieu($sql)
* themxoasua($sql)

Kết nối:

```php
mysqli_connect("localhost","root","","databasetest");
mysqli_set_charset($con,"utf8");
```

Không dùng:

* utf8mb4
* htmlspecialchars
* trim
* addslashes
* PDO
* JOIN phức tạp

Khi lấy dữ liệu dùng:

```php
$data=array();

while($row=mysqli_fetch_assoc($kq)){
    $data[]=$row;
}
```

Cấu trúc:

* ketnoi.php
* index.php
* chitiet.php
* insert.php
* images/

Chức năng:

1. index.php

* Hiển thị bài viết:

  * hình
  * tên bài viết
  * tóm tắt
  * người đăng
  * ngày đăng
* Hiển thị chủ đề bên phải
* Click chủ đề lọc bài viết
* Click tên bài viết sang chitiet.php

2. chitiet.php

* Hiển thị:

  * tên bài viết
  * hình
  * nội dung
  * chủ đề
  * người đăng
  * ngày đăng

3. insert.php

* Thêm bài viết:

  * chủ đề
  * tên bài viết
  * tóm tắt
  * nội dung
  * upload hình
* Upload vào thư mục images
* Insert dữ liệu vào database
* Hiển thị danh sách bài viết dạng bảng:

  * STT
  * tên bài viết
  * chủ đề

Yêu cầu:

* Viết đầy đủ SQL tạo database + dữ liệu mẫu
* Dùng foreach để xuất dữ liệu
* Viết code đơn giản kiểu sinh viên đi thi
