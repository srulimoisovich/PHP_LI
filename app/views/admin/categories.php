<section class="page-head compact">
    <span class="eyebrow">Admin</span>
    <h1>Категории автомобилей</h1>
</section>
<?php require __DIR__ . '/_nav.php'; ?>

<section class="panel two-col">
    <form class="admin-form" method="post" action="<?= url('admin/categories/save') ?>">
        <h2><?= $editCategory ? 'Редактировать категорию' : 'Добавить категорию' ?></h2>
        <input type="hidden" name="id" value="<?= e($editCategory['id'] ?? '') ?>">
        <label>Название <input name="name" required value="<?= e($editCategory['name'] ?? '') ?>"></label>
        <label>Описание <textarea name="description" rows="4"><?= e($editCategory['description'] ?? '') ?></textarea></label>
        <button class="btn primary" type="submit">Сохранить</button>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Название</th><th>Описание</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= e($category['name']) ?></td>
                    <td><?= e($category['description']) ?></td>
                    <td class="table-actions">
                        <a class="btn small" href="<?= url('admin/categories?edit=' . $category['id']) ?>">Edit</a>
                        <form method="post" action="<?= url('admin/categories/delete') ?>" onsubmit="return confirm('Удалить категорию?')">
                            <input type="hidden" name="id" value="<?= e($category['id']) ?>">
                            <button class="btn danger small" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

