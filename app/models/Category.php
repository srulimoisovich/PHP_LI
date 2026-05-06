<?php

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Возвращает все категории автомобилей.
     *
     * @return array Строки категорий.
     */
    public function all(): array
    {
        return $this->db->query('SELECT * FROM car_categories ORDER BY name')->fetchAll();
    }

    /**
     * Находит категорию по идентификатору.
     *
     * @param int $id Идентификатор категории.
     * @return array|null Строка категории или null.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM car_categories WHERE id = ?');
        $stmt->execute([$id]);
        $category = $stmt->fetch();
        return $category ?: null;
    }

    /**
     * Создает новую категорию.
     *
     * @param array $data Данные категории.
     * @return bool Результат операции.
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO car_categories (name, description, created_at) VALUES (?, ?, NOW())');
        return $stmt->execute([$data['name'], $data['description']]);
    }

    /**
     * Обновляет категорию.
     *
     * @param int $id Идентификатор категории.
     * @param array $data Данные категории.
     * @return bool Результат операции.
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE car_categories SET name = ?, description = ? WHERE id = ?');
        return $stmt->execute([$data['name'], $data['description'], $id]);
    }

    /**
     * Удаляет категорию.
     *
     * @param int $id Идентификатор категории.
     * @return bool Результат операции.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM car_categories WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Подсчитывает количество категорий.
     *
     * @return int Количество категорий.
     */
    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM car_categories')->fetchColumn();
    }
}
