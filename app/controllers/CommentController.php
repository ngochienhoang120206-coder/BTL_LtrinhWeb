<?php

declare(strict_types=1);

class CommentController extends Controller
{
    private PostModel $posts;
    private CommentModel $comments;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->posts = new PostModel($db);
        $this->comments = new CommentModel($db);
    }

    public function storePost(string $slug): void
    {
        $memberId = C5R4Access::requireMember();
        if (!C5R4Access::verifyCsrf()) {
            http_response_code(419);
            echo 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
            return;
        }

        $post = $this->posts->getPublishedBySlug($slug);
        if (!$post) {
            http_response_code(404);
            echo 'Không tìm thấy bài viết.';
            return;
        }

        $content = trim((string) ($_POST['content'] ?? ''));
        if (C5R4Text::length($content) < 3 || C5R4Text::length($content) > 2000) {
            C5R4Access::setFlash('Bình luận phải có từ 3 đến 2.000 ký tự.', 'error');
            $this->redirect('tin-tuc/' . rawurlencode($slug) . '#comments');
        }

        try {
            $this->comments->createForPost($memberId, (int) $post['id'], $content);
            C5R4Access::setFlash('Bình luận đã được gửi và đang chờ quản trị viên duyệt.', 'success');
        } catch (Throwable $exception) {
            C5R4Access::setFlash('Không thể gửi bình luận. Vui lòng thử lại.', 'error');
        }
        $this->redirect('tin-tuc/' . rawurlencode($slug) . '#comments');
    }

    public function storeProduct(string $slug): void
    {
        $memberId = C5R4Access::requireMember();
        if (!C5R4Access::verifyCsrf()) {
            http_response_code(419);
            echo 'Phiên biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
            return;
        }

        $content = trim((string) ($_POST['content'] ?? ''));
        $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
        if ($rating === false || $rating === null || $rating < 1 || $rating > 5) {
            C5R4Access::setFlash('Vui lòng chọn mức đánh giá từ 1 đến 5 sao.', 'error');
            $this->redirect('san-pham/' . rawurlencode($slug) . '#reviews');
        }
        if (C5R4Text::length($content) < 3 || C5R4Text::length($content) > 2000) {
            C5R4Access::setFlash('Nội dung đánh giá phải có từ 3 đến 2.000 ký tự.', 'error');
            $this->redirect('san-pham/' . rawurlencode($slug) . '#reviews');
        }

        try {
            $this->comments->createForProductBySlug($memberId, $slug, (int) $rating, $content);
            C5R4Access::setFlash('Đánh giá đã được gửi và đang chờ quản trị viên duyệt.', 'success');
        } catch (Throwable $exception) {
            C5R4Access::setFlash('Không thể gửi đánh giá. Vui lòng thử lại.', 'error');
        }
        $this->redirect('san-pham/' . rawurlencode($slug) . '#reviews');
    }
}
