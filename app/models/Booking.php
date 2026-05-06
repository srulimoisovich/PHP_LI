<?php

class Booking
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Создает заявку на бронирование.
     *
     * @param array $data Данные бронирования.
     * @return bool Результат операции.
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("INSERT INTO bookings (user_id, car_id, start_date, end_date, total_price, contact_phone, client_comment, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'new', NOW())");
        return $stmt->execute([
            $data['user_id'], $data['car_id'], $data['start_date'], $data['end_date'], $data['total_price'], $data['contact_phone'], $data['client_comment'],
        ]);
    }

    /**
     * Возвращает бронирования одного пользователя.
     *
     * @param int $userId Идентификатор пользователя.
     * @return array Строки бронирований.
     */
    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT bookings.*, cars.brand, cars.model, cars.image FROM bookings JOIN cars ON cars.id = bookings.car_id WHERE bookings.user_id = ? ORDER BY bookings.created_at DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /**
     * Возвращает все бронирования для админ-панели.
     *
     * @return array Строки бронирований.
     */
    public function all(): array
    {
        return $this->db->query('SELECT bookings.*, users.name AS user_name, users.email, cars.brand, cars.model FROM bookings JOIN users ON users.id = bookings.user_id JOIN cars ON cars.id = bookings.car_id ORDER BY bookings.created_at DESC')->fetchAll();
    }

    /**
     * Возвращает последние бронирования.
     *
     * @param int $limit Количество строк.
     * @return array Строки бронирований.
     */
    public function latest(int $limit = 5): array
    {
        $stmt = $this->db->prepare('SELECT bookings.*, users.name AS user_name, cars.brand, cars.model FROM bookings JOIN users ON users.id = bookings.user_id JOIN cars ON cars.id = bookings.car_id ORDER BY bookings.created_at DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Обновляет статус бронирования.
     *
     * @param int $id Идентификатор бронирования.
     * @param string $status Новый статус.
     * @return bool Результат операции.
     */
    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE bookings SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    /**
     * Подсчитывает бронирования с необязательным фильтром по статусу.
     *
     * @param string|null $status Необязательный статус.
     * @return int Количество бронирований.
     */
    public function count(?string $status = null): int
    {
        if ($status) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE status = ?');
            $stmt->execute([$status]);
            return (int)$stmt->fetchColumn();
        }
        return (int)$this->db->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
    }
}
