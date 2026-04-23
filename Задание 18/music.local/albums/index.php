<?php

$base = '/home/php/public/music.local';
$page_title = 'Группы';
include '../inc/head.inc.php';
include '../data/teams.data.php';
?>
<body>
<?php include '../inc/header.inc.php'; ?>
<main class="main">
    <div class="container">
        <h2>Альбомы</h2>
        <table class="data-table">
            <tr><th>Обложка</th><th>Название</th><th>Группа</th><th>Год</th><th>Страна</th></tr>
            <?php foreach ($albums as $album): ?>
                <?php printf($template,
                    $album['cover'], $album['name'],
                    $album['name'], $album['team'], $album['year'], $album['country']
                ); ?>
            <?php endforeach; ?>
        </table>
    </div>
</main>
<?php include '../inc/footer.inc.php'; ?>
</body>
</html>