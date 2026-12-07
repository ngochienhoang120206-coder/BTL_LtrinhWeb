<?php
declare(strict_types=1);

class UserModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1');
        $stmt->execute([':email' => trim($email)]);
        $row = $stmt->fetch();
        return is_array($row) ? $row : null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                'SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(:email) AND id != :id'
            );
            $stmt->execute([':email' => trim($email), ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(:email)'
            );
            $stmt->execute([':email' => trim($email)]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function generateNextCode(): string
    {
        $maxId = (int) $this->db->query('SELECT COALESCE(MAX(id), 0) FROM users')->fetchColumn();
        $next = $maxId + 1;
        do {
            $code = 'ND' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE user_code = :code');
            $stmt->execute([':code' => $code]);
            $exists = (int) $stmt->fetchColumn() > 0;
            $next++;
        } while ($exists);

        return $code;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO users (
                    user_code, name, email, phone, password_hash, role, avatar,
                    address_street, address_ward, address_city, is_locked
                ) VALUES (
                    :user_code, :name, :email, :phone, :password_hash, :role, :avatar,
                    :address_street, :address_ward, :address_city, :is_locked
                )';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_code'      => $data['user_code'] ?? $this->generateNextCode(),
            ':name'           => trim((string) $data['name']),
            ':email'          => mb_strtolower(trim((string) $data['email']), 'UTF-8'),
            ':phone'          => trim((string) ($data['phone'] ?? '')) ?: null,
            ':password_hash'  => password_hash((string) $data['password'], PASSWORD_DEFAULT),
            ':role'           => ($data['role'] ?? 'member') === 'admin' ? 'admin' : 'member',
            ':avatar'         => $data['avatar'] ?? 'assets/images/avatars/avatar-default.png',
            ':address_street' => $data['address_street'] ?? null,
            ':address_ward'   => $data['address_ward'] ?? null,
            ':address_city'   => $data['address_city'] ?? null,
            ':is_locked'      => (int) ($data['is_locked'] ?? 0),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $data): bool
    {
        $sql = 'UPDATE users
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    address_street = :address_street,
                    address_ward = :address_ward,
                    address_city = :address_city
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'           => trim((string) $data['name']),
            ':email'          => mb_strtolower(trim((string) $data['email']), 'UTF-8'),
            ':phone'          => trim((string) ($data['phone'] ?? '')) ?: null,
            ':address_street' => trim((string) ($data['address_street'] ?? '')) ?: null,
            ':address_ward'   => trim((string) ($data['address_ward'] ?? '')) ?: null,
            ':address_city'   => trim((string) ($data['address_city'] ?? '')) ?: null,
            ':id'             => $id,
        ]);
    }

    public function updateAvatar(int $id, string $avatarPath): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET avatar = :avatar WHERE id = :id');
        return $stmt->execute([
            ':avatar' => $avatarPath,
            ':id'     => $id,
        ]);
    }

    public function updatePassword(int $id, string $newPassword, int $forceChange = 0): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET password_hash = :hash, force_password_change = :force WHERE id = :id'
        );
        return $stmt->execute([
            ':hash'  => password_hash($newPassword, PASSWORD_DEFAULT),
            ':force' => $forceChange,
            ':id'    => $id,
        ]);
    }

    /** Danh sách người dùng có tìm kiếm, lọc và phân trang cho Admin */
    public function paginate(array $filters, int $limit, int $offset): array
    {
        [$whereSql, $params] = $this->buildFilterWhere($filters);

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM users {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT * FROM users {$whereSql} ORDER BY id DESC LIMIT :limit OFFSET :offset";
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
                    SUM(CASE WHEN role = "member" THEN 1 ELSE 0 END) AS members,
                    SUM(CASE WHEN role = "admin" THEN 1 ELSE 0 END) AS admins,
                    SUM(CASE WHEN is_locked = 1 THEN 1 ELSE 0 END) AS locked
                FROM users';
        $row = $this->db->query($sql)->fetch();
        return [
            'total'   => (int) ($row['total'] ?? 0),
            'members' => (int) ($row['members'] ?? 0),
            'admins'  => (int) ($row['admins'] ?? 0),
            'locked'  => (int) ($row['locked'] ?? 0),
        ];
    }

    public function adminUpdate(int $id, array $data): bool
    {
        $sql = 'UPDATE users
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    role = :role,
                    address_street = :address_street,
                    address_ward = :address_ward,
                    address_city = :address_city
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'           => trim((string) $data['name']),
            ':email'          => mb_strtolower(trim((string) $data['email']), 'UTF-8'),
            ':phone'          => trim((string) ($data['phone'] ?? '')) ?: null,
            ':role'           => ($data['role'] ?? 'member') === 'admin' ? 'admin' : 'member',
            ':address_street' => trim((string) ($data['address_street'] ?? '')) ?: null,
            ':address_ward'   => trim((string) ($data['address_ward'] ?? '')) ?: null,
            ':address_city'   => trim((string) ($data['address_city'] ?? '')) ?: null,
            ':id'             => $id,
        ]);
    }

    public function setLockStatus(int $id, bool $locked, ?string $reason = null, ?string $note = null): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET is_locked = :locked, lock_reason = :reason, lock_note = :note WHERE id = :id'
        );
        return $stmt->execute([
            ':locked' => $locked ? 1 : 0,
            ':reason' => $locked ? ($reason ?: null) : null,
            ':note'   => $locked ? ($note ?: null) : null,
            ':id'     => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function buildFilterWhere(array $filters): array
    {
        $conditions = [];
        $params = [];

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $conditions[] = '(name LIKE :kw OR email LIKE :kw OR phone LIKE :kw OR user_code LIKE :kw)';
            $params[':kw'] = '%' . $keyword . '%';
        }

        $role = (string) ($filters['role'] ?? '');
        if (in_array($role, ['member', 'admin'], true)) {
            $conditions[] = 'role = :role';
            $params[':role'] = $role;
        }

        $status = (string) ($filters['status'] ?? '');
        if ($status === 'active') {
            $conditions[] = 'is_locked = 0';
        } elseif ($status === 'locked') {
            $conditions[] = 'is_locked = 1';
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$whereSql, $params];
    }
}