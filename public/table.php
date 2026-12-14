<?php require_once __DIR__ . '/../lib/app.php'; require_once __DIR__ . '/../lib/view.php';
top('Таблиця фракцій', '<a href="index.php">До анкети</a>'); ?>
<section><div class="grid"><div><label for="source">Джерело</label><select id="source"><option value="live">API ВНТУ</option><option value="demo">Демонстраційний JSON</option></select></div>
<div><label for="sort">Сортування</label><select id="sort"><option value="name">За іменем</option><option value="affiliation">За фракцією</option></select></div></div>
<div class="actions"><button id="refresh">Оновити таблицю</button></div><p id="status" class="status" role="status"></p>
<div class="scroll"><table><thead><tr><th>Ім’я</th><th>Фракція</th></tr></thead><tbody></tbody></table></div></section>
<script src="jquery.min.js"></script><script src="table.js"></script><?php bottom(); ?>
