<?php
declare(strict_types=1);
function fetchJsonObject(string $url, array $headers = []): mixed {
    $headers[] = 'Accept: application/json';
    $ctx = stream_context_create(['http' => ['timeout' => 6, 'follow_location' => 0,
        'header' => implode("\r\n", $headers)]]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) throw new RuntimeException('Сервер не повернув дані. Перевірте з’єднання і доступність джерела.');
    return json_decode($raw, false, 512, JSON_THROW_ON_ERROR);
}
// Обхід масивів і груп. Зберігаємо всі поля кожного знайденого запису.
function people(mixed $node, array &$rows, ?string $group = null): void {
    if (is_object($node)) {
        $fields = get_object_vars($node);
        $lower = array_change_key_case($fields, CASE_LOWER);
        foreach (['name','fullname','full_name','first_name','firstname','ім’я',"ім'я",'person','login','surname','last_name','character'] as $key) {
            if (isset($lower[$key]) && is_scalar($lower[$key])) {
                if ($group !== null && !isset($lower['affiliation'])) $fields['group'] = $group;
                $rows[] = $fields;
                return;
            }
        }
        foreach ($fields as $key => $value) {
            if (is_array($value) || is_object($value)) people($value, $rows, (string)$key);
        }
    } elseif (is_array($node)) {
        foreach ($node as $part) people($part, $rows, $group);
    }
}
function readable(mixed $value): string {
    if ($value === null) return '—';
    if (is_bool($value)) return $value ? 'true' : 'false';
    return is_scalar($value) ? (string)$value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
