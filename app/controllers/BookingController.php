<?php

class BookingController
{
    private Booking $bookings;
    private Car $cars;

    public function __construct()
    {
        $this->bookings = new Booking();
        $this->cars = new Car();
    }

    /**
     * Отображает форму бронирования.
     *
     * @return void
     */
    public function form(): void
    {
        requireAuth();
        $carId = (int)($_GET['car_id'] ?? 0);
        $car = $carId ? $this->cars->find($carId) : null;
        view('bookings/form', [
            'title' => 'Бронирование',
            'car' => $car,
            'cars' => $this->cars->search(['public' => true, 'status' => 'available']),
        ]);
    }

    /**
     * Сохраняет заявку на бронирование.
     *
     * @return void
     */
    public function store(): void
    {
        requireAuth();
        $car = $this->cars->find((int)post('car_id'));
        $start = post('start_date');
        $end = post('end_date');
        $errors = [];

        if (!$car || $car['status'] !== 'available') {
            $errors[] = 'Выберите доступный автомобиль.';
        }
        if (!$start || !$end || strtotime($start) === false || strtotime($end) === false) {
            $errors[] = 'Укажите корректные даты аренды.';
        } elseif (strtotime($end) < strtotime($start)) {
            $errors[] = 'Дата окончания не может быть раньше даты начала.';
        }
        if (post('phone') === '') {
            $errors[] = 'Укажите телефон для связи.';
        }
        if (!isset($_POST['terms'])) {
            $errors[] = 'Необходимо согласиться с условиями аренды.';
        }

        if ($errors) {
            view('bookings/form', [
                'title' => 'Бронирование',
                'errors' => $errors,
                'old' => $_POST,
                'car' => $car,
                'cars' => $this->cars->search(['public' => true, 'status' => 'available']),
            ]);
            return;
        }

        $days = max(1, ((strtotime($end) - strtotime($start)) / 86400) + 1);
        $this->bookings->create([
            'user_id' => currentUser()['id'],
            'car_id' => $car['id'],
            'start_date' => $start,
            'end_date' => $end,
            'total_price' => $days * (float)$car['price_per_day'],
            'contact_phone' => post('phone'),
            'client_comment' => post('client_comment'),
        ]);

        flash('success', 'Заявка отправлена. Администратор свяжется с вами для подтверждения.');
        redirect('dashboard');
    }

    /**
     * Отображает личный кабинет пользователя.
     *
     * @return void
     */
    public function dashboard(): void
    {
        requireAuth();
        view('bookings/dashboard', [
            'title' => 'Личный кабинет',
            'bookings' => $this->bookings->forUser(currentUser()['id']),
        ]);
    }
}
