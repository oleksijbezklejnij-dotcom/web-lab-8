<?php
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__ . '/../lib/app.php';
prepareData();
db();
echo "Придумайте пароль адміністратора (від 8 символів): ";
$password = trim((string)fgets(STDIN));
if (strlen($password) < 8) exit("Пароль закороткий. Запустіть налаштування ще раз.\n");
if (file_put_contents(home() . '/admin.hash', password_hash($password, PASSWORD_DEFAULT), LOCK_EX) === false) exit("Помилка запису.\n");
if (!is_file(home() . '/api.key')) file_put_contents(home() . '/api.key', bin2hex(random_bytes(32)), LOCK_EX);
echo "Готово. Логін — admin.\n";
