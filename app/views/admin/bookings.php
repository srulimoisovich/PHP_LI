<section class="page-head compact">
    <span class="eyebrow">Admin</span>
    <h1>Заявки на бронирование</h1>
</section>
<?php require __DIR__ . '/_nav.php'; ?>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Клиент</th><th>Автомобиль</th><th>Даты</th><th>Сумма</th><th>Телефон</th><th>Комментарий</th><th>Статус</th></tr></thead>
            <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= e($booking['user_name']) ?><br><span class="muted"><?= e($booking['email']) ?></span></td>
                    <td><?= e($booking['brand'] . ' ' . $booking['model']) ?></td>
                    <td><?= e($booking['start_date']) ?> - <?= e($booking['end_date']) ?></td>
                    <td>€<?= e($booking['total_price']) ?></td>
                    <td><?= e($booking['contact_phone']) ?></td>
                    <td><?= e($booking['client_comment']) ?></td>
                    <td>
                        <form method="post" action="<?= url('admin/bookings/status') ?>">
                            <input type="hidden" name="id" value="<?= e($booking['id']) ?>">
                            <select name="status" onchange="this.form.submit()">
                                <?php foreach (['new', 'confirmed', 'rejected', 'completed', 'cancelled'] as $status): ?>
                                    <option value="<?= e($status) ?>" <?= $booking['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
