USE verde_sana_db;
SET NAMES utf8mb4;

-- 1. Tài khoản mẫu (Mật khẩu mặc định của tất cả tài khoản demo là: password)
INSERT INTO users (
  user_code, name, email, phone, password_hash, role, avatar,
  address_street, address_ward, address_city, is_locked, lock_reason
) VALUES
('ND001', 'Nguyễn Minh Quân', 'admin@verdesana.vn', '0901234567',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin',
 'assets/images/avatars/avatar-default.png',
 '268 Lý Thường Kiệt', 'Phường Diên Hồng', 'TP. Hồ Chí Minh', 0, NULL),
('ND002', 'Nguyễn Minh Anh', 'minhanh@example.com', '0901234567',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'member',
 'assets/images/avatars/avatar-member-01.jpg',
 '45 Trần Hưng Đạo', 'Phường Cầu Ông Lãnh', 'TP. Hồ Chí Minh', 0, NULL),
('ND003', 'Trần Minh', 'minh.tran@example.com', '0987654321',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'member',
 'assets/images/avatars/avatar-member-02.jpg',
 '45 Nguyễn Tri Phương', 'Phường Vườn Lài', 'TP. Hồ Chí Minh', 0, NULL),
('ND004', 'Lê Anh', 'anh.le@example.com', '0932111222',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'member',
 'assets/images/avatars/avatar-default.png',
 '12 Sư Vạn Hạnh', 'Phường Hòa Hưng', 'TP. Hồ Chí Minh', 0, NULL),
('ND005', 'Võ Thành Đạt', 'dat.vo@example.com', '0978123456',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'member',
 'assets/images/avatars/avatar-default.png',
 '88 Cách Mạng Tháng Tám', 'Phường Bàn Cờ', 'TP. Hồ Chí Minh', 1, 'spam');

-- 2. Cấu hình thương hiệu
INSERT INTO settings (
  id, company_name, slogan, short_intro, logo, phone, email, address, opening_hours
) VALUES (
  1,
  'Công ty TNHH Verde Sana',
  'Tươi xanh mỗi ngày – Trọn vị lành mạnh',
  'Verde Sana mang đến các lựa chọn Salad và thức uống từ nguyên liệu tươi, với thực đơn đa dạng và khả năng tùy chọn thành phần để phù hợp sở thích của mỗi khách hàng.',
  'assets/images/brand/logo-verdesana.png',
  '028 3868 9999',
  'lienhe@verdesana.vn',
  '268 Lý Thường Kiệt, Quận 10, TP. Hồ Chí Minh',
  '08:00 – 20:00 (Thứ Hai – Chủ Nhật)'
);

-- 3. 3 Banner Carousel trang chủ
INSERT INTO banners (title, description, cta_label, cta_url, image, sort_order, is_active) VALUES
('Tươi ngon trong từng lựa chọn',
 'Khám phá những tô Salad đầy màu sắc và thức uống được chuẩn bị từ các nguyên liệu đa dạng, phù hợp với nhịp sống năng động.',
 'Khám phá thực đơn', '/san-pham', 'assets/images/banners/hero-01-tuoi-ngon.jpg', 1, 1),
('Tạo nên tô Salad của riêng bạn',
 'Tự chọn nền rau, protein, topping và Sauce để kết hợp thành món ăn theo sở thích.',
 'Tự trộn Salad ngay', '/tu-tron-salad', 'assets/images/banners/hero-02-tu-tron-salad.jpg', 2, 1),
('Thêm lựa chọn xanh cho mỗi ngày',
 'Salad, nước ép lạnh và Smoothie – nhiều lựa chọn để bạn làm mới thực đơn hàng ngày.',
 'Xem sản phẩm', '/san-pham', 'assets/images/banners/hero-03-lua-chon-xanh.jpg', 3, 1);

-- 4. Nội dung Giới thiệu
INSERT INTO about_content (id, title, content, image, gallery_images) VALUES (
  1,
  'Câu chuyện Verde Sana',
  '<p>Verde Sana bắt đầu từ ý tưởng tạo ra một địa điểm để khách hàng có thêm lựa chọn cho những bữa ăn hàng ngày. Chúng tôi kết hợp Salad, thức uống từ rau củ và trái cây với cách lựa chọn thành phần linh hoạt.</p><h2>Tầm nhìn & Sứ mệnh</h2><p>Mang đến trải nghiệm lựa chọn món ăn linh hoạt, thông tin rõ ràng và dịch vụ thuận tiện; khuyến khích khách hàng khám phá sự đa dạng của nguyên liệu rau củ và trái cây trong thực đơn.</p><h2>Công nghệ Cold-Pressed</h2><p>Phương pháp ép thủy lực không sinh nhiệt giúp giữ trọn màu sắc tự nhiên và hương vị thanh ngọt nguyên bản của rau củ trái cây tươi.</p>',
  'assets/images/about/about-01-nong-trai.jpg',
  JSON_ARRAY(
    'assets/images/about/about-01-nong-trai.jpg',
    'assets/images/about/about-02-nguyen-lieu.jpg',
    'assets/images/about/about-03-che-bien.jpg',
    'assets/images/about/about-04-doi-ngu.jpg'
  )
);

-- 5. 12 Câu hỏi thường gặp (FAQ) chia 4 nhóm
INSERT INTO faqs (faq_code, category, question, answer, sort_order, is_active) VALUES
('FAQ001', 'Bảo quản nước ép lạnh', 'Nước ép lạnh nên được bảo quản như thế nào?', 'Bạn nên giữ sản phẩm ở nhiệt độ mát từ 2–5°C theo hướng dẫn trên nhãn và tránh để ở môi trường nóng trong thời gian dài.', 1, 1),
('FAQ002', 'Bảo quản nước ép lạnh', 'Sau khi mở chai, tôi nên sử dụng trong bao lâu?', 'Nên sử dụng hết trong vòng 24 giờ sau khi mở nắp và luôn giữ lạnh để đảm bảo hương vị tươi ngon nhất.', 2, 1),
('FAQ003', 'Bảo quản nước ép lạnh', 'Nước ép có thể tách lớp không?', 'Một số loại nước ép từ nguyên liệu tự nhiên có thể tách lớp nhẹ. Bạn chỉ cần lắc đều trước khi thưởng thức.', 3, 1),
('FAQ004', 'Chế độ Detox', 'Verde Sana có những gói Detox nào?', 'Thực đơn có các lựa chọn 1 ngày (199.000₫), 3 ngày (549.000₫) và 7 ngày (1.199.000₫) hiển thị rõ tại trang Tự trộn Salad & Bảng giá.', 4, 1),
('FAQ005', 'Chế độ Detox', 'Tôi có thể chọn gói Detox theo sở thích không?', 'Bạn có thể tham khảo thành phần từng gói và chọn liệu trình phù hợp nhu cầu cá nhân. Các gói đồ uống không thay thế lời khuyên y tế.', 5, 1),
('FAQ006', 'Chế độ Detox', 'Tôi có thể thay đổi sản phẩm trong combo không?', 'Bạn có thể ghi chú yêu cầu đổi vị tại bước Thanh toán hoặc liên hệ cửa hàng để được hỗ trợ kiểm tra tồn kho.', 6, 1),
('FAQ007', 'Giao hàng', 'Verde Sana có giao hàng không?', 'Có. Chúng tôi hỗ trợ giao lạnh nội thành TP. Hồ Chí Minh và miễn phí vận chuyển cho đơn từ 250.000₫.', 7, 1),
('FAQ008', 'Giao hàng', 'Tôi có thể chọn khung giờ giao hàng không?', 'Bạn có thể chọn một trong các khung giờ giao tươi từ 08:00 đến 20:00 ngay tại biểu mẫu Thanh toán.', 8, 1),
('FAQ009', 'Giao hàng', 'Tôi có thể theo dõi đơn hàng ở đâu?', 'Sau khi đăng nhập, bạn truy cập mục Lịch sử đơn hàng trong tài khoản thành viên để xem chi tiết và trạng thái đơn.', 9, 1),
('FAQ010', 'Dị ứng thành phần trong Sauce', 'Sauce có thể chứa thành phần gây dị ứng không?', 'Một số loại Sauce có thể chứa mè, trứng, sữa hoặc đậu nành. Vui lòng xem kỹ thành phần hoặc liên hệ cửa hàng trước khi đặt.', 10, 1),
('FAQ011', 'Dị ứng thành phần trong Sauce', 'Tôi có thể yêu cầu bỏ Sauce không?', 'Có. Trên trang Tự trộn Salad, bạn có thể chọn tùy chọn "Không dùng Sauce" (0₫ / 0 kcal) hoặc ghi chú thêm khi thanh toán.', 11, 1),
('FAQ012', 'Dị ứng thành phần trong Sauce', 'Tôi bị dị ứng thực phẩm, cần làm gì khi đặt món?', 'Vui lòng ghi rõ nguyên liệu cần tránh ở mục Ghi chú ăn kiêng và liên hệ hotline 028 3868 9999 để cửa hàng xác nhận an toàn.', 12, 1);

-- 6. Liên hệ mẫu
INSERT INTO contacts (contact_code, name, email, phone, subject, message, admin_reply, status) VALUES
('LH001', 'Trần Minh', 'minh@example.com', '0987654321', 'Hỏi về thực đơn tuần', 'Mình muốn hỏi Verde Sana có gói đặt Salad trưa cố định cho nhóm 5 người không?', NULL, 'unread'),
('LH002', 'Lê Anh', 'anh@example.com', '0932111222', 'Đặt tiệc nhóm doanh nghiệp', 'Công ty mình cần đặt 30 phần Salad và 30 chai Cold-Pressed Juice vào thứ Sáu tuần này.', NULL, 'read'),
('LH003', 'Nguyễn Hà', 'ha@example.com', '0909555666', 'Góp ý sản phẩm', 'Mình rất thích Chicken Balance Salad, mong quán có thêm tùy chọn sốt bơ chanh.', 'Cảm ơn chị Hà đã góp ý! Đội ngũ bếp của Verde Sana đã ghi nhận để bổ sung vào thực đơn tháng tới.', 'replied');

-- 7. 4 Danh mục sản phẩm
INSERT INTO categories (name, slug, description, image, sort_order) VALUES
('Salad', 'salad', 'Những món Salad kết hợp rau tươi, nguồn đạm lành mạnh và Sauce đặc trưng.', 'assets/images/categories/cat_salad.jpg', 1),
('Cold-Pressed Juice', 'cold-pressed-juice', 'Nước ép thủy lực không sinh nhiệt giữ trọn hương vị rau củ quả tự nhiên.', 'assets/images/categories/cat_juice.jpg', 2),
('Smoothie', 'smoothie', 'Sinh tố kết hợp trái cây tươi, yến mạch và sữa chua giàu năng lượng.', 'assets/images/categories/cat_smoothie.jpg', 3),
('Detox', 'detox', 'Các dòng thức uống thanh lọc và combo liệu trình 1 – 3 – 7 ngày.', 'assets/images/categories/cat_detox.jpg', 4);

-- 8. 12 Sản phẩm chuẩn thực đơn Verde Sana
INSERT INTO products (
  product_code, category_id, name, slug, description, long_description, ingredients, sauce_options,
  serving, variants_json, goals, price, image, detail_images_json,
  kcal, protein, carbs, fat, meta_title, meta_description, meta_keywords, is_featured, is_active
) VALUES
('SP001', 1, 'Garden Fresh Salad', 'garden-fresh-salad',
 'Món Salad với nhiều thành phần rau củ và topping, kết hợp Sauce mè rang.',
 'Garden Fresh Salad mang đến sự giòn ngọt tự nhiên từ xà lách tươi, cà chua bi, dưa leo, bắp ngọt cùng hạt dinh dưỡng rang thơm, hòa quyện với Sauce mè rang.',
 'Xà lách, Cà chua bi, Dưa leo, Bắp ngọt, Hạt dinh dưỡng',
 'Sauce mè rang, Sauce Balsamic, Sauce chanh',
 'Phần tiêu chuẩn', NULL, 'light', 89000,
 'assets/images/products/salad-garden-fresh.jpg', NULL,
 240, 9.0, 26.0, 11.0,
 'Garden Fresh Salad — Verde Sana', 'Salad rau củ tươi giòn kèm hạt dinh dưỡng và Sauce mè rang.', 'salad tươi, garden fresh salad, verde sana', 1, 1),

('SP002', 1, 'Chickpea Veggie Salad', 'chickpea-veggie-salad',
 'Món Salad kết hợp rau củ với đậu gà và các topping.',
 'Nguồn đạm thực vật tự nhiên từ đậu gà bùi béo kết hợp rau xanh, cà chua, dưa leo và bắp ngọt giúp no lâu mà vẫn nhẹ bụng.',
 'Rau xanh, Đậu gà, Cà chua, Dưa leo, Bắp ngọt',
 'Sauce Balsamic, Sauce chanh, Sauce mè rang',
 'Phần tiêu chuẩn', NULL, 'protein,energy', 95000,
 'assets/images/products/salad-chickpea-veggie.jpg', NULL,
 310, 14.0, 42.0, 9.0,
 'Chickpea Veggie Salad — Verde Sana', 'Salad đậu gà giàu đạm thực vật và rau củ tươi sạch.', 'salad đậu gà, chickpea salad, eat clean', 0, 1),

('SP003', 1, 'Chicken Balance Salad', 'chicken-balance-salad',
 'Salad kết hợp rau xanh, ức gà và các topping, có thể lựa chọn Sauce theo sở thích.',
 'Chicken Balance Salad kết hợp xà lách tươi, ức gà áp chảo mềm ngọt, cà chua bi và bắp ngọt. Các thành phần được chuẩn bị riêng và bạn có thể chọn Sauce theo khẩu vị.',
 'Xà lách, Ức gà, Cà chua bi, Bắp ngọt',
 'Sauce mè rang, Sauce Balsamic, Sauce Caesar, Sauce chanh',
 'Phần tiêu chuẩn', NULL, 'protein,light', 109000,
 'assets/images/products/salad-chicken-balance.jpg',
 JSON_ARRAY('assets/images/products/details/chicken-balance-detail-01.jpg', 'assets/images/products/details/chicken-balance-detail-02.jpg'),
 420, 32.0, 35.0, 14.0,
 'Chicken Balance Salad — Salad ức gà giàu đạm', 'Salad ức gà áp chảo, xà lách tươi, cà chua bi giàu Protein 32g.', 'salad ức gà, chicken balance salad, giàu protein', 1, 1),

('SP004', 1, 'Mediterranean Salad', 'mediterranean-salad',
 'Salad lấy cảm hứng từ các nguyên liệu thường gặp trong phong cách Địa Trung Hải.',
 'Sự hòa quyện tinh tế giữa rau xanh tươi, cà chua, dưa leo, quả olive đậm vị và phô mai feta béo nhẹ.',
 'Rau xanh, Cà chua, Dưa leo, Olive, Phô mai feta',
 'Sauce Balsamic, Sauce chanh',
 'Phần tiêu chuẩn', NULL, 'light,energy', 99000,
 'assets/images/products/salad-mediterranean.jpg', NULL,
 340, 12.0, 28.0, 19.0,
 'Mediterranean Salad — Salad Địa Trung Hải', 'Salad olive, phô mai feta và rau củ phong cách Địa Trung Hải.', 'salad địa trung hải, olive, feta', 0, 1),

('SP005', 2, 'Green Detox Juice', 'green-detox-juice',
 'Thức uống phối hợp táo, dưa leo và rau xanh, có hương vị thanh nhẹ.',
 'Ép lạnh thủy lực không sinh nhiệt từ táo tươi, dưa leo và rau xanh, giữ trọn vị thanh mát tự nhiên không đường tinh luyện.',
 'Táo, Dưa leo, Rau xanh', NULL,
 '300 ml / 500 ml',
 JSON_ARRAY(JSON_OBJECT('label', '300 ml', 'price', 49000), JSON_OBJECT('label', '500 ml', 'price', 69000)),
 'detox,light', 49000,
 'assets/images/products/juice-green-detox.jpg', NULL,
 110, 2.0, 24.0, 0.5,
 'Green Detox Juice — Nước ép lạnh xanh', 'Nước ép lạnh táo, dưa leo và rau xanh thanh nhẹ.', 'nước ép lạnh, green detox juice, cold-pressed', 1, 1),

('SP006', 2, 'Orange Glow Juice', 'orange-glow-juice',
 'Thức uống có hương vị cam và cà rốt.',
 'Nước ép lạnh cam vàng kết hợp cà rốt tươi ngọt dịu, bổ sung vitamin C tự nhiên cho ngày dài năng động.',
 'Cam, Cà rốt', NULL,
 '300 ml / 500 ml',
 JSON_ARRAY(JSON_OBJECT('label', '300 ml', 'price', 45000), JSON_OBJECT('label', '500 ml', 'price', 65000)),
 'energy,light', 45000,
 'assets/images/products/juice-orange-glow.jpg', NULL,
 125, 2.0, 29.0, 0.4,
 'Orange Glow Juice — Nước ép cam cà rốt', 'Nước ép lạnh cam và cà rốt tươi ngon nguyên chất.', 'nước ép cam, cà rốt, cold-pressed juice', 0, 1),

('SP007', 2, 'Pineapple Mint Juice', 'pineapple-mint-juice',
 'Sự kết hợp giữa vị trái cây và hương bạc hà.',
 'Vị chua ngọt tươi mới từ dứa chín quyện cùng hương lá bạc hà the mát sảng khoái.',
 'Dứa, Bạc hà', NULL,
 '300 ml / 500 ml',
 JSON_ARRAY(JSON_OBJECT('label', '300 ml', 'price', 49000), JSON_OBJECT('label', '500 ml', 'price', 69000)),
 'energy', 49000,
 'assets/images/products/juice-pineapple-mint.jpg', NULL,
 130, 1.5, 31.0, 0.3,
 'Pineapple Mint Juice — Nước ép dứa bạc hà', 'Nước ép dứa tươi kết hợp lá bạc hà mát lạnh.', 'nước ép dứa, bạc hà, verde sana', 0, 1),

('SP008', 3, 'Berry Smoothie', 'berry-smoothie',
 'Smoothie kết hợp các loại trái cây có hương vị berry.',
 'Sinh tố xay mịn từ dâu tây, việt quất và chuối chín tự nhiên, giàu chất chống oxy hóa.',
 'Dâu, Việt quất, Chuối', NULL,
 '350 ml', NULL, 'light,energy', 59000,
 'assets/images/products/smoothie-berry.jpg', NULL,
 210, 6.0, 39.0, 3.5,
 'Berry Smoothie — Sinh tố dâu việt quất', 'Smoothie dâu, việt quất và chuối mịn ngọt tự nhiên.', 'smoothie berry, dâu, việt quất', 0, 1),

('SP009', 3, 'Mango Smoothie', 'mango-smoothie',
 'Smoothie với hương vị xoài nhiệt đới.',
 'Xoài chín vàng hòa cùng chuối và sữa chua thanh nhẹ tạo nên ly sinh tố sánh mịn hấp dẫn.',
 'Xoài, Chuối, Sữa chua', NULL,
 '350 ml', NULL, 'energy', 55000,
 'assets/images/products/smoothie-mango.jpg', NULL,
 225, 5.5, 44.0, 3.0,
 'Mango Smoothie — Sinh tố xoài nhiệt đới', 'Smoothie xoài chín, chuối và sữa chua mát lành.', 'smoothie xoài, mango smoothie', 0, 1),

('SP010', 3, 'Banana Oat Smoothie', 'banana-oat-smoothie',
 'Smoothie kết hợp chuối và yến mạch.',
 'Lựa chọn giàu năng lượng cho bữa sáng hoặc trước khi tập luyện với chuối chín và yến mạch cán dẹt.',
 'Chuối, Yến mạch, Sữa hạt', NULL,
 '350 ml', NULL, 'energy,protein', 55000,
 'assets/images/products/smoothie-banana-oat.jpg', NULL,
 270, 9.0, 48.0, 4.5,
 'Banana Oat Smoothie — Sinh tố chuối yến mạch', 'Smoothie chuối yến mạch giàu năng lượng và chất xơ.', 'smoothie chuối, yến mạch', 0, 1),

('SP011', 4, 'Pure Green Detox', 'pure-green-detox',
 'Thức uống phối hợp các nguyên liệu xanh.',
 'Công thức Detox nguyên chất từ táo, dưa leo và cần tây ép lạnh chậm giúp thanh lọc nhẹ nhàng.',
 'Táo, Dưa leo, Cần tây', NULL,
 '300 ml / 500 ml',
 JSON_ARRAY(JSON_OBJECT('label', '300 ml', 'price', 65000), JSON_OBJECT('label', '500 ml', 'price', 85000)),
 'detox,light', 65000,
 'assets/images/products/detox-pure-green.jpg', NULL,
 95, 2.0, 21.0, 0.4,
 'Pure Green Detox — Thức uống thanh lọc xanh', 'Detox ép lạnh từ táo, dưa leo và cần tây nguyên chất.', 'pure green detox, cần tây, detox', 0, 1),

('SP012', 4, 'Daily Detox Combo', 'daily-detox-combo',
 'Combo gồm các lựa chọn thức uống được sắp xếp theo thực đơn cửa hàng.',
 'Bộ thức uống Detox mẫu dùng trong 1 ngày với hương vị đa dạng từ rau xanh và trái cây tươi ép lạnh.',
 'Bộ 4 chai Cold-Pressed & Detox theo thực đơn ngày', NULL,
 'Combo 1 ngày', NULL, 'detox', 199000,
 'assets/images/products/detox-combo-1-ngay.jpg', NULL,
 420, 8.0, 92.0, 2.0,
 'Daily Detox Combo — Gói Detox 1 ngày', 'Combo thức uống thanh lọc 1 ngày chuẩn Verde Sana.', 'daily detox combo, gói detox 1 ngày', 0, 1);

-- 9. 16 Nguyên liệu Tự trộn Salad (4 nhóm)
INSERT INTO salad_ingredients (ingredient_code, name, group_type, amount, unit, price, kcal, image) VALUES
('NL01', 'Xà lách Romaine', 'base', 100, 'g', 15000, 15, 'assets/images/salad-builder/group-base.jpg'),
('NL02', 'Spinach (rau chân vịt)', 'base', 100, 'g', 18000, 20, 'assets/images/salad-builder/group-base.jpg'),
('NL03', 'Mix rau xanh', 'base', 100, 'g', 20000, 25, 'assets/images/salad-builder/group-base.jpg'),
('NL04', 'Ức gà áp chảo', 'protein', 80, 'g', 30000, 165, 'assets/images/salad-builder/group-protein.jpg'),
('NL05', 'Trứng luộc', 'protein', 1, 'quả (60g)', 15000, 78, 'assets/images/salad-builder/group-protein.jpg'),
('NL06', 'Đậu gà', 'protein', 80, 'g', 20000, 120, 'assets/images/salad-builder/group-protein.jpg'),
('NL07', 'Tofu', 'protein', 80, 'g', 18000, 90, 'assets/images/salad-builder/group-protein.jpg'),
('NL08', 'Bắp ngọt', 'topping', 40, 'g', 10000, 45, 'assets/images/salad-builder/group-topping.jpg'),
('NL09', 'Cà chua bi', 'topping', 50, 'g', 12000, 20, 'assets/images/salad-builder/group-topping.jpg'),
('NL10', 'Dưa leo', 'topping', 50, 'g', 10000, 15, 'assets/images/salad-builder/group-topping.jpg'),
('NL11', 'Hạt hỗn hợp', 'topping', 20, 'g', 15000, 60, 'assets/images/salad-builder/group-topping.jpg'),
('NL12', 'Olive', 'topping', 30, 'g', 15000, 40, 'assets/images/salad-builder/group-topping.jpg'),
('NL13', 'Sauce mè rang', 'sauce', 30, 'ml', 12000, 90, 'assets/images/salad-builder/group-sauce.jpg'),
('NL14', 'Sauce Balsamic', 'sauce', 30, 'ml', 12000, 45, 'assets/images/salad-builder/group-sauce.jpg'),
('NL15', 'Sauce Caesar', 'sauce', 30, 'ml', 15000, 110, 'assets/images/salad-builder/group-sauce.jpg'),
('NL16', 'Sauce chanh', 'sauce', 30, 'ml', 10000, 35, 'assets/images/salad-builder/group-sauce.jpg');

-- 10. Giỏ hàng mẫu (phục vụ Admin Tab 2)
INSERT INTO carts (cart_code, user_id, session_id, status) VALUES
('GH001', 2, 'sess_member_001', 'ordered'),
('GH002', 3, 'sess_member_002', 'active'),
('GH003', NULL, 'sess_guest_89a2', 'abandoned');

INSERT INTO cart_items (cart_id, product_id, item_type, name, variant_label, unit_price, quantity, image, custom_data) VALUES
(1, 1, 'product', 'Garden Fresh Salad', 'Phần tiêu chuẩn', 89000, 1, 'assets/images/products/salad-garden-fresh.jpg', NULL),
(1, NULL, 'custom_salad', 'Salad tự trộn', NULL, 72000, 1, NULL, JSON_OBJECT('base', 'Xà lách Romaine', 'protein', 'Ức gà áp chảo', 'toppings', 'Cà chua bi', 'sauce', 'Sauce mè rang', 'kcal', 290)),
(2, 3, 'product', 'Chicken Balance Salad', 'Phần tiêu chuẩn', 109000, 1, 'assets/images/products/salad-chicken-balance.jpg', NULL),
(2, 5, 'product', 'Green Detox Juice', '300 ml', 49000, 1, 'assets/images/products/juice-green-detox.jpg', NULL),
(3, 1, 'product', 'Garden Fresh Salad', 'Phần tiêu chuẩn', 89000, 1, 'assets/images/products/salad-garden-fresh.jpg', NULL);

-- 11. Đơn hàng mẫu
INSERT INTO orders (
  order_code, user_id, cart_id, customer_name, customer_phone, customer_email,
  customer_address, delivery_slot, dietary_note, payment_method,
  subtotal, delivery_fee, total, status
) VALUES
('VS-20261120-1001', 2, 1, 'Nguyễn Minh Anh', '0901234567', 'minhanh@example.com',
 '45 Trần Hưng Đạo, Phường Cầu Ông Lãnh, Quận 1, TP. Hồ Chí Minh', '12:00 – 15:00',
 'Để sốt riêng giúp mình', 'bank_transfer', 318000, 0, 318000, 'completed'),
('VS-20261124-1002', 2, NULL, 'Nguyễn Minh Anh', '0901234567', 'minhanh@example.com',
 '45 Trần Hưng Đạo, Phường Cầu Ông Lãnh, Quận 1, TP. Hồ Chí Minh', '15:00 – 18:00',
 '', 'cod', 158000, 25000, 183000, 'delivering'),
('VS-20261128-1003', 3, NULL, 'Trần Minh', '0987654321', 'minh.tran@example.com',
 '45 Nguyễn Tri Phương, Phường Vườn Lài, TP. Hồ Chí Minh', '10:00 – 12:00',
 'Không hành tây', 'cod', 109000, 25000, 134000, 'pending');

INSERT INTO order_items (order_id, product_id, item_type, name, quantity, unit_price, custom_data) VALUES
(1, 1, 'product', 'Garden Fresh Salad', 1, 89000, NULL),
(1, NULL, 'custom_salad', 'Salad tự trộn', 1, 72000, JSON_OBJECT('base', 'Xà lách Romaine', 'protein', 'Ức gà áp chảo', 'toppings', 'Cà chua bi', 'sauce', 'Sauce mè rang', 'kcal', 290)),
(1, 5, 'product', 'Green Detox Juice (300 ml)', 2, 49000, NULL),
(1, 8, 'product', 'Berry Smoothie', 1, 59000, NULL),
(2, 3, 'product', 'Chicken Balance Salad', 1, 109000, NULL),
(2, 5, 'product', 'Green Detox Juice (300 ml)', 1, 49000, NULL),
(3, 3, 'product', 'Chicken Balance Salad', 1, 109000, NULL);

-- 12. 5 Bài viết Tin tức chuẩn SEO
INSERT INTO posts (
  post_code, title, slug, category, summary, content, cover_image,
  author_name, meta_title, meta_description, meta_keywords, is_featured, is_published
) VALUES
('BV01', '5 gợi ý để làm mới bữa ăn với Salad', '5-goi-y-lam-moi-bua-an-salad', 'Eat Clean',
 'Từ việc chọn nền rau đến kết hợp topping, hãy khám phá một số cách tạo nên tô Salad đa dạng.',
 '<p>Salad không chỉ là món ăn kèm mà hoàn toàn có thể trở thành bữa chính đầy đủ dưỡng chất nếu bạn biết cách biến tấu linh hoạt.</p><h2>1. Thay đổi nền rau theo mùa</h2><p>Bên cạnh xà lách Romaine giòn ngọt, bạn có thể luân phiên rau chân vịt Spinach hoặc mix nhiều loại rau xanh.</p><h2>2. Đa dạng hóa nguồn đạm (Protein)</h2><p>Kết hợp ức gà áp chảo, trứng luộc, đậu gà hoặc Tofu giúp no lâu suốt buổi chiều làm việc.</p><blockquote>“Một tô Salad ngon là sự cân bằng giữa độ giòn của rau tươi, vị đậm đà của nguồn đạm và sự kết nối hài hòa từ nước sốt.”</blockquote><h2>3. Tạo điểm nhấn với Topping và Sauce</h2><p>Thêm hạt hỗn hợp, cà chua bi, olive cùng Sauce mè rang hoặc Sauce chanh để hoàn thiện hương vị.</p>',
 'assets/images/news/news-01-lam-moi-bua-an-salad.jpg', 'Verde Sana',
 '5 gợi ý để làm mới bữa ăn với Salad — Verde Sana',
 'Khám phá cách phối hợp nền rau, đạm, topping và Sauce để làm mới bữa ăn Eat Clean với Salad.',
 'Verde Sana, Salad, Eat Clean, Sauce mè rang', 1, 1),

('BV02', 'Cold-Pressed Juice khác gì các loại nước ép khác?', 'cold-pressed-juice-khac-gi-nuoc-ep-khac', 'Công thức Detox',
 'Tìm hiểu khái niệm Cold-Pressed và những thông tin nên xem khi chọn nước ép.',
 '<p>Công nghệ Cold-Pressed sử dụng lực nén thủy lực chậm rãi để chiết xuất nước cốt từ rau củ và trái cây mà không sinh nhiệt.</p><h2>Cơ chế ép thủy lực không sinh nhiệt</h2><p>Hạn chế ma sát và quá trình oxy hóa giúp giữ nguyên màu sắc tự nhiên và vị thanh ngọt nguyên bản.</p><blockquote>“Khi lựa chọn nước ép lạnh, hãy luôn kiểm tra bảng thành phần nguyên liệu và hướng dẫn bảo quản lạnh trên nhãn chai.”</blockquote>',
 'assets/images/news/news-02-cold-pressed-juice.jpg', 'Verde Sana',
 'Cold-Pressed Juice khác gì nước ép thông thường?',
 'Tìm hiểu cơ chế ép thủy lực không sinh nhiệt của Cold-Pressed Juice và cách bảo quản.',
 'Cold-Pressed Juice, nước ép lạnh, Verde Sana', 0, 1),

('BV03', 'Chọn nguyên liệu cho một tô Salad đa dạng', 'chon-nguyen-lieu-cho-to-salad-da-dang', 'Eat Clean',
 'Gợi ý kết hợp các nhóm thành phần để tạo ra nhiều lựa chọn Salad.',
 '<p>Một tô Salad cân bằng tại Verde Sana được phối từ 4 nhóm nguyên liệu: nền rau Base, nguồn đạm Protein, Topping giòn bùi và Sauce đặc trưng.</p>',
 'assets/images/news/news-03-chon-nguyen-lieu-salad.jpg', 'Verde Sana',
 'Chọn nguyên liệu cho một tô Salad đa dạng',
 'Gợi ý phối hợp 4 nhóm Base, Protein, Topping và Sauce để tạo tô Salad hài hòa.',
 'chọn nguyên liệu salad, build-your-own salad', 0, 1),

('BV04', 'Gợi ý lựa chọn Sauce cho Salad', 'goi-y-lua-chon-sauce-cho-salad', 'Eat Clean',
 'Tìm hiểu một số Sauce phổ biến và cách chọn theo khẩu vị.',
 '<p>Sauce mè rang có vị béo thơm dễ ăn, Balsamic chua ngọt thanh thoát, Caesar đậm đà và Sauce chanh tươi mát nhẹ bụng.</p>',
 'assets/images/news/news-04-chon-sauce-cho-salad.jpg', 'Verde Sana',
 'Gợi ý lựa chọn Sauce phù hợp cho từng loại Salad',
 'So sánh hương vị Sauce mè rang, Balsamic, Caesar và Sauce chanh tại Verde Sana.',
 'Sauce salad, sốt mè rang, Balsamic', 0, 1),

('BV05', 'Khám phá thực đơn Verde Sana', 'kham-pha-thuc-don-verde-sana', 'Tin khuyến mãi',
 'Giới thiệu các nhóm Salad, Cold-Pressed Juice, Smoothie và Detox.',
 '<p>Thực đơn Verde Sana mang đến 12 lựa chọn món tươi mỗi ngày, công cụ tự phối tô Salad minh bạch Calo và miễn phí giao hàng từ 250.000₫.</p>',
 'assets/images/news/news-05-kham-pha-thuc-don.jpg', 'Verde Sana',
 'Khám phá thực đơn xanh mỗi ngày tại Verde Sana',
 'Giới thiệu 4 nhóm sản phẩm Salad, Cold-Pressed Juice, Smoothie và combo Detox.',
 'thực đơn Verde Sana, khuyến mãi salad', 0, 1);

-- 13. Bình luận bài viết & Đánh giá sao sản phẩm mẫu
INSERT INTO comments (comment_code, user_id, author_name, post_id, product_id, rating, content, status) VALUES
('DG01', 2, 'Nguyễn Minh Anh', NULL, 3, 5, 'Rau xà lách rất tươi và giòn, phần ức gà áp chảo mềm, không bị khô. Kết hợp với Sauce mè rang ăn rất vừa miệng cho bữa trưa văn phòng.', 'visible'),
('DG02', 3, 'Trần Minh', NULL, 3, 4, 'Khẩu phần đầy đặn, đóng gói hộp giấy sạch sẽ, giao hàng đúng giờ. Mình thích nhất là có ghi rõ lượng Calo để dễ kiểm soát chế độ ăn.', 'visible'),
('DG03', 4, 'Lê Anh', NULL, 3, 5, 'Đặt lần thứ hai rồi vẫn rất ưng ý, cà chua bi và bắp ngọt tươi mới, chọn thêm Sauce chanh ăn thanh nhẹ cực kỳ hợp.', 'visible'),
('DG04', 2, 'Nguyễn Minh Anh', NULL, 5, 5, 'Nước ép táo dưa leo rất thanh mát, uống không bị gắt ngọt.', 'pending'),
('BL01', 3, 'Trần Minh', 1, NULL, NULL, 'Mình rất thích cách chia nhóm nguyên liệu này, từ ngày áp dụng công thức đổi nền rau và Sauce mè rang thấy ăn Salad dễ ghiền hơn hẳn.', 'visible'),
('BL02', 4, 'Lê Anh', 1, NULL, NULL, 'Bài viết hữu ích, cảm ơn Verde Sana đã chia sẻ gợi ý phối hợp topping rất dễ áp dụng cho bữa trưa văn phòng.', 'visible'),
('BL03', 2, 'Nguyễn Minh Anh', 4, NULL, NULL, 'Mình muốn hỏi thêm về thành phần dị ứng của sốt Caesar và sốt mè rang.', 'pending');