CREATE DATABASE IF NOT EXISTS verde_sana_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE verde_sana_db;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS salad_ingredients;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS contacts;
DROP TABLE IF EXISTS faqs;
DROP TABLE IF EXISTS about_content;
DROP TABLE IF EXISTS banners;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Người dùng (Thành viên & Quản trị viên)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_code VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(20) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('member', 'admin') NOT NULL DEFAULT 'member',
  avatar VARCHAR(255) NOT NULL DEFAULT 'assets/images/avatars/avatar-default.png',
  address_street VARCHAR(150) NULL,
  address_ward VARCHAR(100) NULL,
  address_city VARCHAR(100) NULL,
  is_locked TINYINT(1) NOT NULL DEFAULT 0,
  lock_reason VARCHAR(100) NULL,
  lock_note VARCHAR(500) NULL,
  force_password_change TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Cấu hình thông tin công ty (1 bản ghi id = 1)
CREATE TABLE settings (
  id INT PRIMARY KEY DEFAULT 1,
  company_name VARCHAR(150) NOT NULL DEFAULT 'Công ty TNHH Verde Sana',
  slogan VARCHAR(255) NOT NULL DEFAULT 'Tươi xanh mỗi ngày – Trọn vị lành mạnh',
  short_intro TEXT NULL,
  logo VARCHAR(255) NOT NULL DEFAULT 'assets/images/brand/logo-verdesana.png',
  phone VARCHAR(30) NULL,
  email VARCHAR(150) NULL,
  address TEXT NULL,
  opening_hours VARCHAR(150) NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Banner Carousel Trang chủ
CREATE TABLE banners (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  cta_label VARCHAR(80) NOT NULL DEFAULT 'Khám phá thực đơn',
  cta_url VARCHAR(255) NOT NULL DEFAULT '/san-pham',
  image VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Nội dung trang Giới thiệu (1 bản ghi id = 1)
CREATE TABLE about_content (
  id INT PRIMARY KEY DEFAULT 1,
  title VARCHAR(255) NOT NULL DEFAULT 'Câu chuyện Verde Sana',
  content LONGTEXT NULL,
  image VARCHAR(255) NULL,
  gallery_images JSON NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Câu hỏi thường gặp (FAQ)
CREATE TABLE faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  faq_code VARCHAR(20) NOT NULL UNIQUE,
  category VARCHAR(100) NOT NULL,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Liên hệ khách hàng & Đặt tiệc doanh nghiệp
CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contact_code VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  admin_reply TEXT NULL,
  status ENUM('unread', 'read', 'replied') NOT NULL DEFAULT 'unread',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Danh mục sản phẩm (4 nhóm chính)
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  description TEXT NULL,
  image VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Sản phẩm (Thực đơn & Bảng giá)
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_code VARCHAR(20) NOT NULL UNIQUE,
  category_id INT NULL,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(180) NOT NULL UNIQUE,
  description TEXT NULL,
  long_description LONGTEXT NULL,
  ingredients TEXT NULL,
  sauce_options TEXT NULL,
  serving VARCHAR(60) NULL,
  variants_json JSON NULL,
  goals VARCHAR(150) NULL,
  price DECIMAL(12, 0) NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  detail_images_json JSON NULL,
  kcal INT NULL,
  protein DECIMAL(6, 1) NULL,
  carbs DECIMAL(6, 1) NULL,
  fat DECIMAL(6, 1) NULL,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(500) NULL,
  meta_keywords VARCHAR(255) NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Nguyên liệu Tự trộn Salad (4 nhóm: Base, Protein, Topping, Sauce)
CREATE TABLE salad_ingredients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ingredient_code VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  group_type ENUM('base', 'protein', 'topping', 'sauce') NOT NULL,
  amount INT NOT NULL DEFAULT 0,
  unit VARCHAR(30) NOT NULL DEFAULT 'g',
  price DECIMAL(12, 0) NOT NULL DEFAULT 0,
  kcal INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Giỏ hàng (Quản lý phiên mua của Thành viên & Khách vãng lai)
CREATE TABLE carts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cart_code VARCHAR(20) NOT NULL UNIQUE,
  user_id INT NULL,
  session_id VARCHAR(128) NULL,
  status ENUM('active', 'ordered', 'abandoned') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_carts_session (session_id),
  CONSTRAINT fk_carts_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Chi tiết món trong Giỏ hàng
CREATE TABLE cart_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cart_id INT NOT NULL,
  product_id INT NULL,
  item_type ENUM('product', 'custom_salad', 'detox_plan') NOT NULL DEFAULT 'product',
  name VARCHAR(150) NOT NULL,
  variant_label VARCHAR(60) NULL,
  unit_price DECIMAL(12, 0) NOT NULL DEFAULT 0,
  quantity INT NOT NULL DEFAULT 1,
  image VARCHAR(255) NULL,
  custom_data JSON NULL,
  CONSTRAINT fk_cart_items_cart
    FOREIGN KEY (cart_id) REFERENCES carts(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_cart_items_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Đơn hàng
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(30) NOT NULL UNIQUE,
  user_id INT NULL,
  cart_id INT NULL,
  customer_name VARCHAR(100) NOT NULL,
  customer_phone VARCHAR(20) NOT NULL,
  customer_email VARCHAR(150) NULL,
  customer_address TEXT NOT NULL,
  delivery_slot VARCHAR(50) NULL,
  dietary_note TEXT NULL,
  payment_method ENUM('cod', 'bank_transfer') NOT NULL DEFAULT 'cod',
  subtotal DECIMAL(12, 0) NOT NULL DEFAULT 0,
  delivery_fee DECIMAL(12, 0) NOT NULL DEFAULT 0,
  total DECIMAL(12, 0) NOT NULL DEFAULT 0,
  status ENUM('pending', 'preparing', 'delivering', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_orders_cart
    FOREIGN KEY (cart_id) REFERENCES carts(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Chi tiết món trong Đơn hàng
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  item_type ENUM('product', 'custom_salad', 'detox_plan') NOT NULL DEFAULT 'product',
  name VARCHAR(150) NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  unit_price DECIMAL(12, 0) NOT NULL DEFAULT 0,
  custom_data JSON NULL,
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Tin tức & Kiến thức dinh dưỡng (Chuẩn SEO)
CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  post_code VARCHAR(20) NOT NULL UNIQUE,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(280) NOT NULL UNIQUE,
  category VARCHAR(100) NOT NULL DEFAULT 'Eat Clean',
  summary TEXT NULL,
  content LONGTEXT NULL,
  cover_image VARCHAR(255) NULL,
  author_name VARCHAR(100) NOT NULL DEFAULT 'Verde Sana',
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(500) NULL,
  meta_keywords VARCHAR(255) NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Bình luận bài viết & Đánh giá sao sản phẩm
CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  comment_code VARCHAR(20) NOT NULL UNIQUE,
  user_id INT NULL,
  author_name VARCHAR(100) NOT NULL,
  post_id INT NULL,
  product_id INT NULL,
  rating TINYINT NULL,
  content TEXT NOT NULL,
  status ENUM('pending', 'visible', 'hidden') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_comments_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_comments_post
    FOREIGN KEY (post_id) REFERENCES posts(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_comments_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;