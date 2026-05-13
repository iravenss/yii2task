<?php

declare(strict_types=1);

namespace backend\models;

use common\dto\book\BookCreateInput;
use common\dto\book\BookUpdateInput;
use yii\base\Model;
use yii\web\UploadedFile;

final class BookForm extends Model
{
    public ?string $title = null;
    public ?int $publication_year = null;
    public ?string $description = null;
    public ?string $isbn = null;

    /** @var int[] */
    public array $authorIds = [];

    public ?UploadedFile $coverFile = null;

    public function rules(): array
    {
        return [
            [['title', 'publication_year', 'authorIds'], 'required'],
            [['title'], 'string', 'max' => 512],
            [['isbn'], 'string', 'max' => 32],
            [['publication_year'], 'integer', 'min' => 1000, 'max' => 2100],
            [['description'], 'string'],
            [['authorIds'], 'each', 'rule' => ['integer']],
            [['coverFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, gif, webp', 'maxSize' => 5 * 1024 * 1024],
        ];
    }

    /**
     * {@inheritdoc}
     * Не подставляем coverFile из POST: там может быть пустая строка, а свойство типизировано как UploadedFile.
     * Файл задаётся в контроллере через UploadedFile::getInstance().
     */
    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        if (isset($scenarios[self::SCENARIO_DEFAULT])) {
            $scenarios[self::SCENARIO_DEFAULT] = array_values(array_diff(
                $scenarios[self::SCENARIO_DEFAULT],
                ['coverFile']
            ));
        }

        return $scenarios;
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Название',
            'publication_year' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'authorIds' => 'Авторы',
            'coverFile' => 'Обложка',
        ];
    }

    public function toCreateInput(?string $coverWebPath): BookCreateInput
    {
        return new BookCreateInput(
            (string) $this->title,
            (int) $this->publication_year,
            $this->description !== null && $this->description !== '' ? $this->description : null,
            $this->isbn !== null && $this->isbn !== '' ? $this->isbn : null,
            $this->authorIds,
            $coverWebPath,
        );
    }

    public function toUpdateInput(?string $coverWebPath, bool $replaceCover): BookUpdateInput
    {
        return new BookUpdateInput(
            (string) $this->title,
            (int) $this->publication_year,
            $this->description !== null && $this->description !== '' ? $this->description : null,
            $this->isbn !== null && $this->isbn !== '' ? $this->isbn : null,
            $this->authorIds,
            $coverWebPath,
            $replaceCover,
        );
    }
}
