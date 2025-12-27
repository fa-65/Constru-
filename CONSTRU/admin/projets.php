<?php
/**
 * GESTION DES PROJETS - CRUD
 */
session_start();
require_once '../inc/db.php';
require_once '../inc/functions.php';

//Fonction de suppression
if (!function_exists('supprimerProjet')) {
    function supprimerProjet($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM projets WHERE id = ?");
        $stmt->execute([$id]);
    }
}

// Fonction d'ajout
if (!function_exists('ajouterProjet')) {
    function ajouterProjet($pdo, $data) {
        $sql = "INSERT INTO projets (titre, description, categorie_id, client, lieu, date_debut, date_fin, statut, image) VALUES (:titre, :description, :categorie_id, :client, :lieu, :date_debut, :date_fin, :statut, :image)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':categorie_id' => $data['categorie_id'],
            ':client' => $data['client'],
            ':lieu' => $data['lieu'],
            ':date_debut' => $data['date_debut'],
            ':date_fin' => $data['date_fin'],
            ':statut' => $data['statut'],
            ':image' => $data['image']
        ]);
    }
}

// Fonction de modification
if (!function_exists('modifierProjet')) {
    function modifierProjet($pdo, $id, $data) {
        $sql = "UPDATE projets SET titre = :titre, description = :description, categorie_id = :categorie_id, client = :client, lieu = :lieu, date_debut = :date_debut, date_fin = :date_fin, statut = :statut, image = :image WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':categorie_id' => $data['categorie_id'],
            ':client' => $data['client'],
            ':lieu' => $data['lieu'],
            ':date_debut' => $data['date_debut'],
            ':date_fin' => $data['date_fin'],
            ':statut' => $data['statut'],
            ':image' => $data['image'],
            ':id' => $id
        ]);
    }
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit; }

$message = $error = '';
if (!is_dir('../uploads/projets')) mkdir('../uploads/projets', 0755, true);

// Suppression
if (isset($_GET['supprimer'])) {
    supprimerProjet($pdo, (int)$_GET['supprimer']);
    $message = "Projet supprime";
}

// Ajout/Modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titre' => trim($_POST['titre']),
        'description' => trim($_POST['description'] ?? ''),
        'categorie_id' => $_POST['categorie_id'] ?: null,
        'client' => $_POST['client'] ?? '',
        'lieu' => $_POST['lieu'] ?? '',
        'date_debut' => $_POST['date_debut'] ?: null,
        'date_fin' => $_POST['date_fin'] ?: null,
        'statut' => $_POST['statut'] ?? 'en_cours',
        'image' => $_POST['image_actuelle'] ?? ''
    ];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img = uploadImage($_FILES['image'], '../uploads/projets/');
        if ($img) $data['image'] = $img;
    }
    if ($_POST['id'] ?? 0) modifierProjet($pdo, $_POST['id'], $data);
    else ajouterProjet($pdo, $data);
    $message = "Enregistre";
}

// Fonction pour récupérer un projet par son ID
if (!function_exists('getProjetById')) {
    function getProjetById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM projets WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

$edit = isset($_GET['modifier']) ? getProjetById($pdo, $_GET['modifier']) : null;
$projets = getProjets($pdo);
$categories = getCategories($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}body{font-family:Segoe UI,sans-serif;background:#f5f6fa;display:flex}
        .sidebar{width:250px;background:#2c3e50;min-height:100vh;position:fixed}.sidebar-header{padding:20px;background:#1a252f}
        .sidebar-header h2{color:#fdbe33;font-size:18px}.menu-item{display:block;padding:15px 25px;color:#ecf0f1;text-decoration:none;border-left:3px solid transparent}
        .menu-item:hover,.menu-item.active{background:rgba(253,190,51,.1);border-left-color:#fdbe33;color:#fdbe33}.menu-item i{margin-right:10px}
        .main{margin-left:250px;padding:30px;flex:1}.header{background:#fff;padding:20px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between}
        .alert{padding:12px;border-radius:5px;margin-bottom:15px}.alert-success{background:#d4edda;color:#155724}
        .card{background:#fff;border-radius:10px;padding:20px;margin-bottom:20px}.card h2{border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:15px}
        .form-row{display:flex;gap:15px;flex-wrap:wrap}.form-row .fg{flex:1;min-width:150px}.fg{margin-bottom:12px}
        .fg label{display:block;margin-bottom:5px;font-weight:500}.fc{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px}
        .fc:focus{border-color:#fdbe33;outline:none}textarea.fc{min-height:80px}
        .btn{padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;display:inline-block}
        .btn-p{background:#fdbe33;color:#282d32}.btn-d{background:#e74c3c;color:#fff}.btn-s{background:#6c757d;color:#fff}.btn-sm{padding:6px 10px;font-size:12px}
        table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}th{background:#f8f9fa}
        .thumb{width:60px;height:45px;object-fit:cover;border-radius:4px}.badge{padding:3px 8px;border-radius:10px;font-size:11px}
        .b-ok{background:#d4edda;color:#155724}.b-wait{background:#fff3cd;color:#856404}.b-info{background:#cce5ff;color:#004085}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header"><h2><i class="fas fa-building"></i> Constru</h2></div>
    <nav>
        <a href="index.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="services.php" class="menu-item"><i class="fas fa-cogs"></i> Services</a>
        <a href="projets.php" class="menu-item active"><i class="fas fa-project-diagram"></i> Projets</a>
        <a href="equipe.php" class="menu-item"><i class="fas fa-users"></i> Equipe</a>
        <a href="temoignages.php" class="menu-item"><i class="fas fa-comments"></i> Temoignages</a>
        <a href="sliders.php" class="menu-item"><i class="fas fa-images"></i> Sliders</a>
        <a href="messages.php" class="menu-item"><i class="fas fa-envelope"></i> Messages</a>
        <a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Deconnexion</a>
    </nav>
</aside>
<main class="main">
    <div class="header"><h1>Projets</h1><a href="index.php">Retour</a></div>
    <?php if($message):?><div class="alert alert-success"><?=$message?></div><?php endif;?>

    <div class="card">
        <h2><?=$edit?'Modifier':'Ajouter'?> un Projet</h2>
        <form method="POST" enctype="multipart/form-data">
            <?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><input type="hidden" name="image_actuelle" value="<?=$edit['image']??''?>"><?php endif;?>
            <div class="form-row">
                <div class="fg"><label>Titre*</label><input type="text" name="titre" class="fc" required value="<?=htmlspecialchars($edit['titre']??'')?>"></div>
                <div class="fg"><label>Categorie</label><select name="categorie_id" class="fc"><option value="">--</option><?php foreach($categories as $c):?><option value="<?=$c['id']?>" <?=($edit&&$edit['categorie_id']==$c['id'])?'selected':''?>><?=$c['nom']?></option><?php endforeach;?></select></div>
                <div class="fg"><label>Statut</label><select name="statut" class="fc"><option value="planifie" <?=($edit&&$edit['statut']=='planifie')?'selected':''?>>Planifie</option><option value="en_cours" <?=(!$edit||$edit['statut']=='en_cours')?'selected':''?>>En cours</option><option value="termine" <?=($edit&&$edit['statut']=='termine')?'selected':''?>>Termine</option></select></div>
            </div>
            <div class="fg"><label>Description</label><textarea name="description" class="fc"><?=htmlspecialchars($edit['description']??'')?></textarea></div>
            <div class="form-row">
                <div class="fg"><label>Client</label><input type="text" name="client" class="fc" value="<?=htmlspecialchars($edit['client']??'')?>"></div>
                <div class="fg"><label>Lieu</label><input type="text" name="lieu" class="fc" value="<?=htmlspecialchars($edit['lieu']??'')?>"></div>
            </div>
            <div class="form-row">
                <div class="fg"><label>Date debut</label><input type="date" name="date_debut" class="fc" value="<?=$edit['date_debut']??''?>"></div>
                <div class="fg"><label>Date fin</label><input type="date" name="date_fin" class="fc" value="<?=$edit['date_fin']??''?>"></div>
                <div class="fg"><label>Image</label><input type="file" name="image" class="fc" accept="image/*"></div>
            </div>
            <?php if($edit&&$edit['image']):?><p style="margin:10px 0">Actuelle: <img src="../<?=$edit['image']?>" style="height:40px;vertical-align:middle"></p><?php endif;?>
            <button class="btn btn-p">Enregistrer</button> <?php if($edit):?><a href="projets.php" class="btn btn-s">Annuler</a><?php endif;?>
        </form>
    </div>

    <div class="card">
        <h2>Liste (<?=count($projets)?>)</h2>
        <?php if($projets):?>
        <table><tr><th>Image</th><th>Titre</th><th>Categorie</th><th>Statut</th><th>Actions</th></tr>
        <?php foreach($projets as $p):?>
        <tr>
            <td><?=$p['image']?'<img src="../'.$p['image'].'" class="thumb">':'-'?></td>
            <td><b><?=htmlspecialchars($p['titre'])?></b></td>
            <td><?=$p['categorie_nom']??'-'?></td>
            <td><span class="badge <?=$p['statut']=='termine'?'b-ok':($p['statut']=='en_cours'?'b-wait':'b-info')?>"><?=$p['statut']?></span></td>
            <td><a href="?modifier=<?=$p['id']?>" class="btn btn-p btn-sm"><i class="fas fa-edit"></i></a> <a href="?supprimer=<?=$p['id']?>" class="btn btn-d btn-sm" onclick="return confirm('Supprimer?')"><i class="fas fa-trash"></i></a></td>
        </tr>
        <?php endforeach;?>
        </table>
        <?php else:?><p style="text-align:center;color:#999;padding:30px">Aucun projet</p><?php endif;?>
    </div>
</main>
</body>
</html>
