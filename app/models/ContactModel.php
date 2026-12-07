<?php
declare(strict_types=1);

class ContactModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function generateNextCode(): string
    {
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM contacts')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'LH' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM contacts WHERE contact_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO contacts (contact_code, name, email, phone, subject, message, status)
                VALUES (:contact_code, :name, :email, :phone, :subject, :message, :status)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':contact_code' => $this->generateNextCode(),
            ':name'         => trim((string) $data['name']),
            ':email'        => mb_strtolower(trim((string) $data['email']), 'UTF-8'),
            ':phone'        => trim((string) ($data['phone'] ?? '')) ?: null,
            ':subject'      => trim((string) $data['subject']),
            ':message'      => trim((string) $data['message']),
            ':status'       => 'unread',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function paginate(array $filters, int $limit, int $offset): array
    {
        $conditions = [];
        $params = [];

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(contact_code LIKE :kw OR name LIKE :kw OR email LIKE :kw OR phone LIKE :kw OR subject LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $status = (string) ($filters['status'] ?? '');
        if (in_array($status, ['unread', 'read', 'replied'], true)) {
            $conditions[] = 'status = :status';
            $params[':status'] = $status;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM contacts {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT * FROM contacts {$whereSql} ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
        ];
    }

    public function countSummary(): array
    {
        $sql = 'SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = "unread" THEN 1 ELSE 0 END) AS unread,
                    SUM(CASE WHEN status = "read" THEN 1 ELSE 0 END) AS read_count,
                    SUM(CASE WHEN status = "replied" THEN 1 ELSE 0 END) AS replied
                FROM contacts';
        $row = $this->db->query($sql)->fetch();

        return [
            'total'   => (int) ($row['total'] ?? 0),
            'unread'  => (int) ($row['unread'] ?? 0),
            'read'    => (int) ($row['read_count'] ?? 0),
            'replied' => (int) ($row['replied'] ?? 0),
        ];
    }

    public function updateStatusAndReply(int $id, string $status, ?string $reply = null): bool
    {
        $allowed = ['unread', 'read', 'replied'];
        $safeStatus = in_array($status, $allowed, true) ? $status : 'read';

        $stmt = $this->db->prepare(
            'UPDATE contacts SET status = :status, admin_reply = :reply WHERE id = :id'
        );
        return $stmt->execute([
            ':status' => $safeStatus,
            ':reply'  => $reply !== null && trim($reply) !== '' ? trim($reply) : null,
            ':id'     => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}