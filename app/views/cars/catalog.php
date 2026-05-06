<section class="page-head">
    <span class="eyebrow">Fleet</span>
    <h1>Каталог автомобилей</h1>
    <p>Фильтруйте автопарк по категории, статусу, цене, мощности и году выпуска.</p>
</section>

<form class="filter-bar" method="get" action="<?= url('cars') ?>">
    <input type="search" name="q" placeholder="BMW, AMG, Porsche..." value="<?= e($filters['q']) ?>">
    <select name="category_id">
        <option value="">Все категории</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= e($category['id']) ?>" <?= (string)$filters['category_id'] === (string)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="status">
        <option value="">Любой статус</option>
        <?php foreach (['available' => 'Available', 'booked' => 'Booked', 'service' => 'Service'] as $value => $label): ?>
            <option value="<?= e($value) ?>" <?= $filters['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="max_price" placeholder="Цена до €" value="<?= e($filters['max_price']) ?>">
    <select name="sort">
        <option value="">Сначала новые</option>
        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Цена ↑</option>
        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Цена ↓</option>
        <option value="year_desc" <?= $filters['sort'] === 'year_desc' ? 'selected' : '' ?>>Год</option>
        <option value="power_desc" <?= $filters['sort'] === 'power_desc' ? 'selected' : '' ?>>Мощность</option>
    </select>
    <button class="btn primary" type="submit">Найти</button>
</form>

<?php if ($cars): ?>
    <div class="car-grid catalog-grid">
        <?php foreach ($cars as $car): ?>
            <?php require __DIR__ . '/_card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <section class="empty-state">
        <h2>Автомобили не найдены</h2>
        <p>Измените фильтры или вернитесь позже.</p>
    </section>
<?php endif; ?>

