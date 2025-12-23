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

    // Add delete, update, and getById as needed...
}
