<?php

declare(strict_types=1);

class NewsController extends Controller
{
    private PostModel $posts;
    private CommentModel $comments;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->posts = new PostModel($db);
        $this->comments = new CommentModel($db);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $category = trim((string) ($_GET['category'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = ITEMS_PER_PAGE;
        $filters = ['keyword' => $keyword, 'category' => $category];
        $total = $this->posts->countPublished($filters);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);

        $this->view('client/news/index', [
            'title' => 'Tin tức & Kiến thức dinh dưỡng',
            'metaDescription' => 'Khám phá kiến thức về Salad, nguyên liệu, Cold-Pressed Juice và thực đơn Verde Sana.',
            'posts' => $this->posts->getPublished($perPage, ($page - 1) * $perPage, $filters),
            'categories' => $this->posts->getCategories(),
            'keyword' => $keyword,
            'selectedCategory' => $category,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'flash' => C5R4Access::pullFlash(),
        ], 'client_layout');
    }

    public function detail(string $slug): void
    {
        $post = $this->posts->getPublishedBySlug($slug);
        if (!$post) {
            http_response_code(404);
            $this->view('client/news/not_found', [
                'title' => 'Không tìm thấy bài viết',
            ], 'client_layout');
            return;
        }

        $this->view('client/news/detail', [
            'title' => $post['meta_title'] ?: $post['title'],
            'metaDescription' => $post['meta_description'] ?: ($post['excerpt'] ?? ''),
            'metaKeywords' => $post['meta_keywords'] ?? '',
            'post' => $post,
            'relatedPosts' => $this->posts->getRelated((int) $post['id'], (string) ($post['category'] ?? ''), 3),
            'comments' => $this->comments->getVisibleForPost((int) $post['id']),
            'flash' => C5R4Access::pullFlash(),
            'isMember' => C5R4Access::isMember(),
        ], 'client_layout');
    }
}
