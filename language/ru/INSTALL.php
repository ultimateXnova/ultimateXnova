<?php

/**
 *  ultimateXnova
 *
 * Texts of the setup.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

$LNG['ins_title'] = 'Установка';
$LNG['ins_language'] = 'Язык';
$LNG['ins_step_start'] = 'Начало';
$LNG['ins_step_server'] = 'Сервер';
$LNG['ins_step_database'] = 'База данных';
$LNG['ins_step_features'] = 'Функции';
$LNG['ins_step_admin'] = 'Администратор';
$LNG['ins_step_done'] = 'Готово';
$LNG['ins_step_of'] = 'Шаг %1$d из %2$d';
$LNG['ins_left'] = 'осталось: %d';
$LNG['ins_left_last'] = 'последний';
$LNG['ins_next'] = 'Далее';
$LNG['ins_back'] = 'Назад';
$LNG['ins_retry'] = 'Проверить снова';
$LNG['ins_welcome'] = 'Добро пожаловать';
$LNG['ins_version'] = 'Версия %s';
$LNG['ins_begin'] = 'Начать установку';
$LNG['ins_licence'] = 'Свободное ПО под лицензией %s';
$LNG['ins_server_ok'] = 'Всё готово';
$LNG['ins_server_bad'] = 'Исправь пункты, отмеченные красным.';
$LNG['ins_min'] = 'не ниже %s';
$LNG['ins_missing'] = 'отсутствует';
$LNG['ins_missing_optional'] = 'отсутствует, но необязательно';
$LNG['ins_writable'] = 'доступна запись';
$LNG['ins_not_writable'] = 'нет доступа на запись';
$LNG['ins_ext_pdo_mysql'] = 'База данных';
$LNG['ins_ext_mbstring'] = 'Специальные символы';
$LNG['ins_ext_gd'] = 'Изображения';
$LNG['ins_ext_curl'] = 'Внешние сервисы';
$LNG['ins_ext_openssl'] = 'Шифрование';
$LNG['ins_db_host'] = 'Сервер';
$LNG['ins_db_port'] = 'Порт';
$LNG['ins_db_user'] = 'Пользователь';
$LNG['ins_db_password'] = 'Пароль';
$LNG['ins_db_name'] = 'Имя базы данных';
$LNG['ins_db_prefix'] = 'Префикс таблиц';
$LNG['ins_db_go'] = 'Создать таблицы';
$LNG['ins_busy'] = 'Секунду…';
$LNG['ins_show'] = 'Показать пароль';
$LNG['ins_err_fields'] = 'Заполни все поля.';
$LNG['ins_err_prefix'] = 'Префикс может содержать только буквы, цифры и _ и должен начинаться с буквы.';
$LNG['ins_err_connect'] = 'Нет соединения с базой данных';
$LNG['ins_err_used'] = 'В этой базе уже есть таблицы с таким префиксом.';
$LNG['ins_err_config'] = 'Не удаётся записать includes/config.php.';
$LNG['ins_err_tables'] = 'Не удалось создать таблицы';
$LNG['ins_err_name'] = 'Имя пользователя: от 3 до 20 символов, без специальных знаков.';
$LNG['ins_err_mail'] = 'Введи действительный адрес эл. почты.';
$LNG['ins_base'] = 'В базовой версии';
$LNG['ins_base_build'] = 'Постройки, исследования, верфь и оборона';
$LNG['ins_base_fleet'] = 'Флоты, бои и экспедиции';
$LNG['ins_base_galaxy'] = 'Галактика, колонии и луны';
$LNG['ins_base_alliance'] = 'Альянсы и друзья';
$LNG['ins_base_command'] = 'Командный центр';
$LNG['ins_base_simulator'] = 'Симулятор боя';
$LNG['ins_base_trade'] = 'Торговец и офицеры';
$LNG['ins_base_multiverse'] = 'Несколько вселенных с одним аккаунтом';
$LNG['ins_base_mobile'] = 'Мобильный вид и push-уведомления';
$LNG['ins_base_login'] = 'Вход с двухфакторным кодом';
$LNG['ins_base_admin'] = 'Админ-центр со статистикой и резервными копиями';
$LNG['ins_base_languages'] = '12 языков';
$LNG['ins_premium'] = 'Премиум-модули';
$LNG['ins_premium_there'] = 'установлен';
$LNG['ins_premium_more'] = 'Подробнее на ultimatexnova.de';
$LNG['ins_admin_name'] = 'Имя пользователя';
$LNG['ins_admin_mail'] = 'Эл. почта';
$LNG['ins_admin_go'] = 'Создать аккаунт';
$LNG['ins_done_head'] = 'Твоя вселенная готова';
$LNG['ins_done_admin'] = 'Админ-центр';
$LNG['ins_done_game'] = 'К игре';
$LNG['ins_key_gone'] = 'Установщик теперь заблокирован.';
$LNG['ins_key_left'] = 'Теперь удали файл %s.';
$LNG['ins_locked'] = 'Установщик заблокирован';
$LNG['ins_locked_other'] = 'Сейчас он открыт в другом браузере. Удали этот файл и создай его снова пустым:';
$LNG['ins_err_admin'] = 'Не удалось создать аккаунт';
$LNG['ins_err_login'] = 'Неверное имя или пароль, либо это не администратор.';
$LNG['ins_locked_how'] = 'Создай этот пустой файл, чтобы открыть его:';
$LNG['ins_update'] = 'Обновление базы данных';
$LNG['ins_update_none'] = 'База данных актуальна';
$LNG['ins_update_done'] = 'База данных обновлена';
$LNG['ins_update_backup'] = 'Сначала создаётся резервная копия.';
$LNG['ins_update_go'] = 'Обновить сейчас';
$LNG['ins_update_skipped'] = 'Пропущено команд: %d, подробности в includes/error.log.';
$LNG['ins_update_failed'] = 'Обновление не удалось';
$LNG['ins_announcement'] = 'Добро пожаловать в ultimateXnova v';
$LNG['ins_closed'] = 'Игра сейчас закрыта';
$LNG['ins_mod_views3d'] = '3D-виды';
$LNG['ins_mod_immersive'] = 'Режим погружения';
$LNG['ins_mod_achievements'] = 'Уровни и достижения';
$LNG['ins_mod_chat'] = 'Чат';
$LNG['ins_mod_discord'] = 'Интеграция с Discord';
$LNG['ins_mod_bots'] = 'Боты';
$LNG['ins_mod_items'] = 'Предметы и бустеры';
$LNG['ins_mod_coupons'] = 'Купоны';
$LNG['ins_mod_newsletter'] = 'Рассылка';
$LNG['ins_mod_oauth'] = 'Вход через соцсети';
$LNG['ins_mod_stealth'] = 'Скрытый режим';
$LNG['ins_mod_races'] = 'Народы';
$LNG['ins_mod_pirates'] = 'Пираты';
$LNG['ins_mod_traders'] = 'Странствующие торговцы';
$LNG['ins_mod_events'] = 'События';
