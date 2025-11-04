<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Src\Watcher;
use Src\TelegramNotifier;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$token = $_ENV['TG_TOKEN'] ?? 'default_token';
$chatId = $_ENV['TG_CHAT_ID'] ?? 'default_chat_id';
$wsUrl = $_ENV['WILDCORE_WS_ADDR'] ?? 'wss://demo.wildcore.tools/ws';

date_default_timezone_set('Europe/Kyiv');

$logger = new Logger('watcher');
$logger->setTimezone(new DateTimeZone('Europe/Kyiv'));
$logger->pushHandler(new StreamHandler(__DIR__ . '/logs/app.log', Logger::DEBUG));

$notifier = new TelegramNotifier($token, $chatId, $logger);

$watcher = new Watcher($wsUrl, $notifier, $logger);
$watcher->run();
