# cse485-ms-03 — Phiếu 03: OOP MiniShop + Đăng nhập Session

MiniShop — chuyển từ mảng/hàm (Buổi 1–2) sang Class/Object (`Category`, `Product`), thêm đăng nhập giả lập bằng Session.

## 1. Yêu cầu môi trường

- XAMPP (Apache + PHP >= 8.0, vì `Product`/`Category` dùng constructor property promotion).
- Trình duyệt.

## 2. Cài đặt

1. Copy thư mục này vào `htdocs/minishop-03` (XAMPP).
2. Bật Apache trong XAMPP Control Panel.
3. Mở `http://localhost/minishop-03/dashboard.php` → sẽ bị redirect về `login.php` vì chưa đăng nhập (đúng yêu cầu guard).

## 3. Tài khoản đăng nhập (cứng, đúng CANONICAL-DATA)

| username | password |
|---|---|
| `admin` | `MiniShop@03` |

## 4. Cấu trúc file

```
minishop-03/
├── src/
│   ├── Category.php   # properties: id, name, description; method label()
│   └── Product.php    # properties: sku, name, categoryId, price, qty
│                       # methods: lineTotal(), stockLevel(), toArray()
├── data.php            # tạo 3 Category + 8 Product bằng new (khớp CANONICAL-DATA)
├── login.php            # form POST, session_start(), $_SESSION['auth']/['username']
├── dashboard.php         # guard + bảng object + tổng kho + form "đặt thử" lưu Session
├── logout.php            # clear + session_destroy()
└── README.md
```

## 5. Điểm quan trọng theo CLO Phiếu 03

- Bảng trong `dashboard.php` **không** tính `price * qty` trực tiếp ở view — luôn gọi `$p->lineTotal()` và `$p->stockLevel()`.
- Tổng kho tính bằng `inventoryValueFromObjects($productObjects)` trong `data.php`, kết quả đúng bằng **41380000**.
- `login.php` chỉ nhận **POST**; sai tài khoản → hiện lỗi, không lộ password ra URL.
- `dashboard.php` chặn truy cập khi `$_SESSION['auth']` rỗng → redirect `login.php`.
- Order "đặt thử" lưu vào `$_SESSION['orders'][]`, theo mẫu PRG (POST → `header('Location: ...')` → GET) để F5 không submit lại.
- `logout.php` xóa sạch `$_SESSION`, hủy session, quay về `login.php`.

## 6. Kịch bản test / quay video nộp bài

| Bước | Thao tác | Kết quả kỳ vọng |
|---|---|---|
| 1 | Mở `dashboard.php` khi chưa login | Redirect về `login.php` |
| 2 | Login sai mật khẩu | Ở lại `login.php`, hiện thông báo lỗi |
| 3 | Login `admin` / `MiniShop@03` | Vào `dashboard.php`, thấy 8 sản phẩm, tổng **41380000** |
| 4 | Thêm 2 order rồi F5 | Danh sách order vẫn còn (chứng minh Session) |
| 5 | Bấm "Đăng xuất" rồi mở lại `dashboard.php` | Bị chặn, quay về `login.php` |

## 7. Câu hỏi thuyết trình bắt buộc (trả lời trong video)

1. Hướng cấu trúc và hướng đối tượng khác nhau chỗ nào? Minh họa bằng `lineTotal($p)` (Buổi 2) so với `$p->lineTotal()` (Buổi 3).
2. Class và object khác nhau thế nào trong bài này? (`Product` là class — bản thiết kế; `$p` từng dòng trong `$productObjects` là object — thể hiện cụ thể như `KB-01`, `MS-01`…)
3. Vì sao dùng Session chứ không chỉ biến PHP thường? (HTTP stateless — biến thường mất sau mỗi request; Session lưu phía server, gắn với Session ID trong cookie trình duyệt nên "nhớ" được đăng nhập/order giữa các lần F5.)
