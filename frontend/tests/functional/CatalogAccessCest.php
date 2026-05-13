<?php

declare(strict_types=1);

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;

/**
 * Публичный каталог: гости видят списки, но не CRUD.
 */
final class CatalogAccessCest
{
    public function guestSeesBooksList(FunctionalTester $I): void
    {
        $I->amOnRoute('book/index');
        $I->seeResponseCodeIs(200);
        $I->see('Книги', 'h1');
    }

    public function guestIsRedirectedToLoginWhenOpeningBookCreate(FunctionalTester $I): void
    {
        $I->amOnRoute('book/create');
        $I->seeResponseCodeIs(200);
        $I->see('Login', 'h1');
    }
}
