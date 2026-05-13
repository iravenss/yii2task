<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Подписка гостя на уведомления о новых книгах автора.
 *
 * @property int $id
 * @property int $author_id
 * @property string $phone
 * @property string $created_at
 *
 * @property-read Author $author
 */
class AuthorSubscription extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%author_subscription}}';
    }

    public function rules(): array
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['author_id'], 'integer'],
            [['phone'], 'string', 'max' => 32],
            [['phone'], 'match', 'pattern' => '/^\+?[0-9\s\-]{7,32}$/u'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'phone' => 'Телефон',
        ];
    }

    public function getAuthor(): ActiveQuery
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }
}
