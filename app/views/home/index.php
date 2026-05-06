<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Premium car rental</span>
        <h1>Премиальные автомобили для тех, кто выбирает скорость, стиль и контроль.</h1>
        <p>Выберите BMW M, AMG, Porsche или Cadillac для поездки, события, фотосессии или выходных.</p>
        <div class="actions">
            <a class="btn primary" href="<?= url('cars') ?>">Смотреть автомобили</a>
            <a class="btn ghost" href="<?= url('booking') ?>">Забронировать</a>
        </div>
    </div>
    <div class="hero-media">
        <img src="<?= e(mediaUrl('assets/img/cars/bmw-m4-competition.jpg')) ?>" alt="DrivePulse premium sport car">
    </div>
</section>

<section class="section">
    <div class="section-head">
        <span class="eyebrow">DrivePulse Advantage</span>
        <h2>Аренда без лишнего шума</h2>
    </div>
    <div class="feature-grid">
        <article><strong>Премиальные комплектации</strong><span>Автомобили с ярким характером и статусом.</span></article>
        <article><strong>Мощный автопарк</strong><span>M, AMG, RS, Porsche, Muscle Car и SUV.</span></article>
        <article><strong>Прозрачные условия</strong><span>Цена, залог и статус видны до заявки.</span></article>
        <article><strong>Быстрое бронирование</strong><span>Форма заявки занимает меньше минуты.</span></article>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <span class="eyebrow">Top power</span>
        <h2>Самые желанные машины недели</h2>
    </div>
    <div class="car-grid">
        <?php foreach ($cars as $car): ?>
            <?php require __DIR__ . '/../cars/_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="section process">
    <div class="section-head">
        <span class="eyebrow">How it works</span>
        <h2>Как работает аренда</h2>
    </div>
    <div class="steps">
        <div><b>01</b><span>Выберите автомобиль</span></div>
        <div><b>02</b><span>Отправьте заявку</span></div>
        <div><b>03</b><span>Дождитесь подтверждения</span></div>
        <div><b>04</b><span>Получите автомобиль</span></div>
    </div>
</section>

<section class="cta">
    <h2>Забронируйте автомобиль уже сегодня.</h2>
    <a class="btn primary" href="<?= url('cars') ?>">Выбрать модель</a>
</section>
