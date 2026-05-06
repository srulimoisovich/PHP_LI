<?php

class HomeController
{
    /**
     * Отображает главную страницу.
     *
     * @return void
     */
    public function index(): void
    {
        $cars = (new Car())->popular(6);
        view('home/index', ['title' => 'Премиальная аренда автомобилей', 'cars' => $cars]);
    }
}
