<?php
require_once 'config/database.php';
$db = getDB();
$featured = $db->query("SELECT * FROM projects WHERE featured = 1 ORDER BY display_order")->fetchAll();
$others = $db->query("SELECT * FROM projects WHERE featured = 0 ORDER BY display_order")->fetchAll();
require_once 'includes/header.php';
?>

<section class="page-section">
    <div class="container">
        <p class="section-tag">// Mes réalisations</p>
        <h2 class="section-title">Projets <span class="gradient-text">techniques</span></h2>

        <div class="projects-grid">
            <?php foreach ($featured as $i => $p): ?>
                <div class="project-card featured">
                    <div class="project-num">0<?= $i + 1 ?></div>
                    <h3><?= htmlspecialchars($p['title']) ?></h3>
                    <p><?= htmlspecialchars($p['description']) ?></p>
                    <div class="tech-tags">
                        <?php foreach (explode(',', $p['tech_stack']) as $t): ?>
                            <span class="tag"><?= htmlspecialchars(trim($t)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="project-links">
                        <?php if ($p['github_url']): ?>
                            <a href="<?= htmlspecialchars($p['github_url']) ?>" target="_blank">GitHub →</a>
                        <?php endif; ?>
                        <?php if ($p['live_url']): ?>
                            <a href="<?= htmlspecialchars($p['live_url']) ?>" target="_blank">Démo →</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($others): ?>
            <h3 class="sub-heading">Autres projets</h3>
            <div class="projects-grid">
                <?php foreach ($others as $p): ?>
                    <div class="project-card">
                        <h3><?= htmlspecialchars($p['title']) ?></h3>
                        <p><?= htmlspecialchars($p['description']) ?></p>
                        <div class="tech-tags">
                            <?php foreach (explode(',', $p['tech_stack']) as $t): ?>
                                <span class="tag"><?= htmlspecialchars(trim($t)) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
