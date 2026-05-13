<?php

declare(strict_types=1);

namespace frontend\tests\unit\models;

use Codeception\Test\Unit;
use frontend\models\BookForm;

/**
 * Модель формы книги: coverFile не должен подставляться из POST-строки (тип ?UploadedFile).
 */
final class BookFormTest extends Unit
{
    public function testCoverFileIsNotMassAssignedFromString(): void
    {
        $model = new BookForm();
        $model->load(
            [
                'title' => 'Книга',
                'publication_year' => 2024,
                'authorIds' => [1, 2],
                'coverFile' => '',
            ],
            ''
        );

        $this->assertNull($model->coverFile);
    }

    public function testLoadSetsTextAndAuthorIds(): void
    {
        $model = new BookForm();
        $ok = $model->load(
            [
                'title' => 'Название',
                'publication_year' => 2023,
                'description' => 'Текст',
                'isbn' => '978-0-123',
                'authorIds' => [5],
            ],
            ''
        );

        $this->assertTrue($ok);
        $this->assertSame('Название', $model->title);
        $this->assertSame(2023, $model->publication_year);
        $this->assertSame('Текст', $model->description);
        $this->assertSame('978-0-123', $model->isbn);
        $this->assertSame([5], $model->authorIds);
    }
}
