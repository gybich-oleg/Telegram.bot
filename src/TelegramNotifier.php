<?php

namespace Src;

use Exception;
use Monolog\Logger;

class TelegramNotifier
{
    private string $botToken;
    private string $chatId;
    private Logger $logger;
    public function __construct(string $botToken, string $chatId, Logger $logger)
    {
        $this->botToken = $botToken;
        $this->chatId = $chatId;
        $this->logger = $logger;
    }
    public function sendMessage(string $message): void
    {
        $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
        $data = [
            'chat_id' => $this->chatId,
            'text' => $message,
            'parse_mode' => 'Markdown'
        ];
        $options = [
            'http' => [
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
                'timeout' => 10,
            ],
        ];
        try {
            $context = stream_context_create($options);
            $result = file_get_contents($url, false, $context);
            if ($result === false) {
                throw new Exception("Помилка надсилання повідомлення");
            }
            $this->logger->info("Повідомлення надіслано: {$message}");
        } catch (Exception $e) {
            $this->logger->error("Помилка Telegram: " . $e->getMessage());
        }
    }
}
