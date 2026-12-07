<?php
declare(strict_types=1);

class ContactAdminController extends Controller
{
    private ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    public function index(): void
    {
        AuthMiddleware::requireAdmin();

        $filters = [
            'keyword' => trim((string) ($_GET['keyword'] ?? '')),
            'status'  => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $initial = $this->contactModel->paginate($filters, ADMIN_PER_PAGE, ($page - 1) * ADMIN_PER_PAGE);
        $paginator = new Paginator($initial['total'], ADMIN_PER_PAGE, $page);

        $contacts = $initial['items'];
        if ($page !== $paginator->currentPage) {
            $reloaded = $this->contactModel->paginate($filters, $paginator->perPage, $paginator->offset);
            $contacts = $reloaded['items'];
        }

        $summary = $this->contactModel->countSummary();

        $this->view('admin/contacts/index', [
            'pageTitle'          => 'Liên hệ khách hàng',
            'breadcrumb'         => 'Liên hệ khách hàng',
            'activeMenu'         => 'contacts',
            'extraCss'           => ['assets/css/home-contact.css'],
            'publicPreviewUrl'   => url('/lien-he'),
            'publicPreviewLabel' => 'Xem trang Liên hệ',
            'contacts'           => $contacts,
            'summary'            => $summary,
            'filters'            => $filters,
            'paginator'          => $paginator,
        ], 'layouts/admin_layout');
    }

    public function update(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/contacts');

        $contactId = (int) $id;
        $contact = $this->contactModel->findById($contactId);
        if ($contact === null) {
            $this->flash('error', 'Không tìm thấy yêu cầu liên hệ cần cập nhật.');
            $this->redirect('/admin/contacts');
        }

        $status = trim((string) ($_POST['status'] ?? ''));
        $replyNote = trim((string) ($_POST['reply_note'] ?? ''));

        $validator = new Validator([
            'status'     => $status,
            'reply_note' => $replyNote,
        ]);

        $validator
            ->required('status', 'Vui lòng chọn trạng thái xử lý.')
            ->in('status', ['unread', 'read', 'replied'], 'Trạng thái xử lý không hợp lệ.')
            ->maxLength('reply_note', 2000, 'Ghi chú phản hồi không vượt quá 2000 ký tự.');

        if ($validator->fails()) {
            $this->flash('error', (string) $validator->firstError());
            $this->redirect('/admin/contacts');
        }

        if ($status === 'replied' && $replyNote === '') {
            $this->flash('error', 'Vui lòng nhập nội dung ghi chú phản hồi khi đánh dấu "Đã phản hồi".');
            $this->redirect('/admin/contacts');
        }

        $this->contactModel->updateStatusAndReply($contactId, $status, $replyNote);

        $statusLabels = [
            'unread'  => 'Chưa đọc',
            'read'    => 'Đã đọc',
            'replied' => 'Đã phản hồi',
        ];
        $this->flash(
            'success',
            'Đã cập nhật liên hệ ' . $contact['contact_code'] . ' sang trạng thái "' . ($statusLabels[$status] ?? $status) . '".'
        );
        $this->redirect('/admin/contacts');
    }

    public function delete(string $id): void
    {
        AuthMiddleware::requireAdmin();
        Csrf::requireValid(false, '/admin/contacts');

        $contactId = (int) $id;
        $contact = $this->contactModel->findById($contactId);
        if ($contact === null) {
            $this->flash('error', 'Không tìm thấy liên hệ cần xóa.');
            $this->redirect('/admin/contacts');
        }

        $this->contactModel->delete($contactId);
        $this->flash('success', 'Đã xóa liên hệ ' . $contact['contact_code'] . ' của ' . $contact['name'] . '.');
        $this->redirect('/admin/contacts');
    }
}