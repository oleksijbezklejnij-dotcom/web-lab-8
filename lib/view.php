<?php
function top(string $title, string $nav = ''): void { ?>
<!doctype html><html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=esc($title)?> · Світ IT</title><link rel="stylesheet" href="style.css"></head><body>
<header><div><strong>Світ IT</strong><nav><?=$nav?></nav></div></header><main><h1><?=esc($title)?></h1>
<?php }
function bottom(): void { echo '</main></body></html>'; }
function surveyForm(): void { ?>
<form id="survey" class="panel" method="post" action="submit.php">
<div class="grid"><div><label for="name">Ім’я</label><input id="name" name="name" maxlength="60" required></div>
<div><label for="email">Електронна пошта</label><input type="email" name="email" id="email" maxlength="254" required></div>
<?php foreach (questions() as $key => [$label, $options]): ?>
<div><label for="<?=esc($key)?>"><?=esc($label)?></label>
<?php if ($options): ?><select required name="<?=$key?>" id="<?=$key?>"><option value="">Оберіть відповідь</option>
<?php foreach ($options as $option): ?><option><?=esc($option)?></option><?php endforeach; ?></select>
<?php else: ?><textarea id="<?=$key?>" name="<?=$key?>" maxlength="500" required></textarea><?php endif; ?></div>
<?php endforeach; ?></div><div class="actions"><button>Надіслати анкету</button></div>
<p id="feedback" class="status" role="status"></p></form>
<?php }
function answersTable(array $rows, bool $manage = false): void { ?>
<div class="scroll"><table><thead><tr><th>Респондент</th><th>Дата й час</th><th>Відповіді</th><?php if ($manage): ?><th>Дія</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?=esc($r['name'])?><br><small><?=esc($r['email'])?></small></td>
<td><?=esc((new DateTimeImmutable($r['submitted_at']))->format('d.m.Y H:i:s'))?></td><td>
<?php foreach ($r['answers'] as $q => $v): ?><div><small><?=esc($q)?></small><br><?=esc($v)?></div><?php endforeach; ?></td>
<?php if ($manage): ?><td><form method="post"><input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>"><input type="hidden" name="id" value="<?=esc($r['id'])?>"><button name="action" value="delete" class="alt">Видалити</button></form></td><?php endif; ?></tr><?php endforeach; ?>
</tbody></table></div><?php if (!$rows) echo '<p>Збережених відповідей ще немає.</p>'; }
