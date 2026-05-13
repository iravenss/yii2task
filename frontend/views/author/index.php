<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">
    <h1 class="d-inline-block me-3"><?= Html::encode($this->title) ?></h1>
    <?php if (!Yii::$app->user->isGuest): ?>
        <?= Html::a('Добавить автора', ['create'], ['class' => 'btn btn-primary btn-sm align-middle']) ?>
    <?php endif; ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => SerialColumn::class],
            'full_name:text:ФИО',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => static fn (): bool => !Yii::$app->user->isGuest,
                    'delete' => static fn (): bool => !Yii::$app->user->isGuest,
                ],
            ],
        ],
    ]) ?>
</div>
