<?php

declare(strict_types=1);

namespace frontend\tests\functional;

use common\fixtures\UserFixture;
use common\models\User;
use frontend\tests\FunctionalTester;

/**
 * Редактор = вошедший пользователь: доступ к форме создания книги.
 */
final class CatalogEditorCest
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function loggedUserSeesNewBookForm(FunctionalTester $I): void
    {
        $user = User::findByUsername('erau');
        $I->assertNotNull($user);

        $I->amLoggedInAs($user);
        $I->amOnRoute('book/create');
        $I->seeResponseCodeIs(200);
        $I->see('Новая книга', 'h1');
        $I->see('Название');
    }
}
