<?php
declare(strict_types=1);

class ProductController extends Controller
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index(): void
    {
        $category = trim((string) ($_GET['category'] ?? ''));
        if ($category === 'juice') {
            $category = 'cold-pressed-juice';
        }

        $filters = [
            'keyword'  => trim((string) ($_GET['keyword'] ?? '')),
            'category' => $category,
            'price'    => trim((string) ($_GET['price'] ?? '')),
            'goal'     => trim((string) ($_GET['goal'] ?? '')),
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $initial = $this->productModel->paginate($filters, PER_PAGE, ($page - 1) * PER_PAGE, true);
        $paginator = new Paginator($initial['total'], PER_PAGE, $page);

        $products = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->productModel->paginate($filters, $paginator->perPage, $paginator->offset, true);
            $products = $reloaded['items'];
        }

        $categories = $this->productModel->getCategories();

        $this->view('client/products/index', [
            'pageTitle'       => 'Thực đơn',
            'metaDescription' => 'Khám phá thực đơn Verde Sana gồm các lựa chọn Salad tươi, Cold-Pressed Juice, Smoothie và liệu trình Detox với thông tin thành phần và giá bán minh bạch.',
            'metaKeywords'    => 'thực đơn Verde Sana, salad tươi, cold-pressed juice, smoothie, detox',
            'activeNav'       => 'products',
            'extraCss'        => ['assets/css/products.css'],
            'products'        => $products,
            'categories'      => $categories,
            'filters'         => $filters,
            'paginator'       => $paginator,
        ]);
    }

    public function detail(string $slug): void
    {
        $product = $this->productModel->findBySlug($slug, true);
        if ($product === null) {
            http_response_code(404);
            $path = '/san-pham/' . $slug;
            require VIEW_PATH . '/errors/404.php';
            return;
        }

        $relatedProducts = $this->productModel->getRelated(
            (int) $product['id'],
            !empty($product['category_id']) ? (int) $product['category_id'] : null,
            3
        );
        $reviews = $this->productModel->getApprovedReviews((int) $product['id']);

        $reviewCount = count($reviews);
        $reviewAverage = 0.0;
        if ($reviewCount > 0) {
            $sum = 0;
            foreach ($reviews as $rv) {
                $sum += max(1, min(5, (int) ($rv['rating'] ?? 5)));
            }
            $reviewAverage = round($sum / $reviewCount, 1);
        }

        $seoTitle = !empty($product['meta_title'])
            ? (string) $product['meta_title']
            : (string) $product['name'];
        $seoDesc = !empty($product['meta_description'])
            ? (string) $product['meta_description']
            : (string) ($product['description'] ?? '');
        $seoKeys = !empty($product['meta_keywords'])
            ? (string) $product['meta_keywords']
            : ($product['name'] . ', Verde Sana, ' . ($product['category_name'] ?? 'thực đơn'));

        $this->view('client/products/detail', [
            'pageTitle'       => $seoTitle,
            'metaDescription' => $seoDesc,
            'metaKeywords'    => $seoKeys,
            'ogImage'         => (string) ($product['image'] ?? ''),
            'ogType'          => 'product',
            'activeNav'       => 'products',
            'extraCss'        => ['assets/css/products.css', 'assets/css/comments.css'],
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
            'reviews'         => $reviews,
            'reviewCount'     => $reviewCount,
            'reviewAverage'   => $reviewAverage,
        ]);
    }
}