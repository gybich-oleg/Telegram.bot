<?php

namespace Src;
use WebSocket\Client;
use Exception;
use Monolog\Logger;

class Watcher
{
    private string $url;
    private TelegramNotifier $telegram;
    private Logger $logger;

    public function __construct(string $url, TelegramNotifier $telegram, Logger $logger)
    {
        $this->url = $url;
        $this->telegram = $telegram;
        $this->logger = $logger;
    }
    public function run(): void
    {
        $this->telegram->sendMessage("Підключення до WebSocket");
        while (true) {
            try {
                $client = new Client($this->url, [
                    'timeout' => 60,
                    'context' => stream_context_create([
                        'ssl' => [
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                        ]
                    ])
                ]);
                $this->telegram->sendMessage("Підключено до {$this->url}");
                $this->logger->info("Підключено до {$this->url}");
                $lastPing = time();
                while (true) {
                    if (time() - $lastPing >= 30) {
                        $client->send(json_encode(['action' => 'ping']));
                        $lastPing = time();
                        $this->logger->info("Ping sent");
                    }
                    $message = $client->receive();
                    if (!$message) {
                        continue;
                    }
                    $data = json_decode($message, true);
                    if (!isset($data['event'])) {
                        continue;
                    }
                    $event = $data['event'];
                    $time = date('Y-m-d H:i:s');
                    $interestingEvents = [
                        'event:poller:started', // Кінець перевірки
                        'event:poller:finished', // Провайдер упав
                        'event:provider:failed', // Провайдер відновився
                        'event:provider:ok', // Провайдео ок
                        'event:pon_box_down' // PON-box упав
                    ];
                    if (in_array($event, $interestingEvents)) {
                        $this->telegram->sendMessage("Подія: {$event}\n {$time}");
                        $this->logger->info("Подія: {$event} о {$time}");
                    }
                }
            } catch (Exception $e) {
                $this->telegram->sendMessage("Помилка WebSocket: " . $e->getMessage());
                $this->logger->error("Помилка WebSocket: " . $e->getMessage());
                sleep(5);
            }
        }
    }
}
