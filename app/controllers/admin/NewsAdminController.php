<?php

declare(strict_types=1);

class NewsAdminController extends Controller
{
    private PostModel $posts;

    private const CATEGORIES = [
        'Eat Clean',
        'Công thức Detox',
        'Tin khuyến mãi',
    ];

    public function __construct()
    {
        $this->posts = new PostModel(Database::getConnection());
    }

    public function index(): void
    {
        C5R4Access::requireAdmin();
        $keyword = trim((string) ($_GET['keyword'] ?? ''));
        $status = (string) ($_GET['status'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = ITEMS_PER_PAGE;
        $filters = ['keyword' => $keyword, 'status' => $status];
        $total = $this->posts->countAdmin($filters);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);

        $this->view('admin/news/index', [
            'title' => 'Quản lý tin tức & SEO',
            'posts' => $this->posts->getAdminList($perPage, ($page - 1) * $perPage, $filters),
            'keyword' => $keyword,
            'selectedStatus' => $status,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'flash' => C5R4Access::pullFlash(),
        ], 'admin_layout');
    }

    public function create(): void
    {
        C5R4Access::requireAdmin();
        $this->view('admin/news/form', [
            'title' => 'Thêm bài viết',
            'post' => $this->emptyPost(),
            'categories' => self::CATEGORIES,
            'formAction' => BASE_URL . '/admin/tin-tuc/tao',
            'isEdit' => false,
            'flash' => C5R4Access::pullFlash(),
        ], 'admin_layout');
    }

    public function store(): void
    {
        C5R4Access::requireAdmin();
        if (!$this->checkCsrf()) {
            return;
        }

        $data = $this->validatedPostData();
        if (isset($data['error'])) {
            C5R4Access::setFlash($data['error'], 'error');
            $this->redirect('admin/tin-tuc/them');
        }

        $uploadedCover = null;
        try {
            if (!empty($_FILES['cover_image']['name'])) {
                $uploadedCover = Uploader::uploadImage($_FILES['cover_image'], 'news');
                $data['cover_image'] = $uploadedCover;
            }
            $this->posts->create($data);
            C5R4Access::setFlash('Bài viết đã được tạo thành công.', 'success');
        } catch (Throwable $exception) {
            if ($uploadedCover !== null) {
                $this->deleteCoverImage($uploadedCover);
            }
            C5R4Access::setFlash($exception instanceof RuntimeException ? $exception->getMessage() : 'Không thể lưu bài viết. Vui lòng kiểm tra dữ liệu và thử lại.', 'error');
            $this->redirect('admin/tin-tuc/them');
        }

        $this->redirect('admin/tin-tuc');
    }

    public function edit(string $id): void
    {
        C5R4Access::requireAdmin();
        $post = $this->posts->findAdminById((int) $id);
        if (!$post) {
            http_response_code(404);
            echo 'Không tìm thấy bài viết.';
            return;
        }

        $this->view('admin/news/form', [
            'title' => 'Chỉnh sửa bài viết',
            'post' => $post,
            'categories' => self::CATEGORIES,
            'formAction' => BASE_URL . '/admin/tin-tuc/' . (int) $id . '/cap-nhat',
            'isEdit' => true,
            'flash' => C5R4Access::pullFlash(),
        ], 'admin_layout');
    }

    public function update(string $id): void
    {
        C5R4Access::requireAdmin();
        if (!$this->checkCsrf()) {
            return;
        }

        $postId = (int) $id;
        $existing = $this->posts->findAdminById($postId);
        if (!$existing) {
            http_response_code(404);
            echo 'Không tìm thấy bài viết.';
            return;
        }

        $data = $this->validatedPostData($postId);
        if (isset($data['error'])) {
            C5R4Access::setFlash($data['error'], 'error');
            $this->redirect('admin/tin-tuc/' . $postId . '/sua');
        }

        $oldCover = (string) ($existing['cover_image'] ?? '');
        $data['cover_image'] = $oldCover;
        $uploadedCover = null;
        // Giữ nguyên ngày xuất bản khi chỉ sửa nội dung; chỉ gán ngày mới khi chuyển bản nháp thành bài đăng.
        if ((int) $data['is_published'] === 1 && (int) $existing['is_published'] === 1 && !empty($existing['published_at'])) {
            $data['published_at'] = $existing['published_at'];
        }

        try {
            if (!empty($_FILES['cover_image']['name'])) {
                $uploadedCover = Uploader::uploadImage($_FILES['cover_image'], 'news');
                $data['cover_image'] = $uploadedCover;
            }
            $this->posts->update($postId, $data);
            if ($uploadedCover !== null && $oldCover !== $uploadedCover) {
                $this->deleteCoverImage($oldCover);
            }
            C5R4Access::setFlash('Bài viết đã được cập nhật.', 'success');
        } catch (Throwable $exception) {
            if ($uploadedCover !== null) {
                $this->deleteCoverImage($uploadedCover);
            }
            C5R4Access::setFlash($exception instanceof RuntimeException ? $exception->getMessage() : 'Không thể cập nhật bài viết. Vui lòng thử lại.', 'error');
            $this->redirect('admin/tin-tuc/' . $postId . '/sua');
        }

        $this->redirect('admin/tin-tuc');
    }

    public function delete(string $id): void
    {
        C5R4Access::requireAdmin();
        if (!$this->checkCsrf()) {
            return;
        }

        $postId = (int) $id;
        try {
            $post = $this->posts->findAdminById($postId);
            if (!$post) {
                C5R4Access::setFlash('Bài viết không tồn tại hoặc đã bị xóa.', 'warning');
            } else {
                $this->posts->delete($postId);
                C5R4Access::setFlash('Bài viết đã được xóa. Các bình luận thuộc bài viết cũng được xóa theo khóa ngoại.', 'success');
                $this->deleteCoverImage((string) ($post['cover_image'] ?? ''));
            }
        } catch (Throwable $exception) {
            C5R4Access::setFlash('Không thể xóa bài viết. Vui lòng thử lại.', 'error');
        }
        $this->redirect('admin/tin-tuc');
    }

    private function validatedPostData(?int $exceptId = null): array
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? ''));
        $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
        $rawContent = (string) ($_POST['content'] ?? '');
        $metaTitle = trim((string) ($_POST['meta_title'] ?? ''));
        $metaDescription = trim((string) ($_POST['meta_description'] ?? ''));
        $metaKeywords = trim((string) ($_POST['meta_keywords'] ?? ''));
        $isPublished = isset($_POST['is_published']) ? 1 : 0;

        if (C5R4Text::length($title) < 5 || C5R4Text::length($title) > 255) {
            return ['error' => 'Tiêu đề bài viết phải từ 5 đến 255 ký tự.'];
        }
        if (!in_array($category, self::CATEGORIES, true)) {
            return ['error' => 'Vui lòng chọn danh mục bài viết hợp lệ.'];
        }
        if (C5R4Text::length($excerpt) > 500 || C5R4Text::length($metaTitle) > 255 || C5R4Text::length($metaDescription) > 500 || C5R4Text::length($metaKeywords) > 255) {
            return ['error' => 'Một trong các trường mô tả hoặc SEO vượt quá giới hạn ký tự cho phép.'];
        }

        $safeContent = HtmlSanitizer::sanitize($rawContent);
        if (trim(strip_tags($safeContent)) === '') {
            return ['error' => 'Nội dung bài viết không được để trống.'];
        }

        $slugBase = $this->slugify($slugInput !== '' ? $slugInput : $title);
        if ($slugBase === '') {
            return ['error' => 'Không thể tạo slug từ tiêu đề. Vui lòng nhập slug khác.'];
        }
        if (C5R4Text::length($slugBase) > 280) {
            return ['error' => 'Slug không được vượt quá 280 ký tự.'];
        }
        $slug = $slugBase;
        $suffix = 2;
        while ($this->posts->slugExists($slug, $exceptId)) {
            $slug = $slugBase . '-' . $suffix;
            $suffix++;
            if ($suffix > 100) {
                return ['error' => 'Không thể tạo slug duy nhất. Vui lòng nhập slug khác.'];
            }
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'excerpt' => $excerpt !== '' ? $excerpt : null,
            'content' => $safeContent,
            'cover_image' => null,
            'meta_title' => $metaTitle !== '' ? $metaTitle : $title,
            'meta_description' => $metaDescription !== '' ? $metaDescription : $excerpt,
            'meta_keywords' => $metaKeywords,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? date('Y-m-d H:i:s') : null,
        ];
    }

    private function slugify(string $value): string
    {
        $value = trim($value);
        if (function_exists('iconv')) {
            $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
            if ($converted !== false) {
                $value = $converted;
            }
        }
        $value = strtolower($value);
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }

    private function emptyPost(): array
    {
        return [
            'id' => null,
            'title' => '',
            'slug' => '',
            'category' => self::CATEGORIES[0],
            'excerpt' => '',
            'content' => '',
            'cover_image' => '',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'is_published' => 0,
        ];
    }

    private function checkCsrf(): bool
    {
        if (C5R4Access::verifyCsrf()) {
            return true;
        }
        http_response_code(419);
        echo 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
        return false;
    }

    private function deleteCoverImage(string $relativePath): void
    {
        if ($relativePath === '' || strpos($relativePath, 'uploads/news/') !== 0) {
            return;
        }
        $root = realpath(UPLOAD_PATH . '/news');
        $file = realpath(PUBLIC_PATH . '/' . ltrim($relativePath, '/'));
        if ($root && $file && strpos($file, $root . DIRECTORY_SEPARATOR) === 0 && is_file($file)) {
            @unlink($file);
        }
    }
}
