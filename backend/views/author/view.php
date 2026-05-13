<?php

/** @var yii\web\View $this */
/** @var common\models\Author $model */

use yii\bootstrap5\Html;

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Удалить этого автора?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('К списку', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </p>
    <p>Книги:</p>
    <ul>
        <?php foreach ($model->books as $b): ?>
            <li><?= Html::encode($b->title) ?> (<?= (int) $b->publication_year ?>)</li>
        <?php endforeach; ?>
        <?php if (count($model->books) === 0): ?>
            <li>Нет книг</li>
        <?php endif; ?>
    </ul>
</div>
