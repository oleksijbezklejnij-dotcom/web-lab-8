<?php
require_once __DIR__ . '/../lib/app.php';
require_once __DIR__ . '/../lib/people.php';
header('Content-Type: application/json; charset=utf-8');
$sort = ($_GET['sort'] ?? '') === 'affiliation' ? 'affiliation' : 'name';
$demo = ($_GET['source'] ?? '') === 'demo';
try {
    $doc = $demo ? json_decode(file_get_contents(__DIR__ . '/../lib/demo.json'), false, 512, JSON_THROW_ON_ERROR)
        : fetchJsonObject('http://lab.vntu.org/api-server/lab7.php?' . http_build_query(['sort' => $sort]));
    $rows = [];
    people($doc, $rows);
    if (!$rows && $doc !== []) throw new RuntimeException('Формат джерела не містить розпізнаних записів про людей.');
    echo encode(['rows' => $rows, 'source' => $demo ? 'Демонстраційний JSON' : 'API ВНТУ']);
} catch (Throwable $e) {
    http_response_code(502);
    echo encode(['message' => 'Дані API недоступні або мають інший формат. Оберіть демонстраційний JSON для перевірки таблиці.']);
}
