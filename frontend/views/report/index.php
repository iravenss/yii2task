<?php

/** @var yii\web\View $this */
/** @var frontend\models\ReportYearForm $model */
/** @var array<int, array{author_id: int, full_name: string, books_count: int}> $rows */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Отчёт: топ авторов по году';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>До 10 авторов с наибольшим числом книг, вышедших в выбранном году. Страница доступна всем посетителям.</p>

    <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['index']]); ?>
    <?= $form->field($model, 'year')->input('number', ['min' => 1000, 'max' => 2100]) ?>
    <div class="form-group">
        <?= Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>

    <?php if ($model->hasErrors()): ?>
        <?= Html::errorSummary($model, ['class' => 'alert alert-danger']) ?>
    <?php endif; ?>

    <?php if ($rows !== []): ?>
        <table class="table table-striped mt-3">
            <thead>
            <tr><th>#</th><th>ФИО</th><th>Книг за год</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= Html::encode($r['full_name']) ?></td>
                    <td><?= (int) $r['books_count'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($model->validate()): ?>
        <p class="text-muted mt-3">Нет данных за этот год.</p>
    <?php endif; ?>
</div>
