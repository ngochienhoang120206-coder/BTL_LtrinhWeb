<?php
declare(strict_types=1);

class FaqAdminController extends Controller
{
    private FaqModel $faqModel;

    public function __construct()
    {
        $this->faqModel = new FaqModel();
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

        $initial = $this->faqModel->paginate($filters, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE);
        $paginator = new Paginator($initial['total'], ADMIN_PER_PAGE, $page);

        $faqs = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->faqModel->paginate($filters, $paginator->perPage, $paginator->offset);
            $faqs = $reloaded['items'];
        }

        // Thống kê số lượng câu hỏi theo từng nhóm
        $categoryStats = Database::getInstance()->query(
            'SELECT category, COUNT(*) AS total,
                    SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_count
             FROM faqs
             GROUP BY category
             ORDER BY category ASC'
        )->fetchAll();

        $categories = $this->faqModel->getCategories();

        $this->view('admin/faqs/index', [
            'pageTitle'          => 'Câu hỏi Hỏi/đáp (FAQ)',
            'breadcrumb'         => 'Nội dung / Hỏi/đáp (FAQ)',
            'activeMenu'         => 'faqs',
            'extraCss'           => ['assets/css/about-faq.css'],
            'publicPreviewUrl'   => url('/hoi-dap'),
            'publicPreviewLabel' => 'Xem trang Hỏi/đáp',
            'faqs'               => $faqs,
            'categories'         => $categories,
            'categoryStats'      => $categoryStats,
            'filters'            => $filters,
            'paginator'          => $paginator,
        ], 'layouts/admin_layout');
    }

    public function store(): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/faqs');

        $payload = $this->validateFaqPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/faqs#faqForm');
        }

        $this->faqModel->create($payload['data']);
        $this->flash('success', 'Đã thêm câu hỏi FAQ mới thành công.');
        $this->redirect('/admin/faqs');
    }

    public function update(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/faqs');

        $faqId = (int) $id;
        $existing = $this->faqModel->findById($faqId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy câu hỏi FAQ cần chỉnh sửa.');
            $this->redirect('/admin/faqs');
        }

        $payload = $this->validateFaqPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/faqs#faqForm');
        }

        $this->faqModel->update($faqId, $payload['data']);
        $this->flash('success', 'Đã cập nhật câu hỏi ' . $existing['faq_code'] . ' thành công.');
        $this->redirect('/admin/faqs');
    }

    public function toggle(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/faqs');

        $faqId = (int) $id;
        $existing = $this->faqModel->findById($faqId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy câu hỏi FAQ.');
            $this->redirect('/admin/faqs');
        }

        $this->faqModel->toggleActive($faqId);
        $nextLabel = (int) $existing['is_active'] === 1 ? 'Tạm ẩn' : 'Đang hiển thị';
        $this->flash('success', 'Đã chuyển trạng thái câu hỏi ' . $existing['faq_code'] . ' sang "' . $nextLabel . '".');
        $this->redirect('/admin/faqs');
    }

    public function delete(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/faqs');

        $faqId = (int) $id;
        $existing = $this->faqModel->findById($faqId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy câu hỏi FAQ cần xóa.');
            $this->redirect('/admin/faqs');
        }

        $this->faqModel->delete($faqId);
        $this->flash('success', 'Đã xóa câu hỏi ' . $existing['faq_code'] . '.');
        $this->redirect('/admin/faqs');
    }

    /** @return array{ok: bool, data?: array, error?: string} */
    private function validateFaqPayload(array $post): array
    {
        $category = trim((string) ($post['category'] ?? ''));
        $question = trim((string) ($post['question'] ?? ''));
        $answer = trim((string) ($post['answer'] ?? ''));
        $sortOrder = (int) ($post['sort_order'] ?? 1);
        $isActive = !empty($post['is_active']) ? 1 : 0;

        $validator = new Validator([
            'category'   => $category,
            'question'   => $question,
            'answer'     => $answer,
            'sort_order' => (string) $sortOrder,
        ]);

        $validator
            ->required('category', 'Vui lòng nhập hoặc chọn nhóm câu hỏi.')
            ->minLength('category', 2, 'Tên nhóm câu hỏi phải có tối thiểu 2 ký tự.')
            ->maxLength('category', 100)
            ->required('question', 'Vui lòng nhập nội dung câu hỏi.')
            ->minLength('question', 10, 'Câu hỏi cần tối thiểu 10 ký tự.')
            ->maxLength('question', 255)
            ->required('answer', 'Vui lòng nhập nội dung câu trả lời.')
            ->minLength('answer', 15, 'Câu trả lời cần tối thiểu 15 ký tự.')
            ->maxLength('answer', 2000)
            ->numeric('sort_order', 1, 99, 'Thứ tự hiển thị phải từ 1 đến 99.');

        if ($validator->fails()) {
            return ['ok' => false, 'error' => (string) $validator->firstError()];
        }

        return [
            'ok'   => true,
            'data' => [
                'category'   => $category,
                'question'   => $question,
                'answer'     => $answer,
                'sort_order' => $sortOrder,
                'is_active'  => $isActive,
            ],
        ];
    }
}