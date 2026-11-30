<?php

declare(strict_types=1);

/** Dữ liệu mở rộng C5 được tách riêng để không sửa schema users do C6 quản lý. */
class MemberProfileModel
{
    public function __construct(private PDO $db)
    {
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.id, u.name, u.email, u.avatar, u.role, u.is_locked, u.created_at,
                    mp.phone, mp.address
             FROM users u
             LEFT JOIN member_profiles mp ON mp.user_id = u.id
             WHERE u.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function getPasswordHash(int $userId): ?string
    {
        $stmt = $this->db->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);
        $hash = $stmt->fetchColumn();
        return $hash === false ? null : (string) $hash;
    }

    public function updateDetails(int $userId, string $name, string $phone, string $address): bool
    {
        $this->db->beginTransaction();
        try {
            $userStmt = $this->db->prepare(
                'UPDATE users SET name = :name WHERE id = :id AND role = \'member\' AND is_locked = 0'
            );
            $userStmt->execute(['name' => $name, 'id' => $userId]);
            if ($userStmt->rowCount() === 0) {
                $check = $this->db->prepare('SELECT id FROM users WHERE id = :id AND role = \'member\' AND is_locked = 0');
                $check->execute(['id' => $userId]);
                if (!$check->fetchColumn()) {
                    $this->db->rollBack();
                    return false;
                }
            }

            $profileStmt = $this->db->prepare(
                'INSERT INTO member_profiles (user_id, phone, address)
                 VALUES (:user_id, :phone, :address)
                 ON DUPLICATE KEY UPDATE phone = VALUES(phone), address = VALUES(address), updated_at = CURRENT_TIMESTAMP'
            );
            $profileStmt->execute(['user_id' => $userId, 'phone' => $phone, 'address' => $address]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function updateAvatar(int $userId, string $avatarPath): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET avatar = :avatar WHERE id = :id AND role = \'member\' AND is_locked = 0'
        );
        $stmt->execute(['avatar' => $avatarPath, 'id' => $userId]);
        if ($stmt->rowCount() > 0) {
            return true;
        }
        $check = $this->db->prepare('SELECT id FROM users WHERE id = :id AND role = \'member\' AND is_locked = 0');
        $check->execute(['id' => $userId]);
        return (bool) $check->fetchColumn();
    }

    public function updatePasswordHash(int $userId, string $passwordHash): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id AND role = \'member\' AND is_locked = 0'
        );
        $stmt->execute(['password_hash' => $passwordHash, 'id' => $userId]);
        return $stmt->rowCount() > 0;
    }
}
