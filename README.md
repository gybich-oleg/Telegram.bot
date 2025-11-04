# 🛰️ Wildcore PonBoxDown Notifier

Це PHP-додаток, який підключається до системи **Wildcore WebSocket**, відслідковує важливі події мережі та **надсилає повідомлення в Telegram** у режимі реального часу.

Також в проєкт інтегровано **веб-дешборд** (`dashboard.php`), де можна переглядати статус роботи та лог-файл безпосередньо в браузері.

---

## ⚙️ Що робить додаток

1. Підключається до **WebSocket** Wildcore.
2. Логірує всі події у файл `logs/app.log`.
3. Надсилає повідомлення у **Telegram**, якщо трапляються такі події:
    - 🟥 `event:provider:failed` — впав провайдер
    - 🟩 `event:provider:ok` — провайдер відновився
    - 🟨 `event:poller:started` / `event:poller:finished` — початок або завершення перевірки
    - 🟥 `event:pon_box_down` — впав PON-бокс

---

## 🔌 Підключення та запуск

### 🧰 Вимоги

Перед початком переконайся, що встановлено:
- **PHP 8.2+**
- **Composer**
- Активний **Telegram Bot API Token**
- Твій **Chat ID** (для отримання повідомлень)
- *(опціонально)* **Docker**, якщо хочеш запускати в контейнері

---

### ⚡️ 1. Клонування проєкту

```bash
git clone https://github.com/gybich-oleg/Telegram.bot.git
cd Telegram.bot

▶️ Запуск через консоль - php index.php

️▶️ Запуск через Docker - docker compose up -d --build
