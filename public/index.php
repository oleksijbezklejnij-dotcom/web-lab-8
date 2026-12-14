<?php
require_once __DIR__ . '/../lib/app.php';
require_once __DIR__ . '/../lib/view.php';
sessionOpen();
top('Анкета без перезавантаження', '<a href="table.php">Таблиця фракцій</a> · <a href="admin.php">Адміністрування</a>');
echo '<p class="lead">Оберіть тему й формат наступного заняття. Підтвердження з’явиться під кнопкою надсилання.</p>';
if (isset($_SESSION['receipt'])) {
    echo '<p class="status">' . esc($_SESSION['receipt']) . '</p>';
    unset($_SESSION['receipt']);
}
?>
<section><h2>Жарт із текстового файлу</h2><p id="joke" role="status">Натисніть кнопку, щоб прочитати жарт.</p><button type="button" id="another" class="alt">Завантажити жарт</button></section>
<?php surveyForm(); ?><script src="ajax.js"></script><?php bottom(); ?>
