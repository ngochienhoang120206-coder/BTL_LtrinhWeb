<?php

declare(strict_types=1);

class SeoController extends Controller
{
    public function sitemap(): void
    {
        $posts = (new PostModel(Database::getConnection()))->getPublishedForSitemap();
        $staticPaths = [
            '/',
            '/gioi-thieu',
            '/san-pham',
            '/tu-tron-salad',
            '/tin-tuc',
            '/hoi-dap',
            '/lien-he',
        ];

        header('Content-Type: application/xml; charset=UTF-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($staticPaths as $path) {
            echo '  <url><loc>' . e(BASE_URL . $path) . '</loc></url>' . "\n";
        }
        foreach ($posts as $post) {
            $lastModified = !empty($post['last_modified']) ? date('Y-m-d', strtotime((string) $post['last_modified'])) : null;
            echo '  <url><loc>' . e(BASE_URL . '/tin-tuc/' . rawurlencode((string) $post['slug'])) . '</loc>';
            if ($lastModified) {
                echo '<lastmod>' . e($lastModified) . '</lastmod>';
            }
            echo '</url>' . "\n";
        }
        echo '</urlset>';
    }
}
