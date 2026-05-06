<?php

class AdminController
{
    private Car $cars;
    private Category $categories;
    private Booking $bookings;
    private User $users;

    public function __construct()
    {
        $this->cars = new Car();
        $this->categories = new Category();
        $this->bookings = new Booking();
        $this->users = new User();
    }

    /**
     * Отображает административную панель со статистикой.
     *
     * @return void
     */
    public function dashboard(): void
    {
        requireAdmin();
        view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => [
                'cars' => $this->cars->count(),
                'available' => $this->cars->count('available'),
                'newBookings' => $this->bookings->count('new'),
                'users' => $this->users->count(),
                'categories' => $this->categories->count(),
            ],
            'latestBookings' => $this->bookings->latest(),
        ]);
    }

    /**
     * Отображает управление автомобилями.
     *
     * @return void
     */
    public function cars(): void
    {
        requireAdmin();
        view('admin/cars', [
            'title' => 'Управление автомобилями',
            'cars' => $this->cars->search([]),
            'categories' => $this->categories->all(),
            'editCar' => isset($_GET['edit']) ? $this->cars->find((int)$_GET['edit']) : null,
        ]);
    }

    /**
     * Сохраняет автомобиль из административной панели.
     *
     * @return void
     */
    public function saveCar(): void
    {
        requireAdmin();
        $data = $this->carData();
        $errors = [];
        $uploadedImage = $this->storeCarImage();
        if ($uploadedImage === false) {
            $errors[] = 'Изображение не было сохранено. Выберите JPG, PNG или WEBP файл до 4 MB и размером минимум 900x900 пикселей.';
        }
        if (is_string($uploadedImage)) {
            $data['image'] = $uploadedImage;
        }
        $errors = array_merge($errors, $this->validateCar($data));

        if ($errors) {
            foreach ($errors as $error) {
                flash('error', $error);
            }
            redirect('admin/cars');
        }

        if ((int)post('id') > 0) {
            $this->cars->update((int)post('id'), $data);
            flash('success', 'Автомобиль обновлен.');
        } else {
            $this->cars->create($data);
            flash('success', 'Автомобиль добавлен.');
        }
        redirect('admin/cars');
    }

    /**
     * Удаляет автомобиль.
     *
     * @return void
     */
    public function deleteCar(): void
    {
        requireAdmin();
        $this->cars->delete((int)($_POST['id'] ?? 0));
        flash('success', 'Автомобиль удален.');
        redirect('admin/cars');
    }

    /**
     * Отображает управление категориями.
     *
     * @return void
     */
    public function categories(): void
    {
        requireAdmin();
        view('admin/categories', [
            'title' => 'Категории',
            'categories' => $this->categories->all(),
            'editCategory' => isset($_GET['edit']) ? $this->categories->find((int)$_GET['edit']) : null,
        ]);
    }

    /**
     * Сохраняет категорию.
     *
     * @return void
     */
    public function saveCategory(): void
    {
        requireAdmin();
        $data = ['name' => post('name'), 'description' => post('description')];
        if (mb_strlen($data['name']) < 2) {
            flash('error', 'Название категории слишком короткое.');
            redirect('admin/categories');
        }
        if ((int)post('id') > 0) {
            $this->categories->update((int)post('id'), $data);
            flash('success', 'Категория обновлена.');
        } else {
            $this->categories->create($data);
            flash('success', 'Категория добавлена.');
        }
        redirect('admin/categories');
    }

    /**
     * Удаляет категорию.
     *
     * @return void
     */
    public function deleteCategory(): void
    {
        requireAdmin();
        try {
            $this->categories->delete((int)($_POST['id'] ?? 0));
            flash('success', 'Категория удалена.');
        } catch (PDOException) {
            flash('error', 'Категорию нельзя удалить, пока к ней привязаны автомобили.');
        }
        redirect('admin/categories');
    }

    /**
     * Отображает управление заявками на бронирование.
     *
     * @return void
     */
    public function bookings(): void
    {
        requireAdmin();
        view('admin/bookings', ['title' => 'Заявки', 'bookings' => $this->bookings->all()]);
    }

    /**
     * Изменяет статус заявки на бронирование.
     *
     * @return void
     */
    public function bookingStatus(): void
    {
        requireAdmin();
        $allowed = ['new', 'confirmed', 'rejected', 'completed', 'cancelled'];
        $status = post('status');
        if (in_array($status, $allowed, true)) {
            $this->bookings->updateStatus((int)post('id'), $status);
            flash('success', 'Статус заявки обновлен.');
        }
        redirect('admin/bookings');
    }

    /**
     * Отображает управление пользователями.
     *
     * @return void
     */
    public function users(): void
    {
        requireAdmin();
        view('admin/users', ['title' => 'Пользователи', 'users' => $this->users->all()]);
    }

    /**
     * Создает нового администратора.
     *
     * @return void
     */
    public function createAdmin(): void
    {
        requireAdmin();
        $auth = new AuthController();
        $data = [
            'name' => post('name'),
            'email' => post('email'),
            'phone' => post('phone'),
            'password' => post('password'),
            'role' => 'admin',
        ];
        $errors = $auth->validate($data);
        if ($this->users->findByEmail($data['email'])) {
            $errors[] = 'Такой email уже занят.';
        }
        if ($errors) {
            foreach ($errors as $error) {
                flash('error', $error);
            }
        } else {
            $this->users->create($data);
            flash('success', 'Новый администратор создан.');
        }
        redirect('admin/users');
    }

    /**
     * Обновляет роль пользователя.
     *
     * @return void
     */
    public function updateRole(): void
    {
        requireAdmin();
        $role = post('role') === 'admin' ? 'admin' : 'user';
        $this->users->updateRole((int)post('id'), $role);
        flash('success', 'Роль пользователя обновлена.');
        redirect('admin/users');
    }

    /**
     * Собирает данные формы автомобиля.
     *
     * @return array Данные автомобиля.
     */
    private function carData(): array
    {
        return [
            'brand' => post('brand'),
            'model' => post('model'),
            'generation' => post('generation'),
            'year' => post('year'),
            'category_id' => post('category_id'),
            'transmission' => post('transmission'),
            'fuel_type' => post('fuel_type'),
            'engine' => post('engine'),
            'horsepower' => post('horsepower'),
            'acceleration' => post('acceleration'),
            'price_per_day' => post('price_per_day'),
            'deposit' => post('deposit'),
            'status' => post('status', 'available'),
            'image' => post('current_image'),
            'description' => post('description'),
        ];
    }

    /**
     * Сохраняет загруженное изображение автомобиля и возвращает локальный путь.
     *
     * @return string|null|false Сохраненный относительный путь, null при отсутствии файла или false при ошибке.
     */
    private function storeCarImage(): string|null|false
    {
        if (empty($_FILES['image_file']['name']) || ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        if (($_FILES['image_file']['size'] ?? 0) > 4 * 1024 * 1024) {
            return false;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $mime = mime_content_type($_FILES['image_file']['tmp_name']);
        if (!in_array($mime, $allowed, true)) {
            return false;
        }

        $size = getimagesize($_FILES['image_file']['tmp_name']);
        if (!$size || $size[0] < 900 || $size[1] < 900) {
            return false;
        }

        $filename = date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.jpg';
        $targetDir = __DIR__ . '/../../public/uploads/cars';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $target = $targetDir . '/' . $filename;
        if (!$this->cropImageToSquare($_FILES['image_file']['tmp_name'], $target, $mime)) {
            return false;
        }

        return 'uploads/cars/' . $filename;
    }

    /**
     * Обрезает загруженное изображение по центру и сохраняет его как JPG 900x900.
     *
     * @param string $source Путь к исходному изображению.
     * @param string $target Путь для итогового JPG-файла.
     * @param string $mime MIME-тип исходного файла.
     * @return bool Результат операции.
     */
    private function cropImageToSquare(string $source, string $target, string $mime): bool
    {
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($source),
            'image/png' => imagecreatefrompng($source),
            'image/webp' => imagecreatefromwebp($source),
            default => false,
        };
        if (!$image) {
            return false;
        }

        $image = $this->fixJpegOrientation($image, $source, $mime);
        $width = imagesx($image);
        $height = imagesy($image);
        if ($width < 900 || $height < 900) {
            imagedestroy($image);
            return false;
        }

        $side = min($width, $height);
        $sourceX = (int)(($width - $side) / 2);
        $sourceY = (int)(($height - $side) / 2);
        $result = imagecreatetruecolor(900, 900);
        imagefill($result, 0, 0, imagecolorallocate($result, 245, 247, 250));
        imagecopyresampled($result, $image, 0, 0, $sourceX, $sourceY, 900, 900, $side, $side);

        $saved = imagejpeg($result, $target, 88);
        imagedestroy($image);
        imagedestroy($result);
        return $saved;
    }

    /**
     * Применяет EXIF-ориентацию для JPEG-фотографий, сделанных на телефон.
     *
     * @param GdImage $image Исходное изображение.
     * @param string $source Путь к исходному изображению.
     * @param string $mime MIME-тип исходного файла.
     * @return GdImage Изображение с правильной ориентацией.
     */
    private function fixJpegOrientation(GdImage $image, string $source, string $mime): GdImage
    {
        if ($mime !== 'image/jpeg' || !function_exists('exif_read_data')) {
            return $image;
        }
        $exif = @exif_read_data($source);
        $orientation = (int)($exif['Orientation'] ?? 1);
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => false,
        };
        if (!$rotated) {
            return $image;
        }
        imagedestroy($image);
        return $rotated;
    }

    /**
     * Проверяет данные формы автомобиля.
     *
     * @param array $data Данные автомобиля.
     * @return array Ошибки валидации.
     */
    private function validateCar(array $data): array
    {
        $errors = [];
        foreach (['brand', 'model', 'year', 'category_id', 'price_per_day', 'description'] as $field) {
            if ($data[$field] === '') {
                $errors[] = 'Заполните обязательные поля автомобиля.';
                break;
            }
        }
        if ($data['image'] === '') {
            $errors[] = 'Загрузите изображение автомобиля.';
        }
        if ((int)$data['year'] < 1990 || (int)$data['year'] > (int)date('Y') + 1) {
            $errors[] = 'Год автомобиля указан некорректно.';
        }
        return $errors;
    }
}
