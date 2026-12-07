<?php
declare(strict_types=1);

class NewsController extends Controller
{
    private PostModel $postModel;
    private CommentModel $commentModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->commentModel = new CommentModel();
    }

    public function index(): void
    {
        $filters = [
            'keyword'  => trim((string) ($_GET['keyword'] ?? '')),
            'category' => trim((string) ($_GET['category'] ?? '')),
        ];

        $perPage = 4;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $initial = $this->postModel->paginate($filters, $perPage, ($page - 1) * $perPage, true);
        $paginator = new Paginator($initial['total'], $perPage, $page);

        $posts = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->postModel->paginate($filters, $paginator->perPage, $paginator->offset, true);
            $posts = $reloaded['items'];
        }

        $isFiltering = $filters['keyword'] !== '' || $filters['category'] !== '';
        $featuredPost = (!$isFiltering && $paginator->currentPage === 1)
            ? $this->postModel->getFeaturedPublished()
            : null;

        $this->view('client/news/index', [
            'pageTitle'       => 'Tin tức & Kiến thức dinh dưỡng',
            'metaDescription' => 'Tin tức & Kiến thức dinh dưỡng Verde Sana: gợi ý phối hợp Salad, Cold-Pressed Juice, lựa chọn Sauce và ưu đãi thực đơn lành mạnh.',
            'metaKeywords'    => 'tin tức Verde Sana, kiến thức dinh dưỡng, eat clean, cold-pressed juice, công thức detox',
            'activeNav'       => 'news',
            'extraCss'        => ['assets/css/news.css'],
            'posts'           => $posts,
            'featuredPost'    => $featuredPost,
            'categories'      => $this->postModel->getCategories(),
            'filters'         => $filters,
            'paginator'       => $paginator,
            'isFiltering'     => $isFiltering,
        ]);
    }

    public function detail(string $slug): void
    {
        $post = $this->postModel->findBySlug($slug, true);
        if ($post === null) {
            http_response_code(404);
            $path = '/tin-tuc/' . $slug;
            require VIEW_PATH . '/errors/404.php';
            return;
        }

        $comments = $this->commentModel->getApprovedByPost((int) $post['id']);
        $relatedPosts = $this->postModel->getRelated(
            (int) $post['id'],
            (string) ($post['category'] ?? ''),
            3
        );

        $seoTitle = !empty($post['meta_title']) ? (string) $post['meta_title'] : (string) $post['title'];
        $seoDesc = !empty($post['meta_description'])
            ? (string) $post['meta_description']
            : (string) ($post['summary'] ?? '');
        $seoKeywords = !empty($post['meta_keywords'])
            ? (string) $post['meta_keywords']
            : implode(', ', $post['keywords_list']);

        $this->view('client/news/detail', [
            'pageTitle'       => $seoTitle,
            'metaDescription' => $seoDesc,
            'metaKeywords'    => $seoKeywords,
            'ogType'          => 'article',
            'ogImage'         => (string) ($post['cover_image'] ?? ''),
            'activeNav'       => 'news',
            'extraCss'        => ['assets/css/news.css', 'assets/css/comments.css'],
            'post'            => $post,
            'comments'        => $comments,
            'relatedPosts'    => $relatedPosts,
        ]);
    }
}