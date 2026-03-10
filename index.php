<?php
require_once 'config/database.php';
$db = getDB();
$profile = $db->query("SELECT * FROM profile LIMIT 1")->fetch();
require_once 'includes/header.php';
?>

<section class="hero" id="accueil">
    <div class="hero-bg"></div>
    <div class="hero-content">
        
        <div class="hero-avatar">
            <div class="avatar-glow"></div>
            <img src="assets/img/photo.png" alt="<?= htmlspecialchars($profile['name']) ?>">
        </div>

        <p class="hero-greeting">JE SUIS</p>
        
        <h1 class="hero-name"><?= htmlspecialchars($profile['name']) ?></h1>
        
        <p class="hero-title">
            <span class="gradient-text"> Futur ingénieur génie Logiciel & Intelligence Artificielle</span> | ENSA Oujda
        </p>
        <p class="hero-bio">
            Passionné par la conception d'architectures logicielles robustes et l'exploration des modèles d'intelligence artificielle. Actuellement en <strong>1ère année du cycle ingénieur à l'ENSA Oujda</strong>, je m'efforce de transformer des problématiques complexes en solutions numériques innovantes, alliant performance algorithmique et expérience utilisateur optimisée.
        </p>

        <div class="hero-buttons">
            <a href="projects.php" class="btn-primary">Voir mes projets →</a>
            <a href="contact.php" class="btn-outline">Me contacter</a>
            <div class="hero-buttons">
           <a href="assets/MOHAMED_LAHRI_CV.pdf" class="btn-cv" download="MOHAMED_LAHRI_CV.pdf">
            
        <i class="fas fa-download"></i> Télécharger CV</a>
        </div>
    </div>

        <div class="hero-socials">
            <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank">LinkedIn</a>
            <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank">GitHub</a>
            <a href="mailto:<?= htmlspecialchars($profile['email']) ?>">Email</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>