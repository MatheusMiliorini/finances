<?php
namespace App\Infrastructure\Repository;

use App\Domain\Category;
use PDO;

class CategoryRepository
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * READ: Get categories for a specific user
     */
    public function getByUserId(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE userId = ? ORDER BY name ASC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, Category::class);
    }

    /**
     * READ: Get a single category by ID
     */
    public function getById(int $id): ?Category
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $category = $stmt->fetchObject(Category::class);
        return $category ?: null;
    }

    /**
     * CREATE: Add a new category
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO categories (name, icon, parentId, userId) VALUES (:name, :icon, :parentId, :userId)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'icon' => $data['icon'] ?? null,
            'parentId' => $data['parentId'] ?? null,
            'userId' => $data['userId']
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * UPDATE: Modify an existing category
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE categories SET name = :name, icon = :icon, parentId = :parentId WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'icon' => $data['icon'] ?? null,
            'parentId' => $data['parentId'] ?? null
        ]);
    }

    /**
     * DELETE: Remove a category
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
