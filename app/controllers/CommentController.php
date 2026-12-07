<?php
declare(strict_types=1);

class CommentController extends Controller
{
    private CommentModel $commentModel;
    private PostModel $postModel;
    private ProductModel $productModel;

    public function __construct()
    {
        $this->commentModel = new CommentModel();
        $this->postModel = new PostModel();
        $this->productModel = new ProductModel();
    }

    public function storePostComment(string $slug): void
    {
        AuthMiddleware::requireLogin();
        Csrf::requireValid(false, '/tin-tuc/' . $slug);

        $post = $this->postModel->findBySlug($slug, true);
        if ($post === null) {
            $this->flash('error', 'Không tìm thấy bài viết bạn muốn bình luận.');
            $this->redirect('/tin-tuc');
        }

        $content = trim((string) ($_POST['content'] ?? ''));
        $this->setOldInput(['content' => $content]);

        $validator = new Validator(['content' => $content]);
        $validator
            ->required('content', 'Vui lòng nhập nội dung bình luận.')
            ->minLength('content', 5, 'Nội dung bình luận cần tối thiểu 5 ký tự.')
            ->maxLength('content', 500, 'Nội dung bình luận không vượt quá 500 ký tự.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/tin-tuc/' . $slug . '#articleCommentsSection');
        }

        $user = AuthMiddleware::user();
        $this->commentModel->createPostComment(
            (int) $post['id'],
            (int) $user['id'],
            (string) $user['name'],
            $content
        );

        clear_old_input();
        $this->flash('success', 'Bình luận của bạn đã được gửi và đang chờ quản trị viên duyệt hiển thị.');
        $this->redirect('/tin-tuc/' . $slug . '#articleCommentsSection');
    }

    public function storeProductReview(string $slug): void
    {
        AuthMiddleware::requireLogin();
        Csrf::requireValid(false, '/san-pham/' . $slug);

        $product = $this->productModel->findBySlug($slug, true);
        if ($product === null) {
            $this->flash('error', 'Không tìm thấy sản phẩm bạn muốn đánh giá.');
            $this->redirect('/san-pham');
        }

        $rating = (int) ($_POST['rating'] ?? 5);
        $content = trim((string) ($_POST['content'] ?? ''));
        $this->setOldInput(['content' => $content]);

        $validator = new Validator([
            'rating'  => (string) $rating,
            'content' => $content,
        ]);
        $validator
            ->numeric('rating', 1, 5, 'Mức đánh giá sao phải từ 1 đến 5.')
            ->required('content', 'Vui lòng nhập nhận xét của bạn.')
            ->minLength('content', 5, 'Nội dung đánh giá cần tối thiểu 5 ký tự.')
            ->maxLength('content', 500, 'Nội dung đánh giá không vượt quá 500 ký tự.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/san-pham/' . $slug . '#productReviewsSection');
        }

        $user = AuthMiddleware::user();
        $this->commentModel->createProductReview(
            (int) $product['id'],
            (int) $user['id'],
            (string) $user['name'],
            $rating,
            $content
        );

        clear_old_input();
        $this->flash('success', 'Đánh giá ' . $rating . '/5 sao của bạn đã được gửi và đang chờ quản trị viên duyệt hiển thị.');
        $this->redirect('/san-pham/' . $slug . '#productReviewsSection');
    }
}