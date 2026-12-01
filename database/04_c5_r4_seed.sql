-- Du lieu mau bo sung cho R4. INSERT IGNORE de khong ghi de bai viet da duoc nhom chinh sua.
USE verde_sana;

INSERT IGNORE INTO posts
    (title, slug, content, meta_title, meta_description, meta_keywords, is_published)
VALUES
    ('5 gợi ý để làm mới bữa ăn với Salad', '5-goi-y-lam-moi-bua-an-voi-salad',
     '<p>Salad có thể trở thành bữa chính đa dạng nếu bạn kết hợp linh hoạt các nhóm nguyên liệu.</p><h2>Thay đổi nền rau</h2><p>Thử luân phiên xà lách Romaine, rau chân vịt và mix rau xanh để thay đổi hương vị và kết cấu.</p><h2>Đa dạng nguồn đạm</h2><p>Ức gà áp chảo, trứng luộc, đậu gà hoặc tofu là những lựa chọn để kết hợp cùng rau.</p><h2>Tạo điểm nhấn với topping và Sauce</h2><p>Hạt hỗn hợp, cà chua bi, olive và Sauce phù hợp giúp tô Salad thêm phong phú.</p>',
     '5 gợi ý làm mới bữa ăn với Salad | Verde Sana', 'Gợi ý chọn nền rau, protein, topping và Sauce để làm mới bữa ăn với Salad.', 'Salad, Eat Clean, nguyên liệu tươi, Verde Sana', 1),
    ('Cold-Pressed Juice khác gì các loại nước ép khác?', 'cold-pressed-juice-khac-gi-nuoc-ep-khac',
     '<p>Cold-Pressed Juice là nước ép được chiết xuất bằng cơ chế ép chậm, không sử dụng lưỡi dao quay tốc độ cao như một số máy ép ly tâm.</p><h2>Hương vị và cách bảo quản</h2><p>Khi lựa chọn nước ép, hãy kiểm tra bảng thành phần, ngày sản xuất và hướng dẫn bảo quản lạnh trên nhãn chai.</p><h2>Lựa chọn theo khẩu vị</h2><p>Bạn có thể tham khảo các công thức từ rau xanh, táo, cam, cà rốt hoặc dứa tùy sở thích.</p>',
     'Cold-Pressed Juice là gì? | Verde Sana', 'Tìm hiểu khái niệm Cold-Pressed Juice và thông tin nên xem khi chọn nước ép.', 'Cold-Pressed Juice, nước ép lạnh, Detox', 1),
    ('Chọn nguyên liệu cho một tô Salad đa dạng', 'chon-nguyen-lieu-cho-to-salad-da-dang',
     '<p>Một tô Salad có thể gồm nền rau, protein, topping và Sauce. Mỗi nhóm thành phần góp phần tạo nên hương vị và kết cấu riêng.</p><h2>Kết hợp theo sở thích</h2><p>Hãy chọn nền rau trước, tiếp theo là nguồn đạm, topping và cuối cùng là Sauce phù hợp.</p>',
     'Chọn nguyên liệu Salad đa dạng | Verde Sana', 'Gợi ý phối hợp các nhóm thành phần cho tô Salad theo sở thích.', 'nguyên liệu Salad, protein, topping, Sauce', 1),
    ('Gợi ý lựa chọn Sauce cho Salad', 'goi-y-lua-chon-sauce-cho-salad',
     '<p>Sauce có thể làm thay đổi đáng kể hương vị của Salad. Sauce mè rang có vị béo thơm, Balsamic chua ngọt, Caesar đậm vị và Sauce chanh thanh nhẹ.</p><h2>Lưu ý thành phần</h2><p>Hãy kiểm tra thành phần Sauce nếu bạn có dị ứng hoặc cần tránh một số nguyên liệu.</p>',
     'Gợi ý chọn Sauce cho Salad | Verde Sana', 'Khám phá một số loại Sauce phổ biến và cách chọn theo khẩu vị.', 'Sauce Salad, mè rang, Balsamic, Caesar', 1),
    ('Khám phá thực đơn Verde Sana', 'kham-pha-thuc-don-verde-sana',
     '<p>Thực đơn Verde Sana gồm Salad có sẵn, Cold-Pressed Juice, Smoothie và các lựa chọn Detox.</p><h2>Tùy chọn theo khẩu vị</h2><p>Bạn có thể tham khảo thông tin thành phần và giá trước khi chọn món hoặc tự tạo tô Salad của riêng mình.</p>',
     'Khám phá thực đơn Verde Sana', 'Giới thiệu các nhóm Salad, Cold-Pressed Juice, Smoothie và Detox.', 'Verde Sana, Salad, Juice, Smoothie, Detox', 1);

INSERT IGNORE INTO post_details (post_id, category, excerpt, cover_image, published_at)
SELECT id, 'Eat Clean', 'Gợi ý phối hợp rau, protein, topping và Sauce để làm mới bữa ăn.',
       'assets/images/news/news-01-lam-moi-bua-an-salad.jpg', created_at
FROM posts WHERE slug = '5-goi-y-lam-moi-bua-an-voi-salad';

INSERT IGNORE INTO post_details (post_id, category, excerpt, cover_image, published_at)
SELECT id, 'Công thức Detox', 'Tìm hiểu khái niệm Cold-Pressed và những thông tin cần xem khi chọn nước ép.',
       'assets/images/news/news-02-cold-pressed-juice.jpg', created_at
FROM posts WHERE slug = 'cold-pressed-juice-khac-gi-nuoc-ep-khac';

INSERT IGNORE INTO post_details (post_id, category, excerpt, cover_image, published_at)
SELECT id, 'Eat Clean', 'Gợi ý lựa chọn các nhóm thành phần để tạo nên tô Salad đa dạng.',
       'assets/images/news/news-03-chon-nguyen-lieu-salad.jpg', created_at
FROM posts WHERE slug = 'chon-nguyen-lieu-cho-to-salad-da-dang';

INSERT IGNORE INTO post_details (post_id, category, excerpt, cover_image, published_at)
SELECT id, 'Eat Clean', 'Tìm hiểu một số loại Sauce phổ biến và cách chọn theo khẩu vị.',
       'assets/images/news/news-04-chon-sauce-cho-salad.jpg', created_at
FROM posts WHERE slug = 'goi-y-lua-chon-sauce-cho-salad';

INSERT IGNORE INTO post_details (post_id, category, excerpt, cover_image, published_at)
SELECT id, 'Tin khuyến mãi', 'Giới thiệu các nhóm sản phẩm và lựa chọn trong thực đơn Verde Sana.',
       'assets/images/news/news-05-kham-pha-thuc-don.jpg', created_at
FROM posts WHERE slug = 'kham-pha-thuc-don-verde-sana';

-- Gan metadata mac dinh cho bai viet cu da co trong C2 neu chua co post_details.
INSERT IGNORE INTO post_details (post_id, category, excerpt, cover_image, published_at)
SELECT id, 'Eat Clean', 'Khám phá thực đơn Salad và thức uống dinh dưỡng tại Verde Sana.',
       'assets/images/news/news-01-lam-moi-bua-an-salad.jpg', created_at
FROM posts;
