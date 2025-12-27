<?php
/**
 * GESTION DES SERVICES - CRUD COMPLET
 */
session_start();
require_once '../inc/db.php';
require_once '../inc/functions.php';

// Définition de la fonction supprimerService 
if (!function_exists('supprimerService')) {
    function supprimerService($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

// Définition de la fonction modifierService
if (!function_exists('modifierService')) {
    function modifierService($pdo, $id, $titre, $description, $icone) {
        $stmt = $pdo->prepare("UPDATE services SET titre = ?, description = ?, icone = ? WHERE id = ?");
        return $stmt->execute([$titre, $description, $icone, $id]);
    }
}

// Définition de la fonction ajouterService
if (!function_exists('ajouterService')) {
    function ajouterService($pdo, $titre, $description, $icone) {
        $stmt = $pdo->prepare("INSERT INTO services (titre, description, icone) VALUES (?, ?, ?)");
        return $stmt->execute([$titre, $description, $icone]);
    }
}

// Verification de l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

// Suppression
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    if (supprimerService($pdo, (int)$_GET['supprimer'])) {
        $message = "Service supprime avec succes";
    } else {
        $error = "Erreur lors de la suppression";
    }
}

// Ajout ou modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icone = $_POST['icone_actuelle'] ?? '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    // Upload image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $nouveau_chemin = uploadImage($_FILES['image'], '../uploads/services/');
        if ($nouveau_chemin) $icone = $nouveau_chemin;
    }

    if (empty($titre)) {
        $error = "Le titre est obligatoire";
    } else {
        if ($id > 0) {
            if (modifierService($pdo, $id, $titre, $description, $icone)) {
                $message = "Service modifie avec succes";
            } else {
                $error = "Erreur lors de la modification";
            }
        } else {
            if (ajouterService($pdo, $titre, $description, $icone)) {
                $message = "Service ajoute avec succes";
            } else {
                $error = "Erreur lors de l'ajout";
            }
        }
    }
}

// Recuperer service pour modification
// Fonction pour récupérer un service par son ID
if (!function_exists('getServiceById')) {
    function getServiceById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

$service_edit = null;
if (isset($_GET['modifier']) && is_numeric($_GET['modifier'])) {
    $service_edit = getServiceById($pdo, (int)$_GET['modifier']);
}

// Définition de la fonction getServices
if (!function_exists('getServices')) {
    function getServices($pdo) {
        $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$services = getServices($pdo);

// Creer dossier uploads si necessaire
if (!is_dir('../uploads/services')) {
    mkdir('../uploads/services', 0755, true);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Services - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f6fa; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; min-height: 100vh; position: fixed; }
        .sidebar-header { padding: 20px; background: #1a252f; }
        .sidebar-header h2 { color: #fdbe33; font-size: 18px; }
        .menu-item { display: block; padding: 15px 25px; color: #ecf0f1; text-decoration: none; border-left: 3px solid transparent; }
        .menu-item:hover, .menu-item.active { background: rgba(253,190,51,0.1); border-left-color: #fdbe33; color: #fdbe33; }
        .menu-item i { margin-right: 10px; width: 20px; }
        .main-content { margin-left: 250px; padding: 30px; flex: 1; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 30px; }
        .card h2 { margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #eee; color: #2c3e50; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-control { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
        .form-control:focus { outline: none; border-color: #fdbe33; }
        textarea.form-control { min-height: 100px; }
        .btn { padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; text-decoration: none; display: inline-block; }
        .btn-primary { background: #fdbe33; color: #282d32; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-sm { padding: 8px 15px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        .img-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header"><h2><i class="fas fa-building"></i> Constru Admin</h2></div>
        <nav>
            <a href="index.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="services.php" class="menu-item active"><i class="fas fa-cogs"></i> Services</a>
            <a href="projets.php" class="menu-item"><i class="fas fa-project-diagram"></i> Projets</a>
            <a href="equipe.php" class="menu-item"><i class="fas fa-users"></i> Equipe</a>
            <a href="temoignages.php" class="menu-item"><i class="fas fa-comments"></i> Temoignages</a>
            <a href="sliders.php" class="menu-item"><i class="fas fa-images"></i> Sliders</a>
            <a href="messages.php" class="menu-item"><i class="fas fa-envelope"></i> Messages</a>
            <a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Deconnexion</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1><i class="fas fa-cogs"></i> Gestion des Services</h1>
            <a href="index.php"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>

        <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

        <!-- Formulaire -->
        <div class="card">
            <h2><?php echo $service_edit ? 'Modifier' : 'Ajouter'; ?> un Service</h2>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($service_edit): ?>
                    <input type="hidden" name="id" value="<?php echo $service_edit['id']; ?>">
                    <input type="hidden" name="icone_actuelle" value="<?php echo htmlspecialchars($service_edit['icone'] ?? ''); ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Titre *</label>
                    <input type="text" name="titre" class="form-control" required value="<?php echo $service_edit ? htmlspecialchars($service_edit['titre']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control"><?php echo $service_edit ? htmlspecialchars($service_edit['description']) : ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($service_edit && $service_edit['icone']): ?>
                        <p style="margin-top:10px">Actuelle: <img src="../<?php echo $service_edit['icone']; ?>" style="height:50px;vertical-align:middle"></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                <?php if ($service_edit): ?><a href="services.php" class="btn btn-secondary">Annuler</a><?php endif; ?>
            </form>
        </div>

        <!-- Liste -->
        <div class="card">
            <h2>Liste des Services (<?php echo count($services); ?>)</h2>
            <?php if ($services): ?>
            <table>
                <thead><tr><th>Image</th><th>Titre</th><th>Description</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($services as $s): ?>
                    <tr>
                        <td><?php if ($s['icone']): ?><img src="../<?php echo $s['icone']; ?>" class="img-thumb"><?php else: ?>-<?php endif; ?></td>
                        <td><strong><?php echo htmlspecialchars($s['titre']); ?></strong></td>
                        <td><?php echo htmlspecialchars(substr($s['description'] ?? '', 0, 80)); ?>...</td>
                        <td>
                            <a href="?modifier=<?php echo $s['id']; ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="?supprimer=<?php echo $s['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce service ?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align:center;padding:40px;color:#999">Aucun service</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
