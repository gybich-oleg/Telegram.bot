<?php

require_once __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Yaml\Yaml;
use Src\TelegramNotifier;
use Src\Watcher; // не використовуйте

// 1️Читаємо конфіг
$config = Yaml::parseFile(__DIR__ . '/config/watcher.yml');

// 2️Ініціалізуємо Telegram
$telegram = new TelegramNotifier(
    $config['telegram']['bot_token'],
    $config['telegram']['chat_id']
);

// ВІДПРАВКА ТЕСТОВОГО ПОВІДОМЛЕННЯ
$message = "🤖 **Тест Telegram API:** Повідомлення відправлено, конфігурація працює.";
$telegram->sendMessage($message);

// // 3 Ініціалізуємо Watcher (ЗАКОМЕНТОВАНА СЕКЦІЯ)
 $watcher = new Watcher(
     $config['websocket']['url'],
     $config['websocket']['subscribe_channel'],
     $telegram
 );

 // 4️Запускаємо (ЗАКОМЕНТОВАНА СЕКЦІЯ)
 $watcher->run();

echo "Тест Telegram завершено. Перевірте чат.\n";