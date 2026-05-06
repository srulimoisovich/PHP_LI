<?php

class Car
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Возвращает автомобили с учетом фильтров и сортировки.
     *
     * @param array $filters Фильтры каталога.
     * @return array Строки автомобилей.
     */
    public function search(array $filters = []): array
    {
        $sql = 'SELECT cars.*, car_categories.name AS category_name FROM cars LEFT JOIN car_categories ON car_categories.id = cars.category_id WHERE 1=1';
        $params = [];

        if (!empty($filters['public'])) {
            $sql .= " AND cars.status <> 'hidden'";
        }
        if (!empty($filters['q'])) {
            $sql .= ' AND (cars.brand LIKE ? OR cars.model LIKE ?)';
            $params[] = '%' . $filters['q'] . '%';
            $params[] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['category_id'])) {
            $sql .= ' AND cars.category_id = ?';
            $params[] = (int)$filters['category_id'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND cars.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= ' AND cars.price_per_day <= ?';
            $params[] = (float)$filters['max_price'];
        }

        $sortMap = [
            'price_asc' => 'cars.price_per_day ASC',
            'price_desc' => 'cars.price_per_day DESC',
            'year_desc' => 'cars.year DESC',
            'power_desc' => 'cars.horsepower DESC',
            'title_asc' => 'cars.brand ASC, cars.model ASC',
        ];
        $sql .= ' ORDER BY ' . ($sortMap[$filters['sort'] ?? ''] ?? 'cars.created_at DESC');

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Возвращает популярные автомобили для главной страницы.
     *
     * @param int $limit Количество автомобилей.
     * @return array Строки автомобилей.
     */
    public function popular(int $limit = 6): array
    {
        $stmt = $this->db->prepare("SELECT cars.*, car_categories.name AS category_name FROM cars LEFT JOIN car_categories ON car_categories.id = cars.category_id WHERE cars.status = 'available' ORDER BY cars.horsepower DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Находит автомобиль по идентификатору.
     *
     * @param int $id Идентификатор автомобиля.
     * @return array|null Строка автомобиля или null.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT cars.*, car_categories.name AS category_name FROM cars LEFT JOIN car_categories ON car_categories.id = cars.category_id WHERE cars.id = ?');
        $stmt->execute([$id]);
        $car = $stmt->fetch();
        return $car ?: null;
    }

    /**
     * Создает автомобиль.
     *
     * @param array $data Данные автомобиля.
     * @return bool Результат операции.
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO cars (brand, model, generation, year, category_id, transmission, fuel_type, engine, horsepower, acceleration, price_per_day, deposit, status, image, description, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
        return $stmt->execute($this->payload($data));
    }

    /**
     * Обновляет автомобиль.
     *
     * @param int $id Идентификатор автомобиля.
     * @param array $data Данные автомобиля.
     * @return bool Результат операции.
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE cars SET brand = ?, model = ?, generation = ?, year = ?, category_id = ?, transmission = ?, fuel_type = ?, engine = ?, horsepower = ?, acceleration = ?, price_per_day = ?, deposit = ?, status = ?, image = ?, description = ?, updated_at = NOW() WHERE id = ?');
        $payload = $this->payload($data);
        $payload[] = $id;
        return $stmt->execute($payload);
    }

    /**
     * Удаляет автомобиль.
     *
     * @param int $id Идентификатор автомобиля.
     * @return bool Результат операции.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM cars WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Подсчитывает автомобили с необязательным фильтром по статусу.
     *
     * @param string|null $status Необязательный статус.
     * @return int Количество автомобилей.
     */
    public function count(?string $status = null): int
    {
        if ($status) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM cars WHERE status = ?');
            $stmt->execute([$status]);
            return (int)$stmt->fetchColumn();
        }
        return (int)$this->db->query('SELECT COUNT(*) FROM cars')->fetchColumn();
    }

    /**
     * Преобразует данные формы в набор значений для базы данных.
     *
     * @param array $data Данные автомобиля.
     * @return array Подготовленные значения.
     */
    private function payload(array $data): array
    {
        return [
            $data['brand'], $data['model'], $data['generation'], (int)$data['year'], (int)$data['category_id'],
            $data['transmission'], $data['fuel_type'], $data['engine'], (int)$data['horsepower'],
            (float)$data['acceleration'], (float)$data['price_per_day'], (float)$data['deposit'],
            $data['status'], $data['image'], $data['description'],
        ];
    }
}
