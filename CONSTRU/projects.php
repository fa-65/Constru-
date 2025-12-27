<?php
require('inc/header.php');
require('inc/db.php');
require('inc/functions.php');


// Fonction de recuperation des projets
function getProjets($pdo) {
    $stmt = $pdo->prepare("SELECT p.*, c.slug as categorie_slug FROM projets p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.id DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction de recuperation des categories
function getCategories($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY id DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Recuperation des projets et categories
$projets = getProjets($pdo);
$categories = getCategories($pdo);
?>

<!-- Page Header Start -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2>Nos Projets</h2>
            </div>
            <div class="col-12">
                <a href="index.php">Accueil</a>
                <a href="projects.php">Nos projets</a>
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Portfolio Start -->
<div class="portfolio">
    <div class="container">
        <div class="section-header text-center">
            <p>Nos Projets</p>
            <h2>Visitez nos Projets</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <ul id="portfolio-flters">
                    <li data-filter="*" class="filter-active">Tous</li>
                    <?php foreach ($categories as $cat): ?>
                    <li data-filter=".cat-<?= $cat['slug'] ?>"><?= htmlspecialchars($cat['nom']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="row portfolio-container">
            <?php foreach ($projets as $projet): ?>
                <div class="col-lg-4 col-md-6 col-sm-12 portfolio-item cat-<?= $projet['categorie_slug'] ?? 'autre' ?> wow fadeInUp" data-wow-delay="0.1s">
                    <div class="portfolio-warp">
                        <div class="portfolio-img">
                            <?php if ($projet['image']): ?>
                            <img src="<?= htmlspecialchars($projet['image']) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
                            <?php else: ?>
                            <img src="assets/img/portfolio-1.jpg" alt="<?= htmlspecialchars($projet['titre']) ?>">
                            <?php endif; ?>
                            <div class="portfolio-overlay">
                                <p><?= htmlspecialchars(substr($projet['description'] ?? '', 0, 100)) ?></p>
                            </div>
                        </div>
                        <div class="portfolio-text">
                            <h3><?= htmlspecialchars($projet['titre']) ?></h3>
                            <a class="btn" href="<?= $projet['image'] ? htmlspecialchars($projet['image']) : 'assets/img/portfolio-1.jpg' ?>" data-lightbox="portfolio">+</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($projets)): ?>
            <div class="col-12 text-center">
                <p>Aucun projet pour le moment.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Portfolio End -->

<?php require('inc/footer.php'); ?>
