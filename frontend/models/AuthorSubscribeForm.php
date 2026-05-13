<?php

declare(strict_types=1);

namespace frontend\models;

use common\dto\subscription\SubscribeToAuthorInput;
use yii\base\Model;

final class AuthorSubscribeForm extends Model
{
    public ?string $phone = null;

    public function rules(): array
    {
        return [
            [['phone'], 'required'],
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

    public function toInput(int $authorId): SubscribeToAuthorInput
    {
        $phone = preg_replace('/\s+/u', '', (string) $this->phone) ?? '';

        return new SubscribeToAuthorInput($authorId, $phone);
    }
}
