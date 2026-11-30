# C5/R4 — Phạm vi triển khai trên bản `dev` mới nhất

## 1. Nguyên tắc tích hợp

Phần triển khai này được tạo từ đúng bản `dev` có trong `BTL_LtrinhWeb.zip` mà nhóm cập nhật ngày 01/12/2026. Mục tiêu là bổ sung chức năng TV4 mà không thay thế toàn bộ dự án.

- Giữ nguyên các module và trang của TV1, TV2, TV3.
- Không xóa hoặc viết lại `database/01_schema.sql`, `database/02_seed.sql`, `AuthMiddleware`, `Controller`, `Router`, `Database`, `Csrf`, `Uploader`, `Paginator`, layout chung hoặc các model của thành viên khác.
- Tận dụng bảng gốc `users`, `posts`, `comments`, `products` và các lớp dùng chung; chỉ bổ sung bảng mở rộng C5/R4 bằng migration riêng.
- Các thay đổi tích hợp được giữ ở mức tối thiểu: route C5/R4, rule sitemap, cấu hình mặc định DB nhất quán với schema, và mở rộng nhỏ cho upload preview.

## 2. C5 — Hồ sơ thành viên

### Chức năng

- Xem và cập nhật họ tên, số điện thoại, địa chỉ.
- Hiển thị email tài khoản ở chế độ chỉ đọc.
- Upload ảnh đại diện JPG/PNG/WebP; kiểm tra lỗi upload, giới hạn 2 MB ở C5 và lưu bằng `Uploader` hiện có vào `public/uploads/avatars/`.
- Đổi mật khẩu sau khi xác minh mật khẩu hiện tại; mật khẩu mới tối thiểu 8 ký tự, xác nhận trùng khớp và được lưu bằng `password_hash()`.
- Các biểu mẫu POST đều xác minh CSRF; dữ liệu đầu ra được escape bằng helper `e()` hiện có.

### Thiết kế dữ liệu

- Đọc/tên/avatar/hash mật khẩu từ bảng `users` hiện có.
- Số điện thoại và địa chỉ lưu ở bảng mới `member_profiles`, có khóa ngoại đến `users(id)` và `ON DELETE CASCADE`.
- Không sửa cấu trúc bảng `users` do TV2 phụ trách.

## 3. R4 — Tin tức, SEO, bình luận và đánh giá

### Phía khách

- Danh sách bài viết đã xuất bản, tìm kiếm theo từ khóa, lọc danh mục và phân trang.
- Chi tiết bài viết với ngày đăng, ảnh bìa, nội dung đã lọc HTML, SEO metadata, bài liên quan và bình luận đã duyệt.
- Chỉ thành viên gửi bình luận bài viết/đánh giá sản phẩm. Nội dung được kiểm tra độ dài; đánh giá sản phẩm yêu cầu 1–5 sao.
- Bình luận/đánh giá mới luôn ở trạng thái `pending`, không xuất hiện công khai trước khi Admin duyệt.

### Khu vực Admin

- Danh sách bài viết, lọc từ khóa/trạng thái, phân trang.
- Tạo/sửa/xóa bài viết; quản lý slug, danh mục, mô tả ngắn, ảnh bìa, trạng thái đăng và các trường Meta Title/Description/Keywords.
- Nội dung soạn thảo WYSIWYG dùng JavaScript thuần, nhưng HTML vẫn được lọc lại ở server bằng allowlist trước khi lưu.
- Danh sách bình luận/đánh giá; lọc theo trạng thái/loại/từ khóa; chuyển `pending`/`visible`/`hidden` và xóa.

### Thiết kế dữ liệu

- Dùng lại bảng `posts` cho tiêu đề, slug, content, các trường SEO và trạng thái xuất bản.
- Metadata hiển thị R4 (`category`, `excerpt`, `cover_image`, `published_at`) lưu riêng ở bảng `post_details`, liên kết 1–1 đến `posts(id)`.
- Dùng lại bảng `comments` hiện có cho cả `post_id` và `product_id`; không tạo bảng bình luận trùng lặp.
- `database/04_c5_r4_seed.sql` dùng `INSERT IGNORE`, không cập nhật đè dữ liệu bài viết đã được nhóm chỉnh sửa.

## 4. Route được bổ sung

| Method | URL | Controller/action |
|---|---|---|
| GET | `/tai-khoan/ho-so` | `ProfileController::index` |
| POST | `/tai-khoan/ho-so` | `ProfileController::update` |
| POST | `/tai-khoan/ho-so/avatar` | `ProfileController::uploadAvatar` |
| GET | `/tai-khoan/doi-mat-khau` | `ProfileController::changePassword` |
| POST | `/tai-khoan/doi-mat-khau` | `ProfileController::updatePassword` |
| GET | `/tin-tuc` | `NewsController::index` |
| GET | `/tin-tuc/{slug}` | `NewsController::detail` |
| POST | `/tin-tuc/{slug}/binh-luan` | `CommentController::storePost` |
| POST | `/san-pham/{slug}/danh-gia` | `CommentController::storeProduct` |
| GET | `/sitemap.xml` | `SeoController::sitemap` |
| GET | `/admin/tin-tuc` | `NewsAdminController::index` |
| GET | `/admin/tin-tuc/them` | `NewsAdminController::create` |
| POST | `/admin/tin-tuc/tao` | `NewsAdminController::store` |
| GET | `/admin/tin-tuc/{id}/sua` | `NewsAdminController::edit` |
| POST | `/admin/tin-tuc/{id}/cap-nhat` | `NewsAdminController::update` |
| POST | `/admin/tin-tuc/{id}/xoa` | `NewsAdminController::delete` |
| GET | `/admin/binh-luan` | `CommentAdminController::index` |
| POST | `/admin/binh-luan/{id}/trang-thai` | `CommentAdminController::updateStatus` |
| POST | `/admin/binh-luan/{id}/xoa` | `CommentAdminController::delete` |

Các route `/`, `/health` và những route hiện hữu khác được giữ lại.

## 5. Các điểm phụ thuộc khi tích hợp

### C3 — Layout chung

Ở snapshot `dev` được gửi, `app/views/layouts/client_layout.php` và `admin_layout.php` vẫn là placeholder. Controller của C5/R4 dùng đúng `Controller::view()` hiện có và truyền nội dung qua biến `$content`; không thay thế layout chung. Khi C3 được tích hợp, layout cần render `$content`. Với Client, layout nên dùng thêm `$title`, `$metaDescription`, `$metaKeywords` để xuất `<title>`, description và keywords cho SEO.

### C4 — Đăng nhập/phân quyền

Ở snapshot `dev` được gửi, `AuthMiddleware` và `AuthController` vẫn là placeholder. `C5R4Access` là adapter riêng: nếu C4 cung cấp các hàm guard tương ứng thì adapter ưu tiên gọi chúng; fallback hiện nhận session với `user_id` hoặc `user.id`/`auth.user_id` và role `member`/`admin` hoặc `user.role`/`auth.role`. Khi ghép C4, cần thống nhất tên khóa session với TV3. Không nên thay toàn bộ middleware chung để chỉ phục vụ C5/R4.

### R3 — Đánh giá sản phẩm

`app/views/client/products/_reviews.php` là partial độc lập dành cho view chi tiết sản phẩm của TV3. TV3 include partial sau khi đã có `$product` với tối thiểu `id` và `slug`. Partial tự truy vấn đánh giá hiển thị, tính trung bình sao và hiển thị form cho thành viên; route POST được khai báo riêng tại `/san-pham/{slug}/danh-gia` nên không chiếm route GET chi tiết sản phẩm R3.

## 6. CSDL và cấu hình

Chạy `database/03_c5_r4_schema.sql` sau `01_schema.sql` và `02_seed.sql`; tiếp theo chạy `database/04_c5_r4_seed.sql`.

Nếu dùng Docker với volume MySQL mới, các tệp `.sql` trong `database/` được MySQL entrypoint nạp theo thứ tự tên. Nếu volume đã tồn tại, cần chạy migration/seed thủ công bằng hai lệnh trong README. Khi dùng `.env` đã tạo từ bản cũ, kiểm tra `DB_NAME=verde_sana` vì schema gốc `01_schema.sql` tạo và sử dụng database tên `verde_sana`.

## 7. Kiểm tra và giới hạn xác nhận

- Chạy `php -l` trên các PHP file thay đổi và `node --check` trên các JavaScript file mới/thay đổi.
- Kiểm tra cấu trúc HTML tĩnh và các đường dẫn tài nguyên nội bộ.
- Bản môi trường kiểm tra hiện tại không có PHP extension `pdo_mysql`, không có Docker CLI và không có MySQL server; vì vậy chưa xác nhận được truy vấn thực tế trên MySQL/Docker.
- Snapshot `dev` cũng chưa có C3 layout và C4 auth hoàn chỉnh; cần merge/ghép các phần đó trước khi xác nhận toàn bộ flow PHP sau đăng nhập và layout hiển thị hoàn chỉnh.
- Các trang HTML tĩnh là giao diện mẫu GĐ1; phần động PHP cần chạy cùng database, layout và auth đã tích hợp.
