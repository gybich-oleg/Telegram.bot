<?php

namespace Src;

use GuzzleHttp\Client;

class TelegramNotifier
{
    private string $botToken;
    private string $chatId;
    private Client $client;

    public function __construct(string $botToken, string $chatId)
    {
        $this->botToken = $botToken;
        $this->chatId = $chatId;
        $this->client = new Client(['base_uri' => "https://api.telegram.org/bot{$botToken}/"]);
    }

    public function sendMessage(string $message): void
    {
        try {
            $this->client->post('sendMessage', [
                'json' => [
                    'chat_id' => $this->chatId,
                    'text' => $message,
                    'parse_mode' => 'Markdown'
                ]
            ]);
            echo "Повідомлення надіслано: {$message}\n";
        } catch (\Exception $e) {
            echo "Помилка Telegram: " . $e->getMessage() . "\n";
        }
    }
}
