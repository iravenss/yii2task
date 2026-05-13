<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\helpers\RussianPlural;
use common\models\Author;
use common\repositories\AuthorSubscriptionRepository;
use common\repositories\BookRepository;
use common\services\book\BookCreateService;
use common\services\book\BookDeleteService;
use common\services\book\BookUpdateService;
use DomainException;
use frontend\models\BookForm;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

final class BookController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['index', 'view'], 'roles' => ['?', '@']],
                    ['allow' => true, 'actions' => ['create', 'update', 'delete', 'author-suggest'], 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'author-suggest' => ['GET'],
                ],
            ],
        ];
    }

    private function saveCover(?UploadedFile $file): ?string
    {
        if ($file === null || $file->error !== UPLOAD_ERR_OK) {
            return null;
        }
        $dir = Yii::getAlias('@uploads/covers');
        FileHelper::createDirectory($dir);
        $base = Yii::$app->security->generateRandomString(20);
        $ext = $file->extension;
        $filename = $base . ($ext !== '' ? '.' . $ext : '');
        $full = $dir . DIRECTORY_SEPARATOR . $filename;
        if (!$file->saveAs($full)) {
            return null;
        }

        return '/uploads/covers/' . $filename;
    }

    /**
     * @return Author[]
     */
    private function loadPresetAuthors(BookForm $model): array
    {
        if ($model->authorIds === []) {
            return [];
        }

        return Author::find()
            ->where(['id' => $model->authorIds])
            ->orderBy(['full_name' => SORT_ASC])
            ->all();
    }

    private function bookCreatedSuccessMessage(int $subscriberCount): string
    {
        $parts = ['Книга создана.'];
        if ($subscriberCount > 0) {
            $parts[] = sprintf(
                'Оповещения добавлены в очередь для %d %s.',
                $subscriberCount,
                RussianPlural::subscribersWord($subscriberCount)
            );
        }

        return implode(' ', $parts);
    }

    public function actionIndex(): string
    {
        $provider = new ActiveDataProvider([
            'query' => Yii::$container->get(BookRepository::class)->queryCatalog(),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $provider]);
    }

    /**
     * @return array<int, array{id: int, text: string}>
     */
    public function actionAuthorSuggest(string $q = ''): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $q = trim($q);
        $query = Author::find()->orderBy(['full_name' => SORT_ASC])->limit(30);
        if ($q !== '') {
            $query->andWhere(['like', 'full_name', $q]);
        }
        $rows = $query->all();

        return array_map(
            static fn (Author $a): array => ['id' => (int) $a->id, 'text' => $a->full_name],
            $rows
        );
    }

    public function actionView(int $id): string
    {
        $book = Yii::$container->get(BookRepository::class)->findByIdWithAuthors($id);
        if ($book === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        return $this->render('view', ['model' => $book]);
    }

    public function actionCreate(): Response|string
    {
        $model = new BookForm();

        if ($model->load(Yii::$app->request->post())) {
            $model->coverFile = UploadedFile::getInstance($model, 'coverFile');
            if ($model->validate()) {
                $path = $this->saveCover($model->coverFile);
                if ($model->coverFile !== null && $model->coverFile->error === UPLOAD_ERR_OK && $path === null) {
                    Yii::$app->session->setFlash('error', 'Ошибка загрузки обложки.');
                } else {
                    try {
                        $input = $model->toCreateInput($path);
                        $subs = Yii::$container->get(AuthorSubscriptionRepository::class)
                            ->countDistinctPhonesForAuthorIds($input->authorIds);
                        Yii::$container->get(BookCreateService::class)->execute($input);
                        Yii::$app->session->setFlash('success', $this->bookCreatedSuccessMessage($subs));

                        return $this->redirect(['index']);
                    } catch (DomainException $e) {
                        Yii::$app->session->setFlash('error', $e->getMessage());
                    }
                }
            }
        }

        $presetAuthors = $this->loadPresetAuthors($model);

        return $this->render('create', ['model' => $model, 'presetAuthors' => $presetAuthors]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $repo = Yii::$container->get(BookRepository::class);
        $book = $repo->findByIdWithAuthors($id);
        if ($book === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }

        $model = new BookForm();
        $model->title = $book->title;
        $model->publication_year = $book->publication_year;
        $model->description = $book->description;
        $model->isbn = $book->isbn;
        $model->authorIds = array_map('intval', array_column($book->authors, 'id'));

        if ($model->load(Yii::$app->request->post())) {
            $model->coverFile = UploadedFile::getInstance($model, 'coverFile');
            if ($model->validate()) {
                $path = $this->saveCover($model->coverFile);
                $replace = $model->coverFile !== null && $model->coverFile->error === UPLOAD_ERR_OK;
                if ($replace && $path === null) {
                    Yii::$app->session->setFlash('error', 'Ошибка загрузки обложки.');
                } else {
                    try {
                        Yii::$container->get(BookUpdateService::class)->execute(
                            $id,
                            $model->toUpdateInput($path, $replace && $path !== null)
                        );
                        Yii::$app->session->setFlash('success', 'Книга обновлена.');

                        return $this->redirect(['view', 'id' => $id]);
                    } catch (DomainException $e) {
                        Yii::$app->session->setFlash('error', $e->getMessage());
                    }
                }
            }
        }

        $presetAuthors = $this->loadPresetAuthors($model);

        return $this->render('update', ['model' => $model, 'presetAuthors' => $presetAuthors, 'book' => $book]);
    }

    public function actionDelete(int $id): Response
    {
        try {
            Yii::$container->get(BookDeleteService::class)->execute($id);
            Yii::$app->session->setFlash('success', 'Книга удалена.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['index']);
    }
}
