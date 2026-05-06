<section class="auth-page booking-page">
    <form class="form-card wide" method="post" action="<?= url('booking') ?>">
        <span class="eyebrow">Fast request</span>
        <h1>Бронирование автомобиля</h1>
        <?php if (!empty($errors)): ?><div class="form-errors"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
        <label>Автомобиль
            <select name="car_id" required>
                <option value="">Выберите автомобиль</option>
                <?php foreach ($cars as $item): ?>
                    <?php $selected = (string)($old['car_id'] ?? $car['id'] ?? '') === (string)$item['id']; ?>
                    <option value="<?= e($item['id']) ?>" <?= $selected ? 'selected' : '' ?>><?= e($item['brand'] . ' ' . $item['model'] . ' - €' . $item['price_per_day'] . '/day') ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="form-grid">
            <label>Дата начала <input type="date" name="start_date" required value="<?= e($old['start_date'] ?? '') ?>"></label>
            <label>Дата окончания <input type="date" name="end_date" required value="<?= e($old['end_date'] ?? '') ?>"></label>
        </div>
        <label>Телефон <input type="tel" name="phone" required value="<?= e($old['phone'] ?? currentUser()['phone'] ?? '') ?>"></label>
        <label>Комментарий <textarea name="client_comment" rows="4"><?= e($old['client_comment'] ?? '') ?></textarea></label>
        <label class="checkbox"><input type="checkbox" name="terms" required> Согласен с условиями аренды и залогом.</label>
        <button class="btn primary" type="submit">Отправить заявку</button>
    </form>
</section>

