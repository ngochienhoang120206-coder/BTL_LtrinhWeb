<?php
declare(strict_types=1);

class CommentAdminController extends Controller
{
    private CommentModel $commentModel;

    public function __construct()
    {
        $this->commentModel = new CommentModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $type = trim((string) ($_GET['type'] ?? ''));
        if (!in_array($type, ['product', 'post'], true)) {
            $type = '';
        }

        $filters = [
            'type'    => $type,
            'keyword' => trim((string) ($_GET['keyword'] ?? '')),
            'status'  => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $initial = $this->commentModel->paginateAdmin($filters, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE);
        $paginator = new Paginator($initial['total'], ADMIN_PER_PAGE, $page);

        $comments = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->commentModel->paginateAdmin($filters, $paginator->perPage, $paginator->offset);
            $comments = $reloaded['items'];
        }

        $typeRow = Database::getInstance()->query(
            'SELECT
                COUNT(*) AS all_count,
                SUM(CASE WHEN product_id IS NOT NULL THEN 1 ELSE 0 END) AS product_count,
                SUM(CASE WHEN post_id IS NOT NULL THEN 1 ELSE 0 END) AS post_count
             FROM comments'
        )->fetch() ?: [];

        $statusSummary = $this->commentModel->countSummary();

        $this->view('admin/comments/index', [
            'pageTitle'          => 'Bình luận & Đánh giá',
            'breadcrumb'         => 'Bình luận & Đánh giá',
            'activeMenu'         => 'comments',
            'extraCss'           => ['assets/css/comments.css'],
            'publicPreviewUrl'   => url('/tin-tuc'),
            'publicPreviewLabel' => 'Xem trang Tin tức',
            'comments'           => $comments,
            'filters'            => $filters,
            'paginator'          => $paginator,
            'statusSummary'      => $statusSummary,
            'tabCounts'          => [
                'all'     => (int) ($typeRow['all_count'] ?? 0),
                'product' => (int) ($typeRow['product_count'] ?? 0),
                'post'    => (int) ($typeRow['post_count'] ?? 0),
            ],
        ], 'layouts/admin_layout');
    }

    public function updateStatus(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/comments');

        $commentId = (int) $id;
        $existing = $this->commentModel->findById($commentId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy bình luận / đánh giá cần cập nhật.');
            $this->redirect('/admin/comments');
        }

        $status = trim((string) ($_POST['status'] ?? ''));
        if (!isset(CommentModel::STATUS_META[$status])) {
            $this->flash('error', 'Trạng thái kiểm duyệt không hợp lệ.');
            $this->redirect('/admin/comments');
        }

        $this->commentModel->updateStatus($commentId, $status);

        $actionMessages = [
            'visible' => 'Đã duyệt hiển thị phản hồi của ' . $existing['author_name'] . '.',
            'hidden'  => 'Đã ẩn phản hồi của ' . $existing['author_name'] . ' khỏi trang khách.',
            'pending' => 'Đã chuyển phản hồi của ' . $existing['author_name'] . ' về trạng thái chờ duyệt.',
        ];
        $this->flash('success', $actionMessages[$status] ?? 'Đã cập nhật trạng thái kiểm duyệt.');

        $returnType = trim((string) ($_POST['return_type'] ?? ''));
        $redirectPath = in_array($returnType, ['product', 'post'], true)
            ? '/admin/comments?type=' . $returnType
            : '/admin/comments';
        $this->redirect($redirectPath);
    }

    public function delete(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/comments');

        $commentId = (int) $id;
        $existing = $this->commentModel->findById($commentId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy bình luận / đánh giá cần xóa.');
            $this->redirect('/admin/comments');
        }

        $this->commentModel->delete($commentId);
        $this->flash('success', 'Đã xóa vĩnh viễn phản hồi của ' . $existing['author_name'] . '.');

        $returnType = trim((string) ($_POST['return_type'] ?? ''));
        $redirectPath = in_array($returnType, ['product', 'post'], true)
            ? '/admin/comments?type=' . $returnType
            : '/admin/comments';
        $this->redirect($redirectPath);
    }
}