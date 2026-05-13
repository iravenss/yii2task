<?php

/** @var yii\web\View $this */
/** @var frontend\models\AuthorForm $model */

$this->title = 'Новый автор';
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-create">
    <h1><?= \yii\bootstrap5\Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
