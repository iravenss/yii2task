<?php

declare(strict_types=1);

namespace frontend\models;

use common\dto\author\AuthorCreateInput;
use common\dto\author\AuthorUpdateInput;
use yii\base\Model;

final class AuthorForm extends Model
{
    public ?string $full_name = null;

    public function rules(): array
    {
        return [
            [['full_name'], 'required'],
            [['full_name'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'full_name' => 'ФИО',
        ];
    }

    public function toCreateInput(): AuthorCreateInput
    {
        return new AuthorCreateInput((string) $this->full_name);
    }

    public function toUpdateInput(): AuthorUpdateInput
    {
        return new AuthorUpdateInput((string) $this->full_name);
    }
}
