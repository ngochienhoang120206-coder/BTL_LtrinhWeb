<?php
declare(strict_types=1);

class AboutController extends Controller
{
    public function index(): void
    {
        $aboutModel = new AboutModel();
        $about = $aboutModel->getContent();

        $this->view('client/about/index', [
            'pageTitle'       => 'Giới thiệu',
            'metaDescription' => 'Câu chuyện thương hiệu Verde Sana: rau thủy canh tuyển chọn mỗi sáng, công nghệ ép lạnh Cold-Pressed giữ trọn dưỡng chất và đội ngũ chuyên gia dinh dưỡng đồng hành cùng bạn.',
            'metaKeywords'    => 'Verde Sana, giới thiệu Verde Sana, rau thủy canh, nước ép lạnh, cold-pressed juice, chuyên gia dinh dưỡng',
            'activeNav'       => 'about',
            'ogImage'         => $about['image'],
            'extraCss'        => ['assets/css/about-faq.css'],
            'extraJs'         => ['assets/js/faq.js'],
            'about'           => $about,
        ]);
    }
}