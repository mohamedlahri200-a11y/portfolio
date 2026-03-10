<?php
require_once 'config/database.php';
$db = getDB();
$profile = $db->query("SELECT * FROM profile LIMIT 1")->fetch();
require_once 'includes/header.php';
?>

<style>
    /* Styles spécifiques pour la section À Propos */
    :root {
        --card-bg: #fffde7; /* Couleur crème des captures */
        --red-accent: #ff0000;
        --yellow-accent: #facc15;
    }

    .about-wrapper {
        display: flex;
        flex-direction: column;
        gap: 25px;
        margin-top: 30px;
    }

    /* Style des cartes comme sur tes images */
    .info-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        color: #1a1a1a;
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .card-header h3 {
        margin: 0;
        color: #cc0000; /* Titre en rouge sombre pour lisibilité sur crème */
        font-size: 1.5rem;
    }

    /* Layout Profil (Photo + Bio) */
    .profile-box {
        display: flex;
        gap: 30px;
        align-items: center;
    }

    .photo-container {
        width: 150px;
        height: 150px;
        border-radius: 15px;
        border: 4px solid var(--yellow-accent);
        overflow: hidden;
        flex-shrink: 0;
    }

    .photo-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Style des listes de recherche */
    .search-list {
        list-style: none;
        padding: 0;
    }

    .search-list li {
        margin-bottom: 10px;
        padding-left: 15px;
        border-left: 4px solid var(--yellow-accent);
    }

    .gradient-text {
        color: var(--yellow-accent);
    }

    @media (max-width: 768px) {
        .profile-box { flex-direction: column; text-align: center; }
    }
</style>

<section class="page-section">
    <div class="container">
        <p class="section-tag">// Qui suis-je</p>
        <h2 class="section-title">À <span class="gradient-text">propos</span></h2>

        <div class="about-wrapper">
            
            <div class="info-card">
                <div class="profile-box">
                    <div class="photo-container">
                        <img src="assets/img/photo.png" alt="<?= htmlspecialchars($profile['name']) ?>">
                    </div>
                    <div class="about-content">
                        <div class="card-header">
                            <h3>👋 Bonjour, je m'appelle <?= htmlspecialchars($profile['name']) ?></h3>
                        </div>
                        <p>Actuellement en 1ère année du cycle ingénieur Génie Informatique à l’ENSA d’Oujda, je suis passionné par l’architecture logicielle et l’Intelligence Artificielle.
Mon objectif est de concevoir des systèmes intelligents, capables de traiter des problématiques complexes tout en offrant une expérience utilisateur fluide. Curieux, rigoureux et orienté solutions, je cherche constamment à allier la performance algorithmique à la qualité logicielle pour bâtir des outils innovants.</p>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="card-header">
                    <h3>🎓 Mon parcours</h3>
                </div>
                <p>Mon parcours académique est marqué par une volonté de comprendre les fondements technologiques avant de les appliquer à grande échelle. Après une formation solide en <strong>classes préparatoires</strong>, j'ai intégré le cycle ingénieur à l'ENSA d'Oujda.</p>
                <p>Aujourd'hui, ma formation se concentre sur le <strong>Génie Logiciel et l'IA</strong>, un domaine où la structure du code rencontre la puissance des données.</p>
            </div>

            <div class="info-card">
                <div class="card-header">
                    <h3>🚀 Ce qui me motive</h3>
                </div>
                <p>Ce que j’aime dans ce domaine ? <strong>La création à partir du néant</strong>. Transformer une idée abstraite en une application fonctionnelle est pour moi un défi intellectuel permanent.</p>
                <p>Je suis particulièrement stimulé par l'évolution rapide de l'IA et l'optimisation constante de la qualité logicielle.</p>
            </div>

            <div class="info-card">
                <div class="card-header">
                    <h3>🔍 Ce que je recherche</h3>
                </div>
                <p>un stage d'initialisation dans les domaines suivants:</p>
                <ul class="search-list">
                    <li><strong>Génie Logiciel :</strong> Conception d'architectures évolutives et Clean Code.</li>
                    <li><strong>Intelligence Artificielle :</strong> Intégration de modèles de Machine Learning.</li>
                    <li><strong>Innovation :</strong> Participation à des Hackathons et projets Open Source.</li>
                </ul>
            </div>

            <div class="info-card">
                <div class="card-header">
                    <h3>📚 Formation</h3>
                </div>
                <div class="timeline">
                    <div class="timeline-item">
                        <span class="timeline-date">2025 – 2028</span>
                        <strong>Cycle Ingénieur Génie Informatique</strong>
                        <p>ENSA Oujda — Spécialisation Génie Logiciel & IA</p>
                    </div>
                    <div class="timeline-item">
                        <span class="timeline-date">2023 – 2025</span>
                        <strong>Cycle Préparatoire</strong>
                        <p>ENSA Oujda — Mention Bien</p>
                    </div>
                    <div class="timeline-item">
                        <span class="timeline-date">2022 – 2023</span>
                        <strong>Baccalauréat Sciences Mathématiques A</strong>
                        <p>Guercif — Mention Bien</p>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="card-header">
                    <h3>🏅 Certifications</h3>
                </div>
                <div class="cert-grid">
                    <div class="cert-card">Prompt Engineering (DeepLearning.AI)</div>
                    <div class="cert-card">Machine Learning Fundamentals</div>
                    <div class="cert-card">Git & GitHub (Atlassian)</div>
                    <div class="cert-card">Java Programming (Duke University)</div>
                </div>
            </div>

        </div> </div>
</section>

<?php require_once 'includes/footer.php'; ?>
