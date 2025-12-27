<?php
// =======================
// Connexion à la base
// =======================
$dsn = 'mysql:host=localhost;dbname=constru_db;charset=utf8mb4';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit("Erreur de connexion : " . $e->getMessage());
}

require('inc/header.php');

// =======================
// Récupération du projet
// =======================
$id = $_GET['id'] ?? null;

if (!$id) {
    exit("<p>Projet introuvable.</p>");
}

$stmt = $pdo->prepare("SELECT * FROM projets WHERE id = ?");
$stmt->execute([$id]);
$projet = $stmt->fetch();

if (!$projet) {
    exit("<p>Projet introuvable.</p>");
}
?>

<!-- Page Header Start -->
<div class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2><?= htmlspecialchars($projet['titre']) ?></h2>
            </div>
            <div class="col-12">
                <a href="index.php">Accueil</a>
                <a href="projects.php">Nos projets</a>
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Project Detail Start -->
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?= htmlspecialchars($projet['image_principale'] ?? 'assets/img/placeholder.jpg') ?>" 
                 alt="<?= htmlspecialchars($projet['titre']) ?>" class="img-fluid">
        </div>
        <div class="col-md-6">
            <h3>Description</h3>
            <p><?= nl2br(htmlspecialchars($projet['description_longue'] ?? $projet['description_courte'])) ?></p>

            <h3>Détails techniques</h3>
            <ul>
                <li><strong>Catégorie :</strong> <?= htmlspecialchars($projet['categorie']) ?></li>
                <li><strong>Client :</strong> <?= htmlspecialchars($projet['client'] ?? 'N/A') ?></li>
                <li><strong>Date :</strong> <?= htmlspecialchars($projet['date_realisation'] ?? 'N/A') ?></li>
            </ul>
        </div>
    </div>
</div>
<!-- Project Detail End -->

<?php require('inc/footer.php'); ?>
