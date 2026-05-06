<section class="page-head compact">
    <span class="eyebrow">Admin</span>
    <h1>Управление автомобилями</h1>
</section>
<?php require __DIR__ . '/_nav.php'; ?>

<section class="panel">
    <h2><?= $editCar ? 'Редактировать автомобиль' : 'Добавить автомобиль' ?></h2>
    <form class="admin-form" method="post" action="<?= url('admin/cars/save') ?>" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= e($editCar['id'] ?? '') ?>">
        <input type="hidden" name="current_image" value="<?= e($editCar['image'] ?? '') ?>">
        <div class="form-grid">
            <label>Бренд <input name="brand" required value="<?= e($editCar['brand'] ?? '') ?>"></label>
            <label>Модель <input name="model" required value="<?= e($editCar['model'] ?? '') ?>"></label>
            <label>Поколение <input name="generation" value="<?= e($editCar['generation'] ?? '') ?>"></label>
            <label>Год <input type="number" name="year" required value="<?= e($editCar['year'] ?? '') ?>"></label>
            <label>Категория
                <select name="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category['id']) ?>" <?= (string)($editCar['category_id'] ?? '') === (string)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Статус
                <select name="status">
                    <?php foreach (['available', 'booked', 'service', 'hidden'] as $status): ?>
                        <option value="<?= e($status) ?>" <?= ($editCar['status'] ?? 'available') === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>КПП <input name="transmission" value="<?= e($editCar['transmission'] ?? 'Automatic') ?>"></label>
            <label>Топливо <input name="fuel_type" value="<?= e($editCar['fuel_type'] ?? 'Petrol') ?>"></label>
            <label>Двигатель <input name="engine" value="<?= e($editCar['engine'] ?? '') ?>"></label>
            <label>Мощность <input type="number" name="horsepower" value="<?= e($editCar['horsepower'] ?? '') ?>"></label>
            <label>Разгон 0-100 <input type="number" step="0.1" name="acceleration" value="<?= e($editCar['acceleration'] ?? '') ?>"></label>
            <label>Цена/день <input type="number" step="0.01" name="price_per_day" required value="<?= e($editCar['price_per_day'] ?? '') ?>"></label>
            <label>Залог <input type="number" step="0.01" name="deposit" value="<?= e($editCar['deposit'] ?? '') ?>"></label>
            <label>Изображение автомобиля <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" <?= $editCar ? '' : 'required' ?>></label>
        </div>
        <?php if (!empty($editCar['image'])): ?>
            <div class="image-preview">
                <img src="<?= e(mediaUrl($editCar['image'])) ?>" alt="<?= e($editCar['brand'] . ' ' . $editCar['model']) ?>">
                <span>Текущее изображение будет сохранено, если не выбрать новый файл.</span>
            </div>
        <?php endif; ?>
        <label>Описание <textarea name="description" required rows="4"><?= e($editCar['description'] ?? '') ?></textarea></label>
        <button class="btn primary" type="submit">Сохранить</button>
    </form>
</section>

<section class="panel">
    <h2>Автопарк</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Автомобиль</th><th>Категория</th><th>Год</th><th>Цена</th><th>Статус</th><th>Действия</th></tr></thead>
            <tbody>
            <?php foreach ($cars as $car): ?>
                <tr>
                    <td><?= e($car['brand'] . ' ' . $car['model']) ?></td>
                    <td><?= e($car['category_name']) ?></td>
                    <td><?= e($car['year']) ?></td>
                    <td>€<?= e($car['price_per_day']) ?></td>
                    <td><span class="status status-<?= e($car['status']) ?>"><?= e($car['status']) ?></span></td>
                    <td class="table-actions">
                        <a class="btn small" href="<?= url('admin/cars?edit=' . $car['id']) ?>">Edit</a>
                        <form method="post" action="<?= url('admin/cars/delete') ?>" onsubmit="return confirm('Удалить автомобиль?')">
                            <input type="hidden" name="id" value="<?= e($car['id']) ?>">
                            <button class="btn danger small" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
