<?php

declare(strict_types=1);

namespace frontend\tests\functional;

use common\components\sms\SmsPilotClient;
use common\fixtures\UserFixture;
use common\models\Author;
use frontend\tests\_support\RecordingSmsPilotClient;
use frontend\tests\FunctionalTester;
use Yii;

/**
 * Подписка на автора → новая книга с этим автором → вызов SMS (проверка через RecordingSmsPilotClient).
 */
final class SubscribeAndSmsOnNewBookCest
{
    private int $authorId = 0;

    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function _before(FunctionalTester $I): void
    {
        RecordingSmsPilotClient::reset();
        Yii::$container->set(SmsPilotClient::class, RecordingSmsPilotClient::class);

        $author = new Author();
        $author->full_name = 'Автор SMS-тест ' . bin2hex(random_bytes(4));
        if (!$author->save(false)) {
            throw new \RuntimeException('Не удалось создать автора для теста.');
        }
        $this->authorId = (int) $author->id;
    }

    public function subscriptionTriggersSmsWhenBookCreatedWithAuthor(FunctionalTester $I): void
    {
        $phone = '+7 900 555-12-34';
        $I->amOnRoute('author/view', ['id' => $this->authorId]);
        $I->submitForm('form', ['AuthorSubscribeForm[phone]' => $phone]);
        $I->see('Подписка оформлена');

        $I->amOnRoute('site/login');
        $I->submitForm('#login-form', [
            'LoginForm[username]' => 'erau',
            'LoginForm[password]' => 'password_0',
        ]);
        $I->see('Выход (erau)', 'form button[type=submit]');

        $bookTitle = 'Книга SMS ' . bin2hex(random_bytes(3));
        $I->amOnRoute('book/create');
        $I->submitForm('//form[.//input[@name="BookForm[title]"]]', [
            'BookForm[title]' => $bookTitle,
            'BookForm[publication_year]' => '2026',
            'BookForm[authorIds][]' => (string) $this->authorId,
        ]);
        $I->see('Книга создана');

        $I->assertGreaterThanOrEqual(1, count(RecordingSmsPilotClient::$sentBatches), 'Ожидается вызов отправки SMS.');
        $last = RecordingSmsPilotClient::$sentBatches[array_key_last(RecordingSmsPilotClient::$sentBatches)];
        $I->assertStringContainsString($bookTitle, $last['text']);
        $I->assertStringContainsString('2026', $last['text']);
        $normalizedPhone = preg_replace('/\s+/u', '', $phone) ?? '';
        $I->assertContains(
            $normalizedPhone,
            $last['phones'],
            'Номер из подписки должен попасть в рассылку.'
        );
    }
}
