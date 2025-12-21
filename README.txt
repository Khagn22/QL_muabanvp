QL MUABANVP - He thong quan ly mua ban thiet bi van phong (PHP + MySQL)

1) Yeu cau
- XAMPP (Apache + MySQL)
- PHP 8+ (XAMPP mac dinh)

2) Cai dat
- Copy thu muc ql_muabanvp vao: xampp/htdocs/
- Tao database: ql_muabanvp
- Import file: sql/ql_muabanvp.sql

3) Tai khoan mac dinh
- Ten dang nhap: admin
- Mat khau: admin123
- Vai tro: chu
- Ten dang nhap: quanly
- Mat khau: 123456
- Vai tro: quan_ly
- Ten dang nhap: nv1
- Mat khau: 123456
- Vai tro: nhan_vien

4) Duong dan chay
- http://localhost/ql_muabanvp/index.php

5) Luu y bao mat
- Tat ca truy van su dung PDO prepared statements (khuyen nghi theo OWASP).
- Form POST co CSRF token, kiem tra o backend.
- Sau khi dang nhap co session_regenerate_id().
