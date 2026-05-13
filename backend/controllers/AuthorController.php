<?php

declare(strict_types=1);

namespace backend\controllers;

use backend\models\AuthorForm;
use common\models\Author;
use common\repositories\AuthorRepository;
use common\services\author\AuthorCreateService;
use common\services\author\AuthorDeleteService;
use common\services\author\AuthorUpdateService;
use DomainException;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class AuthorController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $provider = new ActiveDataProvider([
            'query' => Yii::$container->get(AuthorRepository::class)->queryAll(),
            'pagination' => ['pageSize' => 50],
        ]);

        return $this->render('index', ['dataProvider' => $provider]);
    }

    public function actionView(int $id): string
    {
        $author = Author::find()->where(['id' => $id])->with('books')->one();
        if ($author === null) {
            throw new NotFoundHttpException('Автор не найден.');
        }

        return $this->render('view', ['model' => $author]);
    }

    public function actionCreate(): Response|string
    {
        $model = new AuthorForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                Yii::$container->get(AuthorCreateService::class)->execute($model->toCreateInput());
                Yii::$app->session->setFlash('success', 'Автор создан.');
                return $this->redirect(['index']);
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $author = Yii::$container->get(AuthorRepository::class)->findById($id);
        if ($author === null) {
            throw new NotFoundHttpException('Автор не найден.');
        }

        $model = new AuthorForm();
        $model->full_name = $author->full_name;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                Yii::$container->get(AuthorUpdateService::class)->execute($id, $model->toUpdateInput());
                Yii::$app->session->setFlash('success', 'Автор обновлён.');
                return $this->redirect(['view', 'id' => $id]);
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('update', ['model' => $model, 'author' => $author]);
    }

    public function actionDelete(int $id): Response
    {
        try {
            Yii::$container->get(AuthorDeleteService::class)->execute($id);
            Yii::$app->session->setFlash('success', 'Автор удалён.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }
}
