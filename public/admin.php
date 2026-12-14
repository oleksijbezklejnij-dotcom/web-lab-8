<?php
require_once __DIR__ . '/../lib/app.php';
require_once __DIR__ . '/../lib/view.php';
sessionOpen();
header('Cache-Control: no-store');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf();
    $action = field($_POST, 'action');
    if ($action === 'login') {
        $file = home() . '/admin.hash';
        if (is_file($file) && field($_POST, 'user') === 'admin' && password_verify(field($_POST, 'password'), trim(file_get_contents($file)))) {
            session_regenerate_id(true); $_SESSION['admin'] = true;
        } else $error = 'Перевірте логін, пароль і початкове налаштування.';
    } elseif (isAdmin() && $action === 'delete') {
        removeAnswer(field($_POST, 'id'));
    } elseif ($action === 'logout') {
        $_SESSION = []; session_destroy();
    }
    if ($error === '') { header('Location: admin.php', true, 303); exit; }
}
if (isAdmin() && ($_GET['export'] ?? '') === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="answers.json"');
    echo encode(records()); exit;
}
top('Відповіді на анкету', '<a href="index.php">До анкети</a>');
if (!isAdmin()): ?>
<form class="panel" method="post"><h2>Вхід адміністратора</h2><p class="error"><?=esc($error)?></p>
<div class="grid"><div><label for="user">Логін</label><input id="user" name="user" required></div>
<div><label for="password">Пароль</label><input id="password" type="password" name="password" required></div></div>
<input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>"><div class="actions"><button name="action" value="login">Увійти</button></div></form>
<?php else: $rows = records(); ?>
<section><p>Кількість анкет — <?=count($rows)?></p><div class="actions"><a href="?export=json">Експортувати JSON</a>
<form method="post"><input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>"><button class="alt" name="action" value="logout">Вийти</button></form></div></section>
<?php answersTable($rows, true); endif; bottom();
