<?php

return [
    'adminEmail' => 'admin@example.com',
    'supportEmail' => 'support@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,
    /** API-2: см. https://smspilot.ru/apikey.php?tab=api2 — тестовый ключ без реальной доставки. */
    'smspilot.apiKey' => getenv('SMSPILOT_API_KEY') ?: \common\components\sms\SmsPilotClient::DEFAULT_TEST_API_KEY,
    'smspilot.apiUrl' => getenv('SMSPILOT_API_URL') ?: 'https://smspilot.ru/api2.php',
    /** 1 — параметр test=1 (без операторов); для боевого ключа задайте 0. */
    'smspilot.testMode' => (int) (getenv('SMSPILOT_TEST_MODE') ?: 0) === 1,
    'frontendBaseUrl' => getenv('FRONTEND_BASE_URL') ?: 'http://localhost:8080',
];
