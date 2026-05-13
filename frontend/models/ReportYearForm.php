<?php

declare(strict_types=1);

namespace frontend\models;

use common\dto\report\TopAuthorsYearQuery;
use yii\base\Model;

final class ReportYearForm extends Model
{
    public ?int $year = null;

    public function rules(): array
    {
        return [
            [['year'], 'required'],
            [['year'], 'integer', 'min' => 1000, 'max' => 2100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'year' => 'Год',
        ];
    }

    public function toQuery(): TopAuthorsYearQuery
    {
        return new TopAuthorsYearQuery((int) $this->year);
    }
}
