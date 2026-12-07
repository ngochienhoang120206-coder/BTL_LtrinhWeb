<?php
declare(strict_types=1);

class NewsAdminController extends Controller
{
    private PostModel $postModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $filters = [
            'keyword'  => trim((string) ($_GET['keyword'] ?? '')),
            'category' => trim((string) ($_GET['category'] ?? '')),
            'status'   => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $initial = $this->postModel->paginate($filters, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE, false);
        $paginator = new Paginator($initial['total'], ADMIN_PER_PAGE, $page);

        $posts = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->postModel->paginate($filters, $paginator->perPage, $paginator->offset, false);
            $posts = $reloaded['items'];
        }

        $categories = $this->postModel->getCategories();

        $this->view('admin/news/index', [
            'pageTitle'          => 'Tin tức & SEO',
            'breadcrumb'         => 'Tin tức & SEO',
            'activeMenu'         => 'news',
            'extraCss'           => ['assets/css/news.css'],
            'extraJs'            => ['assets/js/upload-preview.js', 'assets/vendor/mini-editor/mini-editor.js'],
            'publicPreviewUrl'   => url('/tin-tuc'),
            'publicPreviewLabel' => 'Xem trang Tin tức',
            'posts'              => $posts,
            'categories'         => $categories,
            'filters'            => $filters,
            'paginator'          => $paginator,
        ], 'layouts/admin_layout');
    }

    public function store(): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/news');

        $payload = $this->validatePostPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/news#newsEditorSection');
        }

        $coverPath = 'assets/images/news/news-01-lam-moi-bua-an-salad.jpg';
        $file = $_FILES['cover_image'] ?? null;
        if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = Uploader::uploadImage($file, 'news', 3 * 1024 * 1024, false);
            if (!$upload['ok']) {
                $this->flash('error', (string) ($upload['error'] ?? 'Không thể tải ảnh bìa bài viết lên.'));
                $this->redirect('/admin/news#newsEditorSection');
            }
            $coverPath = (string) $upload['path'];
        }

        $data = $payload['data'];
        $user = AuthMiddleware::user();
        $data['slug'] = $this->postModel->generateUniqueSlug($data['title'], $data['slug']);
        $data['cover_image'] = $coverPath;
        $data['author_name'] = (string) ($user['name'] ?? 'Verde Sana');
        $data['author_id'] = AuthMiddleware::id();

        $this->postModel->create($data);
        $this->flash('success', 'Đã thêm bài viết "' . $data['title'] . '" thành công.');
        $this->redirect('/admin/news');
    }

    public function update(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/news');

        $postId = (int) $id;
        $existing = $this->postModel->findById($postId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy bài viết cần chỉnh sửa.');
            $this->redirect('/admin/news');
        }

        $payload = $this->validatePostPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/news#newsEditorSection');
        }

        $coverPath = (string) ($existing['cover_image'] ?: 'assets/images/news/news-01-lam-moi-bua-an-salad.jpg');
        $file = $_FILES['cover_image'] ?? null;
        if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = Uploader::uploadImage($file, 'news', 3 * 1024 * 1024, false);
            if (!$upload['ok']) {
                $this->flash('error', (string) ($upload['error'] ?? 'Không thể tải ảnh bìa mới lên.'));
                $this->redirect('/admin/news#newsEditorSection');
            }
            Uploader::delete($coverPath);
            $coverPath = (string) $upload['path'];
        }

        $data = $payload['data'];
        $data['slug'] = $this->postModel->generateUniqueSlug($data['title'], $data['slug'], $postId);
        $data['cover_image'] = $coverPath;
        $data['author_name'] = (string) ($existing['author_display'] ?? 'Verde Sana');

        $this->postModel->update($postId, $data);
        $this->flash('success', 'Đã cập nhật bài viết ' . ($existing['post_code'] ?? ('#' . $postId)) . ' thành công.');
        $this->redirect('/admin/news');
    }

    public function delete(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/news');

        $postId = (int) $id;
        $existing = $this->postModel->findById($postId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy bài viết cần xóa.');
            $this->redirect('/admin/news');
        }

        $this->postModel->delete($postId);
        Uploader::delete((string) ($existing['cover_image'] ?? ''));

        $this->flash('success', 'Đã xóa bài viết "' . $existing['title'] . '".');
        $this->redirect('/admin/news');
    }

    /** @return array{ok: bool, data?: array, error?: string} */
    private function validatePostPayload(array $post): array
    {
        $title = trim((string) ($post['title'] ?? ''));
        $slug = trim((string) ($post['slug'] ?? ''));
        $category = trim((string) ($post['category'] ?? ''));
        $summary = trim((string) ($post['summary'] ?? ''));
        $rawContent = (string) ($post['content'] ?? '');
        $plainContent = trim(preg_replace('/\s+/u', ' ', strip_tags($rawContent)) ?? '');
        $status = trim((string) ($post['status'] ?? 'published'));
        $isFeatured = !empty($post['is_featured']) ? 1 : 0;

        $metaTitle = trim((string) ($post['meta_title'] ?? ''));
        $metaDescription = trim((string) ($post['meta_description'] ?? ''));
        $metaKeywords = trim((string) ($post['meta_keywords'] ?? ''));

        $validator = new Validator([
            'title'            => $title,
            'category'         => $category,
            'summary'          => $summary,
            'plain_content'    => $plainContent,
            'status'           => $status,
            'meta_title'       => $metaTitle,
            'meta_description' => $metaDescription,
            'meta_keywords'    => $metaKeywords,
        ]);

        $validator
            ->required('title', 'Vui lòng nhập tiêu đề bài viết.')
            ->minLength('title', 5, 'Tiêu đề bài viết cần tối thiểu 5 ký tự.')
            ->maxLength('title', 160, 'Tiêu đề bài viết không vượt quá 160 ký tự.')
            ->required('category', 'Vui lòng chọn chuyên mục bài viết.')
            ->maxLength('category', 100)
            ->required('summary', 'Vui lòng nhập mô tả ngắn cho bài viết.')
            ->minLength('summary', 10, 'Mô tả ngắn cần tối thiểu 10 ký tự.')
            ->maxLength('summary', 300, 'Mô tả ngắn không vượt quá 300 ký tự.')
            ->required('plain_content', 'Vui lòng nhập nội dung chi tiết bài viết.')
            ->minLength('plain_content', 20, 'Nội dung bài viết cần tối thiểu 20 ký tự.')
            ->in('status', ['published', 'draft'], 'Trạng thái xuất bản không hợp lệ.')
            ->required('meta_title', 'Vui lòng nhập Meta Title (Tiêu đề SEO).')
            ->maxLength('meta_title', 70, 'Meta Title nên tối đa 70 ký tự để chuẩn SEO.')
            ->required('meta_description', 'Vui lòng nhập Meta Description (Mô tả SEO).')
            ->maxLength('meta_description', 160, 'Meta Description nên tối đa 160 ký tự để chuẩn SEO.')
            ->required('meta_keywords', 'Vui lòng nhập từ khóa SEO.')
            ->maxLength('meta_keywords', 200);

        if ($validator->fails()) {
            return ['ok' => false, 'error' => (string) $validator->firstError()];
        }

        return [
            'ok'   => true,
            'data' => [
                'title'            => $title,
                'slug'             => $slug,
                'category'         => $category,
                'summary'          => $summary,
                'content'          => Validator::sanitizeHtml($rawContent),
                'is_published'     => $status === 'published' ? 1 : 0,
                'is_featured'      => $isFeatured,
                'meta_title'       => $metaTitle,
                'meta_description' => $metaDescription,
                'meta_keywords'    => $metaKeywords,
            ],
        ];
    }
}