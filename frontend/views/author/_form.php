<?php

use frontend\models\AuthorForm;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var AuthorForm $model */
?>

<?php $form = ActiveForm::begin(); ?>
<?= $form->field($model, 'full_name')->textInput(['maxlength' => true]) ?>
<div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
</div>
<?php ActiveForm::end(); ?>
