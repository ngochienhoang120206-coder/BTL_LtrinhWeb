<?php
declare(strict_types=1);

class AboutAdminController extends Controller
{
    private AboutModel $aboutModel;

    public function __construct()
    {
        $this->aboutModel = new AboutModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $about = $this->aboutModel->getContent();

        $this->view('admin/about/index', [
            'pageTitle'          => 'Trang Giới thiệu',
            'breadcrumb'         => 'Nội dung / Trang Giới thiệu',
            'activeMenu'         => 'about',
            'extraCss'           => ['assets/css/about-faq.css'],
            'extraJs'            => ['assets/vendor/mini-editor/mini-editor.js'],
            'publicPreviewUrl'   => url('/gioi-thieu'),
            'publicPreviewLabel' => 'Xem trang Giới thiệu',
            'about'              => $about,
        ], 'layouts/admin_layout');
    }

    public function update(): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/about');

        $current = $this->aboutModel->getContent();

        $title = trim((string) ($_POST['title'] ?? ''));
        $rawContent = (string) ($_POST['content'] ?? '');
        $plainContent = trim(preg_replace('/\s+/u', ' ', strip_tags($rawContent)) ?? '');

        $validator = new Validator([
            'title'         => $title,
            'plain_content' => $plainContent,
        ]);

        $validator
            ->required('title', 'Vui lòng nhập tiêu đề phần Câu chuyện thương hiệu.')
            ->minLength('title', 5, 'Tiêu đề phải có tối thiểu 5 ký tự.')
            ->maxLength('title', 255, 'Tiêu đề không vượt quá 255 ký tự.')
            ->required('plain_content', 'Nội dung chi tiết không được để trống.')
            ->minLength('plain_content', 30, 'Nội dung chi tiết cần tối thiểu 30 ký tự.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/admin/about');
        }

        $cleanHtml = Validator::sanitizeHtml($rawContent);

        // 1. Xử lý ảnh chính (nếu có tải ảnh mới)
        $mainImage = (string) ($current['image'] ?? 'assets/images/about/about-01-nong-trai.jpg');
        $mainFile = $_FILES['main_image'] ?? null;
        if (is_array($mainFile) && (int) ($mainFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = Uploader::uploadImage($mainFile, 'about', 5 * 1024 * 1024, false);
            if (!$upload['ok']) {
                $this->flash('error', 'Ảnh chính: ' . (string) ($upload['error'] ?? 'Không thể tải ảnh lên.'));
                $this->redirect('/admin/about');
            }
            Uploader::delete($mainImage);
            $mainImage = (string) $upload['path'];
        }

        // 2. Giữ lại danh sách ảnh thư viện chưa bị đánh dấu xóa
        $existingGallery = is_array($current['gallery_images'] ?? null) ? $current['gallery_images'] : [];
        $keptGallery = [];
        $submittedKeep = $_POST['keep_gallery'] ?? [];
        if (is_array($submittedKeep)) {
            foreach ($submittedKeep as $path) {
                $path = (string) $path;
                if (in_array($path, $existingGallery, true) && !in_array($path, $keptGallery, true)) {
                    $keptGallery[] = $path;
                }
            }
        }

        // Xóa tệp vật lý đối với các ảnh upload đã bị gỡ khỏi thư viện
        foreach ($existingGallery as $oldPath) {
            if (!in_array($oldPath, $keptGallery, true) && $oldPath !== $mainImage) {
                Uploader::delete((string) $oldPath);
            }
        }

        // 3. Tải thêm nhiều ảnh mới vào thư viện (nếu có chọn)
        $galleryFiles = $_FILES['gallery_uploads'] ?? null;
        if (is_array($galleryFiles) && isset($galleryFiles['name']) && is_array($galleryFiles['name'])) {
            $count = count($galleryFiles['name']);
            for ($i = 0; $i < $count; $i++) {
                $err = (int) ($galleryFiles['error'][$i] ?? UPLOAD_ERR_NO_FILE);
                if ($err === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $singleFile = [
                    'name'     => $galleryFiles['name'][$i] ?? '',
                    'type'     => $galleryFiles['type'][$i] ?? '',
                    'tmp_name' => $galleryFiles['tmp_name'][$i] ?? '',
                    'error'    => $err,
                    'size'     => $galleryFiles['size'][$i] ?? 0,
                ];
                $upload = Uploader::uploadImage($singleFile, 'about', 5 * 1024 * 1024, false);
                if (!$upload['ok']) {
                    $this->flash('error', 'Ảnh thư viện #' . ($i + 1) . ': ' . (string) ($upload['error'] ?? 'Lỗi tải ảnh.'));
                    $this->redirect('/admin/about');
                }
                $keptGallery[] = (string) $upload['path'];
            }
        }

        $this->aboutModel->updateContent([
            'title'          => $title,
            'content'        => $cleanHtml,
            'image'          => $mainImage,
            'gallery_images' => $keptGallery,
        ]);

        $this->flash('success', 'Nội dung trang Giới thiệu đã được cập nhật thành công.');
        $this->redirect('/admin/about');
    }
}