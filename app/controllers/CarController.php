<?php

class CarController
{
    private Car $cars;
    private Category $categories;

    public function __construct()
    {
        $this->cars = new Car();
        $this->categories = new Category();
    }

    /**
     * Отображает публичный каталог автомобилей.
     *
     * @return void
     */
    public function catalog(): void
    {
        $filters = [
            'public' => true,
            'q' => trim($_GET['q'] ?? ''),
            'category_id' => $_GET['category_id'] ?? '',
            'status' => $_GET['status'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'sort' => $_GET['sort'] ?? '',
        ];
        view('cars/catalog', [
            'title' => 'Каталог автомобилей',
            'cars' => $this->cars->search($filters),
            'categories' => $this->categories->all(),
            'filters' => $filters,
        ]);
    }

    /**
     * Отображает страницу автомобиля.
     *
     * @param int $id Идентификатор автомобиля.
     * @return void
     */
    public function show(int $id): void
    {
        $car = $this->cars->find($id);
        if (!$car || $car['status'] === 'hidden') {
            http_response_code(404);
            view('home/not_found', ['title' => 'Автомобиль не найден']);
            return;
        }
        view('cars/show', ['title' => $car['brand'] . ' ' . $car['model'], 'car' => $car]);
    }
}
