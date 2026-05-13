<?php

/** @var yii\web\View $this */
/** @var common\models\Book $model */

use yii\bootstrap5\Html;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('К списку книг', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::beginForm(['delete', 'id' => $model->id], 'post', ['class' => 'd-inline', 'onsubmit' => 'return confirm("Удалить книгу?");']) ?>
            <?= Html::submitButton('Удалить', ['class' => 'btn btn-danger']) ?>
            <?= Html::endForm() ?>
        <?php endif; ?>
    </p>
    <table class="table table-bordered">
        <tr><th>Год</th><td><?= (int) $model->publication_year ?></td></tr>
        <tr><th>ISBN</th><td><?= Html::encode($model->isbn) ?></td></tr>
        <tr><th>Описание</th><td><?= nl2br(Html::encode((string) $model->description)) ?></td></tr>
        <tr><th>Авторы</th><td><?php
            foreach ($model->authors as $a) {
                echo Html::a(Html::encode($a->full_name), ['/author/view', 'id' => $a->id]) . '<br>';
            }
        ?></td></tr>
        <?php if ($model->cover_image): ?>
            <tr><th>Обложка</th><td><img src="<?= Html::encode($model->cover_image) ?>" alt="" style="max-width:320px"></td></tr>
        <?php endif; ?>
    </table>
</div>
