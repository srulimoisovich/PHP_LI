<section class="car-detail">
    <div class="detail-media">
        <img src="<?= e(mediaUrl($car['image'])) ?>" alt="<?= e($car['brand'] . ' ' . $car['model']) ?>">
    </div>
    <div class="detail-info">
        <div class="badges">
            <span><?= e($car['category_name']) ?></span>
            <span class="status status-<?= e($car['status']) ?>"><?= e($car['status']) ?></span>
        </div>
        <h1><?= e($car['brand']) ?> <?= e($car['model']) ?></h1>
        <p class="lead"><?= e($car['description']) ?></p>
        <div class="spec-grid">
            <div><span>Поколение</span><strong><?= e($car['generation']) ?></strong></div>
            <div><span>Год</span><strong><?= e($car['year']) ?></strong></div>
            <div><span>Двигатель</span><strong><?= e($car['engine']) ?></strong></div>
            <div><span>Мощность</span><strong><?= e($car['horsepower']) ?> hp</strong></div>
            <div><span>Разгон</span><strong><?= e($car['acceleration']) ?>s</strong></div>
            <div><span>КПП</span><strong><?= e($car['transmission']) ?></strong></div>
            <div><span>Топливо</span><strong><?= e($car['fuel_type']) ?></strong></div>
            <div><span>Залог</span><strong>€<?= e($car['deposit']) ?></strong></div>
        </div>
        <div class="price-line">
            <strong>€<?= e($car['price_per_day']) ?>/day</strong>
            <?php if ($car['status'] === 'available'): ?>
                <a class="btn primary" href="<?= url('booking?car_id=' . $car['id']) ?>">Забронировать</a>
            <?php endif; ?>
        </div>
    </div>
</section>
