<?php

/** @var yii\web\View $this */
/** @var common\models\Author $model */
/** @var frontend\models\AuthorSubscribeForm $subscribeModel */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('К списку авторов', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::beginForm(['delete', 'id' => $model->id], 'post', ['class' => 'd-inline', 'onsubmit' => 'return confirm("Удалить автора и связанные данные?");']) ?>
            <?= Html::submitButton('Удалить', ['class' => 'btn btn-danger']) ?>
            <?= Html::endForm() ?>
        <?php endif; ?>
    </p>

    <h2>Книги</h2>
    <ul>
        <?php foreach ($model->books as $b): ?>
            <li><?= Html::a(Html::encode($b->title), ['/book/view', 'id' => $b->id]) ?> (<?= (int) $b->publication_year ?>)</li>
        <?php endforeach; ?>
        <?php if (count($model->books) === 0): ?>
            <li>Пока нет книг</li>
        <?php endif; ?>
    </ul>

    <h2>Подписка на новые книги</h2>
    <p>Укажите телефон — при выходе новой книги этого автора отправим SMS (тестовый режим — эмулятор).</p>
    <?php $form = ActiveForm::begin(['action' => ['subscribe', 'id' => $model->id], 'method' => 'post']); ?>
    <?= $form->field($subscribeModel, 'phone')->textInput(['placeholder' => '+7 900 000-00-00']) ?>
    <div class="form-group">
        <?= Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
