<?php

declare(strict_types=1);

class CommentAdminController extends Controller
{
    private CommentModel $comments;

    public function __construct()
    {
        $this->comments = new CommentModel(Database::getConnection());
    }

    public function index(): void
    {
        C5R4Access::requireAdmin();
        $keyword = trim((string) ($_GET['keyword'] ?? ''));
        $status = (string) ($_GET['status'] ?? '');
        $type = (string) ($_GET['type'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = ITEMS_PER_PAGE;
        $filters = ['keyword' => $keyword, 'status' => $status, 'type' => $type];
        $total = $this->comments->countAdmin($filters);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);

        $this->view('admin/comments/index', [
            'title' => 'Quản lý bình luận & đánh giá',
            'comments' => $this->comments->getAdminList($perPage, ($page - 1) * $perPage, $filters),
            'keyword' => $keyword,
            'selectedStatus' => $status,
            'selectedType' => $type,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'flash' => C5R4Access::pullFlash(),
        ], 'admin_layout');
    }

    public function updateStatus(string $id): void
    {
        C5R4Access::requireAdmin();
        if (!$this->checkCsrf()) {
            return;
        }

        $status = (string) ($_POST['status'] ?? '');
        try {
            $this->comments->updateStatus((int) $id, $status);
            C5R4Access::setFlash('Trạng thái bình luận đã được cập nhật.', 'success');
        } catch (Throwable $exception) {
            C5R4Access::setFlash('Không thể cập nhật trạng thái bình luận.', 'error');
        }
        $this->redirect('admin/binh-luan');
    }

    public function delete(string $id): void
    {
        C5R4Access::requireAdmin();
        if (!$this->checkCsrf()) {
            return;
        }

        try {
            $this->comments->delete((int) $id);
            C5R4Access::setFlash('Bình luận/đánh giá đã được xóa.', 'success');
        } catch (Throwable $exception) {
            C5R4Access::setFlash('Không thể xóa bình luận/đánh giá.', 'error');
        }
        $this->redirect('admin/binh-luan');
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
}
