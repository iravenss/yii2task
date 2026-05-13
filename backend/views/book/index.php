<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p><?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => SerialColumn::class],
            'title:text:Название',
            'publication_year:integer:Год',
            [
                'label' => 'Авторы',
                'format' => 'raw',
                'value' => static function (\common\models\Book $model): string {
                    $names = [];
                    foreach ($model->authors as $a) {
                        $names[] = \yii\bootstrap5\Html::encode($a->full_name);
                    }
                    return implode(', ', $names);
                },
            ],
            'isbn:text:ISBN',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
            ],
        ],
    ]) ?>
</div>
