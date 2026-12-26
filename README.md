# mChat Fix (mirtayna)

Спутник для расширения mChat (dmzx/mchat) 2.1.x на phpBB 3.3.x.
Слушает событие dmzx.mchat.render_page_after.

## Что делает
1. Кастомная страница чата (/forum/mchat/...) и архив: выводит <meta name="robots" content="noindex, follow">.
2. Главная страница форума: не выводит тексты сообщений чата гостям и ботам (телеметрия чата остаётся в HTML только авторизованным).

## Переключатели (константы в event/main_listener.php)
- HIDE_ROWS_FOR_GUESTS — скрывать тексты сообщений от гостей (true/false)
- HIDE_ROWS_FOR_BOTS    — скрывать от ботов (true/false)
- NOINDEX_MCHAT_PAGES   — noindex на custom/archive (true/false)

## Установка
1. Скопировать папку ext/mirtayna/mchatfix в корень форума, сохранив структуру.
2. ACP → Настройка → Управление расширениями → «mChat Fix (mirtayna)» → Включить.
3. ACP → Общие → Очистить кэш (пересоберёт шаблоны, чтобы подхватился template event).
4. Проверка:
   - в исходном коде /forum/ от гостя нет блоков id="mchat-message-...";
   - на custom/archive страницах в <head> есть meta robots noindex, follow.

## Требования
phpBB >= 3.3.0, PHP >= 7.1.3, включённое расширение dmzx/mchat.
