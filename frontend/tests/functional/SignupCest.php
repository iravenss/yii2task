<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;

/**
 * Регистрация отключена: site/signup редиректит на главную с flash.
 */
class SignupCest
{
    public function signupRedirectsToCatalogWithMessage(FunctionalTester $I)
    {
        $I->amOnRoute('site/signup');
        $I->see('Каталог книг', 'h1');
        $I->see('Регистрация не используется');
    }
}
