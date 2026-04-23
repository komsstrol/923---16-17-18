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
        <h2>Треки</h2>
        <table class="data-table">
            <tr><th>ID</th><th>Название</th><th>Альбом</th><th>Примечание</th></tr>
            <?php foreach ($tracks as $track): ?>
                <?php printf($template,
                    $track['id'], $track['name'], $track['album'], $track['note']
                ); ?>
            <?php endforeach; ?>
        </table>
    </div>
</main>
<?php include '../inc/footer.inc.php'; ?>
</body>
</html>