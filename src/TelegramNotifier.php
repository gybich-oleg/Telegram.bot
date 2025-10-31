<?php

namespace Src;

use Exception;

class TelegramNotifier
{
    private string $botToken;
    private string $chatId;

    public function __construct(string $botToken, string $chatId)
    {
        $this->botToken = $botToken;
        $this->chatId = $chatId;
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

            echo "Повідомлення надіслано: {$message}\n";
        } catch (Exception $e) {
            echo "Помилка Telegram: " . $e->getMessage() . "\n";
        }
    }
}
