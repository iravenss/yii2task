<?php

/** @var yii\web\View $this */
/** @var frontend\models\BookForm $model */
/** @var common\models\Author[] $presetAuthors */

$this->title = 'Новая книга';
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-create">
    <h1><?= \yii\bootstrap5\Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model, 'presetAuthors' => $presetAuthors]) ?>
</div>
