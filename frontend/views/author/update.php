<?php

/** @var yii\web\View $this */
/** @var frontend\models\AuthorForm $model */
/** @var common\models\Author $author */

$this->title = 'Редактирование: ' . $author->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $author->full_name, 'url' => ['view', 'id' => $author->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="author-update">
    <h1><?= \yii\bootstrap5\Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
