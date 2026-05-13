<?php

use frontend\models\BookForm;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use yii\web\View;

/** @var yii\web\View $this */
/** @var BookForm $model */
/** @var common\models\Author[] $presetAuthors */

$presetOptions = [];
foreach ($presetAuthors as $a) {
    $presetOptions[(string) $a->id] = $a->full_name;
}

$suggestUrl = Url::to(['book/author-suggest']);

$this->registerCssFile(
    'https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css',
    ['crossorigin' => 'anonymous']
);
$this->registerJsFile(
    'https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js',
    ['position' => View::POS_END, 'crossorigin' => 'anonymous']
);

$tsInit = <<<JS
(function () {
    var el = document.getElementById('bookform-authorids');
    if (!el || el.dataset.tsReady === '1') { return; }
    el.dataset.tsReady = '1';
    var suggestUrl = el.getAttribute('data-suggest-url');
    new TomSelect(el, {
        plugins: ['remove_button'],
        valueField: 'id',
        labelField: 'text',
        searchField: ['text'],
        create: false,
        maxItems: null,
        persist: false,
        openOnFocus: true,
        load: function (query, callback) {
            var sep = suggestUrl.indexOf('?') >= 0 ? '&' : '?';
            fetch(suggestUrl + sep + 'q=' + encodeURIComponent(query || ''))
                .then(function (r) { return r.json(); })
                .then(function (json) { callback(Array.isArray(json) ? json : []); })
                .catch(function () { callback(); });
        }
    });
})();
JS;
$this->registerJs($tsInit, View::POS_END);
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'publication_year')->input('number') ?>
<?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
<?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

<div class="mb-3 field-bookform-authorids">
    <?= Html::activeLabel($model, 'authorIds', ['class' => 'form-label']) ?>
    <?= Html::activeDropDownList(
        $model,
        'authorIds',
        $presetOptions,
        [
            'id' => 'bookform-authorids',
            'multiple' => true,
            'class' => 'form-select' . ($model->hasErrors('authorIds') ? ' is-invalid' : ''),
            'data-suggest-url' => $suggestUrl,
        ]
    ) ?>
    <div class="form-text">Введите часть ФИО — появятся подсказки. Можно выбрать несколько авторов.</div>
    <?= Html::error($model, 'authorIds', ['class' => 'invalid-feedback d-block']) ?>
</div>

<?= $form->field($model, 'coverFile')->fileInput() ?>

<div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
