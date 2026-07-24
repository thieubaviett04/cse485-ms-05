# Phiếu 05 — MVC Mini cho `categories` (`cse485-ms-05`)

Dự án Xây dựng Mô hình MVC Mini quản lý danh mục (`categories`) sử dụng PHP thuần + PDO.

## Cấu trúc Thư mục Dự án

```text
cse485-ms-05/
├── config/
│   ├── data.php
│   └── database.php
├── models/
│   └── CategoryModel.php
├── controllers/
│   └── CategoryController.php
├── views/
│   └── category/
│       ├── index.php
│       ├── create.php
│       └── edit.php
├── public/
│   ├── css/
│   │   └── style.css
│   └── index.php
├── ARCHITECTURE.md
└── README.md
```

## Checklist Đánh giá (Rubric Compliance)

- [x] Thêm / Sửa / Xóa được danh mục (Full CRUD Actions)
- [x] View không gọi `new PDO` / `db()` (Tách biệt HTML hoàn toàn)
- [x] Model không `echo` HTML (Chỉ làm việc với dữ liệu và trả mảng/boolean)
- [x] Front Controller sử dụng Whitelist Controller & Action
- [x] Flash Message lưu qua Session và xóa ngay sau 1 lần hiển thị (PRG Pattern)
- [x] Sơ đồ kiến trúc ASCII và giải trình bài toán P04 trong `ARCHITECTURE.md`

## Hướng dẫn Khởi chạy Dự án

1. Đảm bảo MySQL (XAMPP/Laragon) đang bật và có CSDL `minishop_cse485` kèm bảng `categories`.
2. Khởi chạy PHP Built-in Web Server:
   ```bash
   php -S localhost:8000 -t public
   ```
3. Truy cập trình duyệt:
   * **Danh sách danh mục:** [http://localhost:8000/index.php?controller=category&action=index](http://localhost:8000/index.php?controller=category&action=index)
   * **Thêm danh mục mới:** [http://localhost:8000/index.php?controller=category&action=create](http://localhost:8000/index.php?controller=category&action=create)