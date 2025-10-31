<?php
namespace Src;

use WebSocket\Client;
use Exception;

class Watcher
{
    private string $url;
    private TelegramNotifier $telegram;

    public function __construct(string $url, TelegramNotifier $telegram)
    {
        $this->url = $url;
        $this->telegram = $telegram;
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

                $lastPing = time();

                while (true) {
                    // ping кожні 30 секунд
                    if (time() - $lastPing >= 30) {
                        $client->send(json_encode(['action' => 'ping']));
                        $lastPing = time();
                        echo "Ping sent\n";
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
                        'event:poller:started', // Початок перевірки
                        'event:poller:finished', // Кінець перевірки
                        'event:provider:failed', // Провайдер упав
                        'event:provider:ok', // Провайдер відновився
                        'event:pon_box_down' // PON-box упав
                    ];

                    if (in_array($event, $interestingEvents)) {
                        $this->telegram->sendMessage("Подія: {$event}\n {$time}");
                    }
                }

            } catch (Exception $e) {
                $this->telegram->sendMessage("Помилка WebSocket: " . $e->getMessage());
                echo "Помилка WebSocket: " . $e->getMessage() . "\n";
                echo "Перепідключення через 5 секунд \n";
                sleep(5);
            }
        }
    }
}
