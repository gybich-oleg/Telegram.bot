# Wildcore PonBoxDown Notifier

PHP-скрипт, який слухає WebSocket системи Wildcore та надсилає повідомлення у Telegram при події `pon_box_down`.

---

## ⚙️ Вимоги
- PHP 8.2+ або Docker
- Composer
- Токен Telegram-бота
- Chat ID (канал або користувач)

---

## 🔧 Конфігурація
Створи файл `config.yaml`:

```yaml
websocket_url: "wss://wildcore.example.com/ws"
telegram_token: "YOUR_TELEGRAM_BOT_TOKEN"
telegram_chat_id: "YOUR_TELEGRAM_CHAT_ID"
# Команда, яка буде виконуватись при запуску контейнера
CMD ["php", "index.php"]
