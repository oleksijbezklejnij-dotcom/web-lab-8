<?php
require_once __DIR__ . '/../lib/app.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST'); http_response_code(405); exit;
}
$ajax = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
if ($ajax) header('Content-Type: application/json; charset=utf-8');
try {
    $record = saveAnswer(validate($_POST));
    $date = new DateTimeImmutable($record['submitted_at']);
    $message = 'Час отримання за Києвом — ' . $date->format('d.m.Y H:i:s');
    if ($ajax) {
        http_response_code(201);
        echo encode(['message' => 'Анкету збережено. ' . $message, 'submitted_at' => $record['submitted_at']]);
    } else {
        sessionOpen();
        $_SESSION['receipt'] = $message;
        header('Location: index.php', true, 303);
    }
} catch (Throwable $e) {
    $invalid = $e instanceof DomainException;
    http_response_code($invalid ? 422 : 500);
    $message = $invalid ? $e->getMessage() : 'Не вдалося зберегти анкету. Перевірте сховище та PDO SQLite.';
    echo $ajax ? encode(['message' => $message]) : esc($message);
}
