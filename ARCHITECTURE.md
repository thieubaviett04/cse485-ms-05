# Kiến trúc MVC Mini — cse485-ms-05

## 1. Sơ đồ ASCII Luồng "Thêm Category" (Create Category Flow)

```text
[Trình Duyệt] ──► (POST index.php?controller=category&action=create)
                        │
                        ▼
            [Front Controller (index.php)]
                        │ (Whitelist Check OK)
                        ▼
            [CategoryController::create()]
                        │
                        ├──► (Validation Input: $name)
                        │
                        ├──► [CategoryModel::create()] ──► [MySQL DB (minishop_cse485)]
                        │         (INSERT INTO categories)
                        │
                        ├──► [Set Session Flash: $_SESSION['flash']]
                        │
                        └──► [Redirect: index.php?controller=category&action=index]
                                    │
                                    ▼
                         (GET index request)
                                    │
                        [CategoryController::index()]
                                    │
                        [CategoryModel::all()] ──► Read DB Data
                                    │
                        [Render View: category/index.php]
                         (In Flash 1 lần & unset)
                                    │
                        [HTML Response sang Trình Duyệt]
```

## 2. Vì sao tách mô hình MVC giải quyết nỗi đau của 1 file P04?

1. **Tách biệt trách nhiệm (Separation of Concerns):** Ở P04, file `categories.php` "ôm hết" từ kết nối PDO, xử lý POST, truy vấn SQL đến `echo <table>`. Khi sửa giao diện HTML rất dễ chèn nhầm hoặc hỏng câu lệnh SQL.
2. **Dễ bảo trì và mở rộng:** Trong kiến trúc MVC, khi giao diện cần đổi style (CSS/HTML), ta chỉ sửa file View; khi logic xử lý thay đổi, ta chỉ sửa Controller; khi cấu trúc bảng dữ liệu thay đổi, ta chỉ sửa Model.
3. **Bảo mật hơn (Front Controller & Whitelist):** Mọi request đều đi qua `public/index.php` và được kiểm tra Whitelist Controller/Action trước khi thực thi, tránh việc người dùng truy cập trực tiếp file hoặc thực thi file tùy ý.
4. **Tránh trùng lặp code (Reusability):** Kết nối CSDL và xử lý truy vấn dữ liệu nằm gọn trong Model, cho phép tái sử dụng ở nhiều Controller khác nhau mà không cần copy-paste câu lệnh SQL.
5. **Tránh lỗi F5 trùng lặp dữ liệu (PRG Pattern):** Sử dụng Pattern Post/Redirect/Get kết hợp Flash Session giúp hiển thị thông báo thành công đúng 1 lần mà không bị chèn trùng dữ liệu khi người dùng ấn F5.
