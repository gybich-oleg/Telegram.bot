<?php

require_once __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Yaml\Yaml;
use Src\TelegramNotifier;
use Src\Watcher;

$config = Yaml::parseFile(__DIR__ . '/config/watcher.yml');

$telegram = new TelegramNotifier(
    $config['telegram']['bot_token'],
    $config['telegram']['chat_id']
);

$telegram->sendMessage("Бот запущено. Очікування подій Wildcore");

$watcher = new Watcher(
    $config['websocket']['url'],
    $telegram
);

$watcher->run();
