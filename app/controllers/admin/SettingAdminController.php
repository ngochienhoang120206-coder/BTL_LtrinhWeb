<?php
declare(strict_types=1);

class SettingAdminController extends Controller
{
    private SettingModel $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $settings = SettingModel::getSettings();
        $banners = $this->settingModel->getAllBanners();
        $activeBannerCount = 0;
        foreach ($banners as $b) {
            if ((int) ($b['is_active'] ?? 0) === 1) {
                $activeBannerCount++;
            }
        }

        $this->view('admin/settings/index', [
            'pageTitle'          => 'Cấu hình & Trang chủ',
            'breadcrumb'         => 'Cấu hình & Trang chủ',
            'activeMenu'         => 'settings',
            'extraCss'           => ['assets/css/home-contact.css'],
            'extraJs'            => ['assets/js/upload-preview.js'],
            'publicPreviewUrl'   => url('/'),
            'publicPreviewLabel' => 'Xem trang chủ',
            'settings'           => $settings,
            'banners'            => $banners,
            'activeBannerCount'  => $activeBannerCount,
        ], 'layouts/admin_layout');
    }

    public function updateSettings(): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/settings');

        $current = SettingModel::getSettings();

        $companyName = trim((string) ($_POST['company_name'] ?? ''));
        $slogan = trim((string) ($_POST['slogan'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $openingHours = trim((string) ($_POST['opening_hours'] ?? ''));
        $shortIntro = trim((string) ($_POST['short_intro'] ?? ''));

        $validator = new Validator([
            'company_name'  => $companyName,
            'slogan'        => $slogan,
            'phone'         => $phone,
            'email'         => $email,
            'address'       => $address,
            'opening_hours' => $openingHours,
            'short_intro'   => $shortIntro,
        ]);

        $validator
            ->required('company_name', 'Vui lòng nhập tên công ty / thương hiệu.')
            ->maxLength('company_name', 150)
            ->required('slogan', 'Vui lòng nhập Slogan thương hiệu.')
            ->maxLength('slogan', 255)
            ->required('phone', 'Vui lòng nhập số điện thoại Hotline.')
            ->minLength('phone', 8, 'Số điện thoại Hotline không hợp lệ.')
            ->maxLength('phone', 30)
            ->required('email', 'Vui lòng nhập email liên hệ.')
            ->email('email', 'Định dạng email không hợp lệ.')
            ->maxLength('email', 150)
            ->required('address', 'Vui lòng nhập địa chỉ cửa hàng.')
            ->maxLength('address', 500)
            ->required('opening_hours', 'Vui lòng nhập giờ mở cửa.')
            ->maxLength('opening_hours', 150)
            ->required('short_intro', 'Vui lòng nhập mô tả giới thiệu ngắn.')
            ->minLength('short_intro', 20, 'Mô tả giới thiệu ngắn cần tối thiểu 20 ký tự.')
            ->maxLength('short_intro', 1000);

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/admin/settings');
        }

        $logoPath = (string) ($current['logo'] ?? 'assets/images/brand/logo-verdesana.png');
        $file = $_FILES['logo_file'] ?? null;
        if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = Uploader::uploadImage($file, 'brand', 1024 * 1024, true);
            if (!$upload['ok']) {
                $this->flash('error', (string) ($upload['error'] ?? 'Không thể tải tệp Logo lên.'));
                $this->redirect('/admin/settings');
            }
            Uploader::delete($logoPath);
            $logoPath = (string) $upload['path'];
        }

        $this->settingModel->updateSettings([
            'company_name'  => $companyName,
            'slogan'        => $slogan,
            'short_intro'   => $shortIntro,
            'logo'          => $logoPath,
            'phone'         => $phone,
            'email'         => $email,
            'address'       => $address,
            'opening_hours' => $openingHours,
        ]);

        $this->flash('success', 'Cấu hình website và thông tin thương hiệu đã được cập nhật.');
        $this->redirect('/admin/settings');
    }

    public function storeBanner(): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/settings');

        $payload = $this->validateBannerPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/settings#bannerFormCard');
        }

        $upload = Uploader::uploadImage($_FILES['banner_image'] ?? [], 'banners', 5 * 1024 * 1024, false);
        if (!$upload['ok']) {
            $this->flash('error', (string) ($upload['error'] ?? 'Vui lòng chọn ảnh cho Banner mới.'));
            $this->redirect('/admin/settings#bannerFormCard');
        }

        $data = $payload['data'];
        $data['image'] = (string) $upload['path'];

        $this->settingModel->createBanner($data);
        $this->flash('success', 'Đã thêm Banner mới thành công.');
        $this->redirect('/admin/settings');
    }

    public function updateBanner(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/settings');

        $bannerId = (int) $id;
        $existing = $this->settingModel->findBanner($bannerId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy Banner cần chỉnh sửa.');
            $this->redirect('/admin/settings');
        }

        $payload = $this->validateBannerPayload($_POST);
        if (!$payload['ok']) {
            $this->flash('error', (string) $payload['error']);
            $this->redirect('/admin/settings#bannerFormCard');
        }

        $imagePath = (string) $existing['image'];
        $file = $_FILES['banner_image'] ?? null;
        if (is_array($file) && (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = Uploader::uploadImage($file, 'banners', 5 * 1024 * 1024, false);
            if (!$upload['ok']) {
                $this->flash('error', (string) ($upload['error'] ?? 'Không thể tải ảnh Banner mới lên.'));
                $this->redirect('/admin/settings#bannerFormCard');
            }
            Uploader::delete($imagePath);
            $imagePath = (string) $upload['path'];
        }

        $data = $payload['data'];
        $data['image'] = $imagePath;

        $this->settingModel->updateBanner($bannerId, $data);
        $this->flash('success', 'Đã cập nhật thông tin Banner thành công.');
        $this->redirect('/admin/settings');
    }

    public function deleteBanner(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/settings');

        $bannerId = (int) $id;
        $existing = $this->settingModel->findBanner($bannerId);
        if ($existing === null) {
            $this->flash('error', 'Không tìm thấy Banner cần xóa.');
            $this->redirect('/admin/settings');
        }

        $this->settingModel->deleteBanner($bannerId);
        Uploader::delete((string) ($existing['image'] ?? ''));

        $this->flash('success', 'Đã xóa Banner "' . $existing['title'] . '".');
        $this->redirect('/admin/settings');
    }

    /** @return array{ok: bool, data?: array, error?: string} */
    private function validateBannerPayload(array $post): array
    {
        $title = trim((string) ($post['title'] ?? ''));
        $description = trim((string) ($post['description'] ?? ''));
        $ctaLabel = trim((string) ($post['cta_label'] ?? ''));
        $ctaUrl = trim((string) ($post['cta_url'] ?? ''));
        $sortOrder = (int) ($post['sort_order'] ?? 1);
        $isActive = (string) ($post['is_active'] ?? '1') === '0' ? 0 : 1;

        $validator = new Validator([
            'title'       => $title,
            'description' => $description,
            'cta_label'   => $ctaLabel,
            'cta_url'     => $ctaUrl,
            'sort_order'  => (string) $sortOrder,
        ]);

        $validator
            ->required('title', 'Vui lòng nhập tiêu đề Banner.')
            ->maxLength('title', 200)
            ->required('description', 'Vui lòng nhập mô tả ngắn cho Banner.')
            ->maxLength('description', 500)
            ->required('cta_label', 'Vui lòng nhập chữ hiển thị trên nút bấm (CTA).')
            ->maxLength('cta_label', 80)
            ->required('cta_url', 'Vui lòng nhập đường dẫn liên kết.')
            ->maxLength('cta_url', 255)
            ->numeric('sort_order', 1, 50, 'Thứ tự hiển thị phải nằm trong khoảng từ 1 đến 50.');

        if ($validator->fails()) {
            return ['ok' => false, 'error' => (string) $validator->firstError()];
        }

        $validUrl = str_starts_with($ctaUrl, '/')
            || str_starts_with($ctaUrl, 'https://')
            || str_starts_with($ctaUrl, 'http://');
        if (!$validUrl) {
            return ['ok' => false, 'error' => 'Đường dẫn liên kết phải bắt đầu bằng /, http:// hoặc https://.'];
        }

        return [
            'ok'   => true,
            'data' => [
                'title'       => $title,
                'description' => $description,
                'cta_label'   => $ctaLabel,
                'cta_url'     => $ctaUrl,
                'sort_order'  => $sortOrder,
                'is_active'   => $isActive,
            ],
        ];
    }
}