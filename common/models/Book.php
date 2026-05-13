<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $title
 * @property int $publication_year
 * @property string|null $description
 * @property string|null $isbn
 * @property string|null $cover_image
 *
 * @property-read Author[] $authors
 */
class Book extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%book}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'publication_year'], 'required'],
            [['title'], 'string', 'max' => 512],
            [['publication_year'], 'integer', 'min' => 1000, 'max' => 2100],
            [['description'], 'string'],
            [['isbn'], 'string', 'max' => 32],
            [['isbn'], 'unique', 'skipOnEmpty' => true],
            [['cover_image'], 'string', 'max' => 1024],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Название',
            'publication_year' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_image' => 'Обложка',
        ];
    }

    public function getBookAuthors(): ActiveQuery
    {
        return $this->hasMany(BookAuthor::class, ['book_id' => 'id']);
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }
}
