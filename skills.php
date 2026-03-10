<?php
require_once 'config/database.php';
$db = getDB();
$skills = $db->query("SELECT * FROM skills ORDER BY display_order")->fetchAll();
$categories = [];
foreach ($skills as $s) $categories[$s['category']][] = $s;
require_once 'includes/header.php';
?>

<section class="page-section">
    <div class="container">
        <p class="section-tag">// Expertise technique</p>
        <h2 class="section-title">Mes <span class="gradient-text">compétences</span></h2>

        <div class="skills-grid">
            <?php foreach ($categories as $cat => $items): ?>
                <div class="skill-category">
                    <h3><?= htmlspecialchars($cat) ?></h3>
                    <?php foreach ($items as $skill): ?>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span><?= htmlspecialchars($skill['name']) ?></span>
                                <span class="skill-pct"><?= $skill['level'] ?>%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-fill" style="width: <?= $skill['level'] ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
