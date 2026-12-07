<?php
declare(strict_types=1);

class ContactController extends Controller
{
    private ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    public function index(): void
    {
        $settings = SettingModel::getSettings();
        $user = AuthMiddleware::user();

        $this->view('client/contact/index', [
            'pageTitle'       => 'Liên hệ',
            'metaDescription' => 'Liên hệ Công ty TNHH Verde Sana tại ' . ($settings['address'] ?? '268 Lý Thường Kiệt, Quận 10, TP. Hồ Chí Minh') . ' — gửi góp ý, câu hỏi thực đơn hoặc yêu cầu đặt tiệc nhóm, doanh nghiệp.',
            'metaKeywords'    => 'liên hệ Verde Sana, hotline Verde Sana, đặt tiệc salad doanh nghiệp',
            'activeNav'       => 'contact',
            'extraCss'        => ['assets/css/home-contact.css'],
            'settings'        => $settings,
            'prefillUser'     => $user,
        ]);
    }

    public function store(): void
    {
        Csrf::requireValid(false, '/lien-he');

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = preg_replace('/\s+/', '', trim((string) ($_POST['phone'] ?? ''))) ?? '';
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        $this->setOldInput([
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
            'subject'   => $subject,
            'message'   => $message,
        ]);

        $validator = new Validator([
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
            'subject'   => $subject,
            'message'   => $message,
        ]);

        $validator
            ->required('full_name', 'Vui lòng nhập họ và tên của bạn.')
            ->minLength('full_name', 2, 'Họ và tên phải có tối thiểu 2 ký tự.')
            ->maxLength('full_name', 100)
            ->required('email', 'Vui lòng nhập địa chỉ email.')
            ->email('email', 'Định dạng email không hợp lệ.')
            ->maxLength('email', 150)
            ->required('phone', 'Vui lòng nhập số điện thoại liên hệ.')
            ->phone('phone', 'Số điện thoại Việt Nam phải gồm 10 chữ số (bắt đầu bằng 0 hoặc +84).')
            ->required('subject', 'Vui lòng nhập chủ đề liên hệ.')
            ->minLength('subject', 3, 'Chủ đề cần tối thiểu 3 ký tự.')
            ->maxLength('subject', 200)
            ->required('message', 'Vui lòng nhập nội dung cần gửi.')
            ->minLength('message', 10, 'Nội dung cần tối thiểu 10 ký tự.')
            ->maxLength('message', 2000);

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/lien-he#contactFormBox');
        }

        $this->contactModel->create([
            'name'    => $fullName,
            'email'   => $email,
            'phone'   => $phone,
            'subject' => $subject,
            'message' => $message,
        ]);

        clear_old_input();
        $this->flash('success', 'Verde Sana đã tiếp nhận thông tin liên hệ của bạn và sẽ phản hồi sớm nhất.');
        $this->redirect('/lien-he');
    }
}