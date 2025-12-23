<?php
namespace App\Infrastructure\Repository;

use PDO;
use App\Domain\Account;

class AccountRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function getByUserId(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE userId = ? ORDER BY name ASC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO accounts (userId, name, initial_balance, active)
            VALUES (:userId, :name, :initial_balance, :active)
        ");
        $stmt->execute([
            'userId' => $data['userId'],
            'name' => $data['name'],
            'initial_balance' => $data['initial_balance'],
            'active' => $data['active'] ?? 1
        ]);
    }

    public function getById(int $id): ?Account
    {
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Account($data);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE accounts
            SET name = :name,
                initial_balance = :initial_balance,
                active = :active
            WHERE id = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'initial_balance' => (float) $data['initial_balance'],
            'active' => (int) $data['active']
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM accounts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
