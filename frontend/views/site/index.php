<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = 'Каталог книг';
?>
<div class="site-index">
    <div class="jumbotron text-center bg-light p-5 rounded">
        <h1>Каталог книг</h1>
        <p class="lead">Публичный каталог. Войдите, чтобы добавлять и редактировать книги и авторов.</p>
        <p>
            <?= Html::a('Книги', ['/book/index'], ['class' => 'btn btn-primary me-2']) ?>
            <?= Html::a('Авторы', ['/author/index'], ['class' => 'btn btn-primary me-2']) ?>
            <?= Html::a('Отчёт', ['/report/index'], ['class' => 'btn btn-outline-primary me-2']) ?>
        </p>
        <?php if (Yii::$app->user->isGuest): ?>
            <p class="mt-3"><?= Html::a('Вход', ['/site/login'], ['class' => 'btn btn-success']) ?></p>
        <?php endif; ?>
    </div>
</div>
