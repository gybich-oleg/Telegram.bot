# Wildcore PonBoxDown Notifier

Простий PHP-скрипт для моніторингу WebSocket системи Wildcore.  
Надсилає повідомлення у Telegram при події `pon_box_down` або інших важливих подіях мережі.

---

##Що робить скрипт

1. Підключається до WebSocket Wildcore
2. Слухає події у реальному часі
3. Відправляє у Telegram повідомлення, якщо:
    - упав провайдер (`event:provider:failed`)
    - провайдер відновився (`event:provider:ok`)
    - почалась або закінчилась перевірка (`event:poller:started`, `event:poller:finished`)
    - впав PON-бокс (`event:pon_box_down`)

---

## Вимоги

- PHP **8.2+**
- **Composer**
- Активний Telegram бот і chat_id
- (опціонально) Docker

---

## Установка

```bash
git clone https://github.com/gybich-oleg/Telegram.bot.git
cd Telegram.bot
composer install

## Запуск php index.php

## Через Docker docker compose up -d