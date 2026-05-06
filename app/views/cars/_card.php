<article class="car-card">
    <img src="<?= e(mediaUrl($car['image'])) ?>" alt="<?= e($car['brand'] . ' ' . $car['model']) ?>">
    <div class="card-body">
        <div class="badges">
            <span><?= e($car['category_name'] ?? 'Premium') ?></span>
            <span class="status status-<?= e($car['status']) ?>"><?= e($car['status']) ?></span>
        </div>
        <h3><?= e($car['brand']) ?> <?= e($car['model']) ?></h3>
        <p><?= e($car['year']) ?> · <?= e($car['horsepower']) ?> hp · <?= e($car['acceleration']) ?>s 0-100</p>
        <div class="card-bottom">
            <strong>€<?= e($car['price_per_day']) ?>/day</strong>
            <a class="btn small" href="<?= url('cars/' . $car['id']) ?>">Подробнее</a>
        </div>
    </div>
</article>
