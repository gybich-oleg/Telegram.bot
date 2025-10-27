<?php
namespace Src;

use WebSocket\Client;
use Exception;

class Watcher
{
    private string $url;
    private string $channel;
    private TelegramNotifier $telegram;

    public function __construct(string $url, string $channel, TelegramNotifier $telegram)
    {
        $this->url = $url;
        $this->channel = $channel;
        $this->telegram = $telegram;
    }

    public function run(): void
    {
        echo "Підключаюсь до WebSocket...\n";

        try {
            // 1️Створюємо клієнта WebSocket
            $client = new Client($this->url, [
                'timeout' => 10
            ]);

            // 2️Відправляємо підписку на канал
            $payload = json_encode([
                'event' => 'subscribe',
                'channel' => $this->channel
            ]);
            $client->send($payload);
            echo "Підписався на канал: {$this->channel}\n";

            // 3️Слухаємо події
            while (true) {
                $message = $client->receive();

                // Декодуємо JSON, що прийшов
                $data = json_decode($message, true);

                // Якщо це не JSON або порожнє — пропускаємо
                if (!$data || !isset($data['event'])) {
                    continue;
                }

                // 4 фільтруємо по типу події
                if ($data['event'] === 'pon_box_down') {
                    $text = "⚠️ **Увага:** подія `pon_box_down`\n\n📅 Час: " . date('Y-m-d H:i:s');
                    $this->telegram->sendMessage($text);
                    echo "Подія pon_box_down — повідомлення відправлено.\n";
                }
            }

        } catch (Exception $e) {
            // 5️Якщо не вдалося підключитися — емулюємо подію
            echo "⚠️ Не вдалося підключитися до WebSocket: {$e->getMessage()}\n";
            echo "Запускаємо емуляцію події pon_box_down...\n";

            sleep(3);
            $fakeMessage = "⚠️ Емуляція події: `pon_box_down` (сервер недоступний)";
            $this->telegram->sendMessage($fakeMessage);
        }
    }
}
