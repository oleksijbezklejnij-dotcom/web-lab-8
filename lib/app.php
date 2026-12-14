<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Kyiv');
function home(): string {
    return getenv('SURVEY_DATA') ?: dirname(__DIR__) . '/storage';
}
function prepareData(): void {
    $dir = home() . '/survey';
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Не вдалося створити сховище.');
    }
}
function esc(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        prepareData();
        $pdo = new PDO('sqlite:' . home() . '/answers.sqlite', null, null,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec('PRAGMA busy_timeout=5000');
        $pdo->exec('CREATE TABLE IF NOT EXISTS answers (id TEXT PRIMARY KEY, payload TEXT NOT NULL)');
    }
    return $pdo;
}
function questions(): array {
    return [
        'topic' => ['Яку тему хочете вивчити?', ['HTML і CSS', 'JavaScript', 'PHP', 'Бази даних']],
        'format' => ['Як вам зручніше вчитися?', ['Відео', 'Текстовий конспект', 'Інтерактивні вправи']],
        'time' => ['Скільки часу триває одне заняття?', ['До 20 хв', '20–40 хв', 'Понад 40 хв']],
        'wish' => ['Яку практичну вправу запропонуєте?', []]
    ];
}
function field(array $data, string $key): string {
    return is_string($data[$key] ?? null) ? trim($data[$key]) : '';
}
function validate(array $data): array {
    $name = field($data, 'name');
    $email = field($data, 'email');
    if ($name === '' || strlen($name) > 240) throw new DomainException('Перевірте ім’я.');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        throw new DomainException('Перевірте адресу електронної пошти.');
    }
    $answers = [];
    foreach (questions() as $key => [$label, $options]) {
        $v = field($data, $key);
        if ($v === '' || strlen($v) > 2000 || ($options && !in_array($v, $options, true))) {
            throw new DomainException('Перевірте відповідь на запитання «' . $label . '».');
        }
        $answers[$label] = $v;
    }
    return ['name' => $name, 'email' => $email, 'answers' => $answers];
}
function encode(mixed $data): string {
    return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
}
function saveAnswer(array $data): array {
    $now = new DateTimeImmutable();
    $id = $now->format('Y-m-d_H-i-s') . '_' . bin2hex(random_bytes(8));
    $record = ['id' => $id, 'submitted_at' => $now->format(DATE_ATOM)] + $data;
    $json = encode($record);
    $pdo = db();
    $path = home() . '/survey/' . $id . '.json';
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO answers VALUES (?, ?)')->execute([$id, $json]);
        if (file_put_contents($path . '.tmp', $json, LOCK_EX) === false || !rename($path . '.tmp', $path)) {
            throw new RuntimeException('Помилка запису.');
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        foreach ([$path . '.tmp', $path] as $file) if (is_file($file)) unlink($file);
        throw $e;
    }
    return $record;
}
function records(): array {
    $rows = db()->query('SELECT payload FROM answers ORDER BY id DESC')->fetchAll(PDO::FETCH_COLUMN);
    return array_map(fn($j) => json_decode($j, true, 512, JSON_THROW_ON_ERROR), $rows);
}
function removeAnswer(string $id): void {
    if (!preg_match('/^\d{4}-\d\d-\d\d_\d\d-\d\d-\d\d_[a-f0-9]{16}$/D', $id)) return;
    $pdo = db();
    $path = home() . '/survey/' . $id . '.json';
    $moved = false;
    $pdo->beginTransaction();
    try {
        $pdo->prepare('DELETE FROM answers WHERE id=?')->execute([$id]);
        if (is_file($path)) {
            if (!rename($path, $path . '.delete')) throw new RuntimeException('Помилка видалення.');
            $moved = true;
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if ($moved) rename($path . '.delete', $path);
        throw $e;
    }
    if ($moved) unlink($path . '.delete');
}
function sessionOpen(): void {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
}
function csrf(): void {
    if (!hash_equals($_SESSION['csrf'], field($_POST, 'csrf'))) {
        http_response_code(403); exit('Оновіть сторінку та повторіть дію.');
    }
}
function isAdmin(): bool { return ($_SESSION['admin'] ?? false) === true; }
