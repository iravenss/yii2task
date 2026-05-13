<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;

class HomeCest
{
    public function checkOpen(FunctionalTester $I)
    {
        $I->amOnRoute('site/index');
        $I->see('Каталог книг', 'h1');
        $I->seeLink('Книги');
        $I->click('Книги');
        $I->see('Книги', 'h1');
    }
}
