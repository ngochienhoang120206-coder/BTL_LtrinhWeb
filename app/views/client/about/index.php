<?php
declare(strict_types=1);

$aboutTitle = (string) ($about['title'] ?? 'Câu chuyện Verde Sana');
$aboutHtml = Validator::sanitizeHtml((string) ($about['content'] ?? ''));
$aboutMainImg = (string) ($about['image'] ?? 'assets/images/about/about-01-nong-trai.jpg');
$galleryImages = is_array($about['gallery_images'] ?? null) ? $about['gallery_images'] : [];

$defaultCaptions = [
    'Nông trại thủy canh đối tác',
    'Nguyên liệu chuẩn bị mỗi sáng',
    'Khu chế biến & ép lạnh',
    'Đội ngũ Verde Sana',
];
?>
<!-- 1. Hero -->
<section class="page-hero" aria-labelledby="aboutTitle">
  <div class="container">
    <nav aria-label="Đường dẫn trang">
      <ol class="breadcrumb">
        <li><a href="<?= e(url('/')) ?>">Trang chủ</a></li>
        <li aria-current="page">Giới thiệu</li>
      </ol>
    </nav>
    <h1 id="aboutTitle" class="page-hero__title">Về Verde Sana</h1>
    <p class="page-hero__lead">Từ một căn bếp nhỏ ở Quận 10, Verde Sana lớn lên cùng một niềm tin giản dị: bữa ăn lành mạnh phải tươi, ngon và do chính bạn lựa chọn.</p>
  </div>
</section>

<!-- 2. Câu chuyện thương hiệu (Nội dung động từ bảng about_content) -->
<section class="section" aria-labelledby="storyTitle">
  <div class="container story">
    <div class="story__text" data-reveal>
      <span class="section-eyebrow">Câu chuyện thương hiệu</span>
      <h2 id="storyTitle" class="section-title"><?= e($aboutTitle) ?></h2>
      <div class="about-dynamic-content">
        <?= $aboutHtml ?>
      </div>
      <blockquote class="story__quote">
        “Chúng tôi không bán một thực đơn cố định. Chúng tôi trao cho bạn quyền tự do sáng tạo bữa ăn của mình.”
        <footer>— Đội ngũ sáng lập Verde Sana</footer>
      </blockquote>
    </div>
    <div class="story__media" data-reveal>
      <img src="<?= e(asset($aboutMainImg)) ?>" alt="<?= e($aboutTitle) ?>" width="1200" height="1126" loading="lazy">
      <p class="story__badge"><strong>100%</strong>nguyên liệu nhập trong ngày</p>
    </div>
  </div>
</section>

<!-- 3. Con số nổi bật -->
<section class="section section--soft" aria-labelledby="statsTitle">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-eyebrow">Verde Sana qua những con số</span>
      <h2 id="statsTitle" class="section-title">Tươi mới mỗi ngày, bền bỉ mỗi năm</h2>
    </div>
    <ul class="stats">
      <li class="stats__item" data-reveal><span class="stats__value">40+</span><span class="stats__label">thành phần cho tô Salad tự trộn</span></li>
      <li class="stats__item" data-reveal><span class="stats__value">12</span><span class="stats__label">nông trại thủy canh đối tác tại Lâm Đồng</span></li>
      <li class="stats__item" data-reveal><span class="stats__value">72h</span><span class="stats__label">hạn dùng nước ép lạnh khi bảo quản 2–6°C</span></li>
      <li class="stats__item" data-reveal><span class="stats__value">50.000+</span><span class="stats__label">tô Salad đã được phục vụ</span></li>
    </ul>
  </div>
</section>

<!-- 4. Quy trình chọn rau thủy canh -->
<section class="section" aria-labelledby="processTitle">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-eyebrow">Từ nông trại đến bàn ăn</span>
      <h2 id="processTitle" class="section-title">Quy trình chọn rau thủy canh đạt chuẩn</h2>
      <p class="section-desc">Mỗi lá rau trong tô Salad của bạn đều đi qua bốn bước kiểm soát chất lượng trước khi được giao đi.</p>
    </div>
    <ol class="process">
      <li class="process__step" data-reveal>
        <h3 class="process__title">Canh tác thủy canh</h3>
        <p class="process__text">Rau được trồng trong nhà màng tại Đà Lạt bằng dung dịch dinh dưỡng kiểm soát, không dùng thuốc trừ sâu hóa học.</p>
      </li>
      <li class="process__step" data-reveal>
        <h3 class="process__title">Thu hoạch lúc sáng sớm</h3>
        <p class="process__text">Rau được cắt từ 4–6 giờ sáng khi lá còn giòn, đóng thùng lạnh và chuyển về bếp trung tâm trong ngày.</p>
      </li>
      <li class="process__step" data-reveal>
        <h3 class="process__title">Kiểm tra & sơ chế</h3>
        <p class="process__text">Bếp kiểm tra cảm quan, rửa qua ba lần nước lọc và nước ozone, loại bỏ lá dập trước khi chia phần.</p>
      </li>
      <li class="process__step" data-reveal>
        <h3 class="process__title">Bảo quản chuỗi lạnh</h3>
        <p class="process__text">Nguyên liệu được giữ ở 2–6°C cho đến khi trộn, và được giao bằng túi giữ lạnh để luôn tươi khi đến tay bạn.</p>
      </li>
    </ol>
  </div>
</section>

<!-- 5. Công nghệ ép lạnh -->
<section class="section section--soft" aria-labelledby="coldTitle">
  <div class="container coldpress">
    <div class="coldpress__media" data-reveal>
      <img src="<?= e(asset('assets/images/about/about-03-che-bien.jpg')) ?>" alt="Nhân viên Verde Sana chế biến nước ép lạnh trong bếp trung tâm" width="1400" height="933" loading="lazy">
    </div>
    <div data-reveal>
      <span class="section-eyebrow">Công nghệ Cold-Pressed</span>
      <h2 id="coldTitle" class="section-title">Ép lạnh để giữ trọn dưỡng chất</h2>
      <p>Thay vì lưỡi dao quay tốc độ cao, máy ép thủy lực ép rau củ trái cây bằng lực nén từ từ. Nước ép không bị nóng lên và ít tiếp xúc với không khí, nhờ đó giữ được nhiều vitamin, enzyme và màu sắc tự nhiên hơn.</p>
      <table class="compare">
        <caption>So sánh hai phương pháp ép</caption>
        <thead>
          <tr>
            <th scope="col">Tiêu chí</th>
            <th scope="col">Ép lạnh (Cold-Pressed)</th>
            <th scope="col">Ép ly tâm thông thường</th>
          </tr>
        </thead>
        <tbody>
          <tr><th scope="row">Nhiệt sinh ra</th><td>Gần như không</td><td>Cao do dao quay nhanh</td></tr>
          <tr><th scope="row">Mức oxy hóa</th><td>Thấp, ít tách lớp</td><td>Cao, nhanh tách lớp</td></tr>
          <tr><th scope="row">Thời hạn dùng</th><td>Đến 72 giờ (2–6°C)</td><td>Nên uống ngay</td></tr>
          <tr><th scope="row">Lượng nước thu được</th><td>Nhiều hơn, ít bã</td><td>Ít hơn</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- 6. Tầm nhìn – Sứ mệnh – Giá trị cốt lõi -->
<section class="section" aria-labelledby="valuesTitle">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-eyebrow">Định hướng phát triển</span>
      <h2 id="valuesTitle" class="section-title">Tầm nhìn, sứ mệnh & giá trị cốt lõi</h2>
    </div>
    <div class="values">
      <article class="value-card value-card--primary" data-reveal>
        <h3 class="value-card__title">Tầm nhìn</h3>
        <p>Trở thành chuỗi Salad và nước ép lạnh được người trẻ thành thị tin chọn nhất cho bữa ăn lành mạnh hằng ngày vào năm 2030.</p>
      </article>
      <article class="value-card" data-reveal>
        <h3 class="value-card__title">Sứ mệnh</h3>
        <p>Mang đến bữa ăn cân bằng, minh bạch thành phần và calo, giúp mỗi người dễ dàng xây dựng thói quen ăn uống tốt cho sức khỏe.</p>
      </article>
      <article class="value-card" data-reveal>
        <h3 class="value-card__title">Giá trị cốt lõi</h3>
        <ul>
          <li><strong>Tươi:</strong> nguyên liệu nhập và dùng trong ngày.</li>
          <li><strong>Minh bạch:</strong> công khai giá và calo từng thành phần.</li>
          <li><strong>Tự do:</strong> bạn quyết định tô Salad của mình.</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- 7. Đội ngũ chuyên gia dinh dưỡng -->
<section class="section section--soft" aria-labelledby="teamTitle">
  <div class="container team">
    <div class="team__photo" data-reveal>
      <img src="<?= e(asset('assets/images/about/about-04-doi-ngu.jpg')) ?>" alt="Đội ngũ đầu bếp và chuyên gia dinh dưỡng của Verde Sana" width="1024" height="1024" loading="lazy">
    </div>
    <div data-reveal>
      <span class="section-eyebrow">Đội ngũ của chúng tôi</span>
      <h2 id="teamTitle" class="section-title">Chuyên gia dinh dưỡng đồng hành cùng bạn</h2>
      <p>Mọi công thức Salad, Sauce và liệu trình Detox đều được chuyên gia dinh dưỡng xây dựng và kiểm tra định lượng calo trước khi đưa vào thực đơn.</p>
      <ul class="team__list">
        <li class="expert">
          <span class="expert__avatar" aria-hidden="true">LA</span>
          <div>
            <h3 class="expert__name">ThS. Lê Minh Anh</h3>
            <p class="expert__role">Trưởng nhóm dinh dưỡng</p>
            <p class="expert__bio">Thạc sĩ Dinh dưỡng cộng đồng, 8 năm tư vấn chế độ ăn cho người làm việc văn phòng.</p>
          </div>
        </li>
        <li class="expert">
          <span class="expert__avatar" aria-hidden="true">TK</span>
          <div>
            <h3 class="expert__name">Trần Quốc Khang</h3>
            <p class="expert__role">Bếp trưởng</p>
            <p class="expert__bio">Phụ trách công thức Sauce và quy trình sơ chế, đảm bảo vệ sinh an toàn thực phẩm tại bếp trung tâm.</p>
          </div>
        </li>
        <li class="expert">
          <span class="expert__avatar" aria-hidden="true">PH</span>
          <div>
            <h3 class="expert__name">Phạm Thu Hà</h3>
            <p class="expert__role">Chuyên viên liệu trình Detox</p>
            <p class="expert__bio">Thiết kế các gói Detox 1, 3 và 7 ngày, cân đối lượng đường tự nhiên trong từng chai nước ép.</p>
          </div>
        </li>
      </ul>
    </div>
  </div>
</section>

<!-- 8. Thư viện ảnh thực tế (lấy động từ gallery_images) -->
<?php if (!empty($galleryImages)): ?>
<section class="section" aria-labelledby="galleryTitle">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-eyebrow">Hình ảnh thực tế</span>
      <h2 id="galleryTitle" class="section-title">Bên trong căn bếp Verde Sana</h2>
    </div>
    <div class="gallery">
      <?php foreach ($galleryImages as $idx => $imgPath): ?>
        <?php $caption = $defaultCaptions[$idx] ?? ('Hình ảnh thực tế Verde Sana #' . ($idx + 1)); ?>
        <figure class="gallery__item" data-reveal>
          <img src="<?= e(asset((string) $imgPath)) ?>" alt="<?= e($caption) ?>" width="1200" height="800" loading="lazy">
          <figcaption><?= e($caption) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 9. Kêu gọi hành động -->
<section class="container" aria-labelledby="ctaTitle">
  <div class="cta-band" data-reveal>
    <div>
      <h2 id="ctaTitle" class="cta-band__title">Sẵn sàng cho tô Salad của riêng bạn?</h2>
      <p>Chọn nền rau, đạm, topping và Sauce – hệ thống tự tính giá và calo cho bạn.</p>
    </div>
    <div class="cta-band__actions">
      <a href="<?= e(url('/tu-tron-salad')) ?>" class="btn btn--accent">Tự trộn Salad ngay</a>
      <a href="<?= e(url('/san-pham')) ?>" class="btn btn--outline">Xem thực đơn</a>
    </div>
  </div>
</section>