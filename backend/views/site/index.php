<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = 'Редактирование каталога';
?>
<div class="site-index">
    <div class="jumbotron text-center bg-light p-5 rounded">
        <h1>Редактирование каталога</h1>
        <p class="lead">Войдите, чтобы добавлять и менять книги и авторов.</p>
        <?php if (Yii::$app->user->isGuest): ?>
            <p><?= Html::a('Вход', ['/site/login'], ['class' => 'btn btn-lg btn-primary']) ?></p>
        <?php else: ?>
            <p>
                <?= Html::a('Книги', ['/book/index'], ['class' => 'btn btn-primary me-2']) ?>
                <?= Html::a('Авторы', ['/author/index'], ['class' => 'btn btn-primary']) ?>
            </p>
        <?php endif; ?>
        <?php $fe = Yii::$app->params['frontendBaseUrl'] ?? '#'; ?>
        <p class="mt-3"><?= Html::a('Публичный каталог', $fe, ['class' => 'btn btn-outline-secondary', 'target' => '_blank']) ?></p>
    </div>
</div>
