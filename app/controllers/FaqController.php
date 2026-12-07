<?php
declare(strict_types=1);

class FaqController extends Controller
{
    public function index(): void
    {
        $faqModel = new FaqModel();
        $groups = $faqModel->getActiveGrouped();

        $totalFaqs = 0;
        foreach ($groups as $g) {
            $totalFaqs += count($g['items']);
        }

        $this->view('client/faq/index', [
            'pageTitle'       => 'Hỏi/đáp (FAQ)',
            'metaDescription' => 'Giải đáp các câu hỏi thường gặp về bảo quản nước ép lạnh, liệu trình Detox, giao hàng, tự trộn Salad và dị ứng thành phần trong Sauce tại Verde Sana.',
            'metaKeywords'    => 'Verde Sana, hỏi đáp, FAQ, bảo quản nước ép lạnh, liệu trình detox, giao hàng salad, dị ứng sauce',
            'activeNav'       => 'faq',
            'extraCss'        => ['assets/css/about-faq.css'],
            'extraJs'         => ['assets/js/faq.js'],
            'faqGroups'       => $groups,
            'totalFaqs'       => $totalFaqs,
            'initialKeyword'  => trim((string) ($_GET['q'] ?? '')),
        ]);
    }
}