-- C5/R4 add-on schema. Khong sua/xoa cac bang da duoc C2 tao trong 01_schema.sql.
USE verde_sana;

-- C5: thong tin lien he bo sung cua thanh vien. Ten/email/password/avatar van o bang users.
CREATE TABLE IF NOT EXISTS member_profiles (
    user_id INT NOT NULL PRIMARY KEY,
    phone VARCHAR(20) NULL,
    address VARCHAR(500) NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_member_profiles_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- R4: metadata bai viet tach rieng de khong can ALTER bang posts do C2 quan ly.
CREATE TABLE IF NOT EXISTS post_details (
    post_id INT NOT NULL PRIMARY KEY,
    category VARCHAR(100) NOT NULL DEFAULT 'Eat Clean',
    excerpt VARCHAR(500) NULL,
    cover_image VARCHAR(255) NULL,
    published_at DATETIME NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_post_details_post FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_post_details_category (category),
    INDEX idx_post_details_published_at (published_at)
) ENGINE=InnoDB;
