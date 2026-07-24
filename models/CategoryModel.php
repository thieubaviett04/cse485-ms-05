<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/data.php';

class CategoryModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = db();
    }

    public function all(): array
    {
        $sql = 'SELECT id, name, description FROM categories ORDER BY name';
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT id, name, description FROM categories WHERE id = :id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $category = $stmt->fetch();

        if ($category === false) {
            return null;
        }

        return $category;
    }

    public function create(string $name, ?string $description): int
    {
        $sql = 'INSERT INTO categories (name, description) VALUES (:name, :description)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'name' => trim($name),
            'description' => $description !== null ? trim($description) : null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $name, ?string $description): bool
    {
        $sql = 'UPDATE categories SET name = :name, description = :description WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'name' => trim($name),
            'description' => $description !== null ? trim($description) : null,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM categories WHERE id = :id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
