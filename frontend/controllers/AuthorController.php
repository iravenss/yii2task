<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Author;
use common\repositories\AuthorRepository;
use common\services\author\AuthorCreateService;
use common\services\author\AuthorDeleteService;
use common\services\author\AuthorUpdateService;
use common\services\subscription\SubscribeToAuthorService;
use DomainException;
use frontend\models\AuthorForm;
use frontend\models\AuthorSubscribeForm;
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
                    ['allow' => true, 'actions' => ['index', 'view'], 'roles' => ['?', '@']],
                    ['allow' => true, 'actions' => ['subscribe'], 'roles' => ['?', '@']],
                    ['allow' => true, 'actions' => ['create', 'update', 'delete'], 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'subscribe' => ['POST'],
                    'delete' => ['POST'],
                ],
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
        $subscribeModel = new AuthorSubscribeForm();

        return $this->render('view', [
            'model' => $author,
            'subscribeModel' => $subscribeModel,
        ]);
    }

    public function actionSubscribe(int $id): Response
    {
        $author = Yii::$container->get(AuthorRepository::class)->findById($id);
        if ($author === null) {
            throw new NotFoundHttpException('Автор не найден.');
        }

        $form = new AuthorSubscribeForm();
        if ($form->load(Yii::$app->request->post()) && $form->validate()) {
            try {
                Yii::$container->get(SubscribeToAuthorService::class)->execute($form->toInput($id));
                Yii::$app->session->setFlash('success', 'Подписка оформлена. При появлении новых книг вы получите SMS.');
            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        } else {
            Yii::$app->session->setFlash('error', 'Проверьте номер телефона.');
        }

        return $this->redirect(['view', 'id' => $id]);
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
