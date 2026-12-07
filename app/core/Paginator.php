<?php
declare(strict_types=1);

class Paginator
{
    public int $total;
    public int $perPage;
    public int $currentPage;
    public int $totalPages;
    public int $offset;

    public function __construct(int $total, int $perPage = 8, int $currentPage = 1)
    {
        $this->total = max(0, $total);
        $this->perPage = max(1, $perPage);
        $this->totalPages = max(1, (int) ceil($this->total / $this->perPage));
        $this->currentPage = max(1, min($currentPage, $this->totalPages));
        $this->offset = ($this->currentPage - 1) * $this->perPage;
    }

    public function from(): int
    {
        return $this->total === 0 ? 0 : $this->offset + 1;
    }

    public function to(): int
    {
        return min($this->total, $this->offset + $this->perPage);
    }

    public function summary(string $unit = 'mục'): string
    {
        if ($this->total === 0) {
            return "Không có {$unit} nào";
        }
        return 'Hiển thị ' . $this->from() . '–' . $this->to() . ' trên tổng số ' . $this->total . ' ' . $unit;
    }

    public function pageUrl(int $page, string $basePath, array $query = []): string
    {
        $params = array_filter($query, static fn ($v): bool => $v !== null && $v !== '');
        $params['page'] = $page;
        return url($basePath) . '?' . http_build_query($params);
    }

    /**
     * Render thanh phân trang chuẩn
     * $style: 'admin' (Tailadmin) hoặc 'client' (Thực đơn / Tin tức / Đơn hàng)
     */
    public function render(string $basePath, array $query = [], string $style = 'admin'): string
    {
        if ($this->totalPages <= 1) {
            return '';
        }

        $isAdmin = $style === 'admin';
        $ulClass = $isAdmin ? 'admin-pagination' : 'news-page-list';
        $linkClass = $isAdmin ? 'admin-pagination__link' : 'news-page-btn';
        $prevLabel = $isAdmin ? '« Trước' : '‹';
        $nextLabel = $isAdmin ? 'Sau »' : '›';

        $html = '<ul class="' . $ulClass . '">';

        // Nút Trang trước
        if ($this->currentPage <= 1) {
            $html .= '<li><span class="' . $linkClass . ' is-disabled" aria-disabled="true">' . $prevLabel . '</span></li>';
        } else {
            $html .= '<li><a class="' . $linkClass . '" href="' . e($this->pageUrl($this->currentPage - 1, $basePath, $query)) . '">' . $prevLabel . '</a></li>';
        }

        // Các số trang
        for ($p = 1; $p <= $this->totalPages; $p++) {
            if ($p === $this->currentPage) {
                $html .= '<li><a class="' . $linkClass . ' is-active" href="' . e($this->pageUrl($p, $basePath, $query)) . '" aria-current="page">' . $p . '</a></li>';
            } else {
                $html .= '<li><a class="' . $linkClass . '" href="' . e($this->pageUrl($p, $basePath, $query)) . '">' . $p . '</a></li>';
            }
        }

        // Nút Trang sau
        if ($this->currentPage >= $this->totalPages) {
            $html .= '<li><span class="' . $linkClass . ' is-disabled" aria-disabled="true">' . $nextLabel . '</span></li>';
        } else {
            $html .= '<li><a class="' . $linkClass . '" href="' . e($this->pageUrl($this->currentPage + 1, $basePath, $query)) . '">' . $nextLabel . '</a></li>';
        }

        $html .= '</ul>';
        return $html;
    }
}