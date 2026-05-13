<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\services\report\TopAuthorsByYearReportService;
use DomainException;
use frontend\models\ReportYearForm;
use Yii;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\web\Controller;

final class ReportController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['?', '@']],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $model = new ReportYearForm();
        $req = Yii::$app->request;

        if (!$model->load($req->get(), 'ReportYearForm')) {
            $flatYear = $req->get('year');
            if ($flatYear !== null && $flatYear !== '') {
                $model->year = (int) $flatYear;
            }
        }

        if ($model->year === null) {
            $maxYear = (new Query())->from('{{%book}}')->max('[[publication_year]]');
            $model->year = $maxYear !== null ? (int) $maxYear : (int) date('Y');
        }

        $rows = [];
        if ($model->validate()) {
            try {
                $rows = Yii::$container->get(TopAuthorsByYearReportService::class)->execute($model->toQuery());
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('index', [
            'model' => $model,
            'rows' => $rows,
        ]);
    }
}
