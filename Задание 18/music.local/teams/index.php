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
        <h2>Музыкальные группы</h2>
        <div class="teams-grid">
            <?php foreach ($teams as $team): ?>
                <?php printf($template, 
                    $team['image'], $team['name'],
                    $team['name'], $team['country'], $team['year'], $team['genre']
                ); ?>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php include '../inc/footer.inc.php'; ?>
</body>
</html>