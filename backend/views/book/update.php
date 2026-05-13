<?php

/** @var yii\web\View $this */
/** @var backend\models\BookForm $model */
/** @var common\models\Author[] $presetAuthors */
/** @var common\models\Book $book */

$this->title = 'Редактирование: ' . $book->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $book->title, 'url' => ['view', 'id' => $book->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="book-update">
    <h1><?= \yii\bootstrap5\Html::encode($this->title) ?></h1>
    <?php if ($book->cover_image): ?>
        <p>Текущая обложка: <img src="<?= \yii\bootstrap5\Html::encode(\Yii::$app->params['frontendBaseUrl'] . $book->cover_image) ?>" alt="" style="max-height:120px"></p>
    <?php endif; ?>
    <?= $this->render('_form', ['model' => $model, 'presetAuthors' => $presetAuthors]) ?>
</div>
