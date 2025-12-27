<?php
session_start();
require_once '../inc/db.php';
require_once '../inc/functions.php';


// Fonction d'ajout de slider
if (!function_exists('ajouterSlider')) {
    function ajouterSlider($pdo, $data) {
        $stmt = $pdo->prepare("INSERT INTO sliders (titre, sous_titre, lien, texte_bouton, actif, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['titre'],
            $data['sous_titre'],
            $data['lien'],
            $data['texte_bouton'],
            $data['actif'],
            $data['image']
        ]);
    }
}

// Fonction de modification de slider
if (!function_exists('modifierSlider')) {
    function modifierSlider($pdo, $id, $data) {
        $stmt = $pdo->prepare("UPDATE sliders SET titre = ?, sous_titre = ?, lien = ?, texte_bouton = ?, actif = ?, image = ? WHERE id = ?");
        $stmt->execute([
            $data['titre'],
            $data['sous_titre'],
            $data['lien'],
            $data['texte_bouton'],
            $data['actif'],
            $data['image'],
            $id
        ]);
    }
}

// Fonction de suppression de slider
if (!function_exists('supprimerSlider')) {
    function supprimerSlider($pdo, $id) {
        // Supprimer l'image associée si elle existe
        $stmt = $pdo->prepare("SELECT image FROM sliders WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['image']) && file_exists('../' . $row['image'])) {
            unlink('../' . $row['image']);
        }
        // Supprimer le slider de la base de données
        $stmt = $pdo->prepare("DELETE FROM sliders WHERE id = ?");
        $stmt->execute([$id]);
    }
}

//Fonction detail du slider
if (!function_exists('getSliderById')) {
    function getSliderById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM sliders WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

//Fonction de listage des sliders
if (!function_exists('getAllSliders')) {
    function getAllSliders($pdo) {
        $stmt = $pdo->query("SELECT * FROM sliders ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Fonction pour activer/désactiver un slider
if (!function_exists('toggleSlider')) {
    function toggleSlider($pdo, $id, $actif) {
        $stmt = $pdo->prepare("UPDATE sliders SET actif = ? WHERE id = ?");
        $stmt->execute([$actif, $id]);
    }
}


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit; }

$message = '';
if (!is_dir('../uploads/sliders')) mkdir('../uploads/sliders', 0755, true);

if (isset($_GET['supprimer'])) { supprimerSlider($pdo, (int)$_GET['supprimer']); $message = "Supprime"; }
if (isset($_GET['toggle'])) { $s = getSliderById($pdo, $_GET['toggle']); toggleSlider($pdo, $_GET['toggle'], $s['actif']?0:1); $message = "Statut modifie"; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['titre'=>$_POST['titre']??'','sous_titre'=>$_POST['sous_titre']??'','lien'=>$_POST['lien']??'',
        'texte_bouton'=>$_POST['texte_bouton']??'','actif'=>isset($_POST['actif'])?1:0,'image'=>$_POST['image_actuelle']??''];
    if (isset($_FILES['image']) && $_FILES['image']['error']===0) { $img=uploadImage($_FILES['image'],'../uploads/sliders/'); if($img)$data['image']=$img; }
    if ($_POST['id']??0) modifierSlider($pdo,$_POST['id'],$data); else ajouterSlider($pdo,$data);
    $message = "OK";
}

$edit = isset($_GET['modifier']) ? getSliderById($pdo,$_GET['modifier']) : null;
$sliders = getAllSliders($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Sliders - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:Segoe UI,sans-serif;background:#f5f6fa;display:flex}.sidebar{width:250px;background:#2c3e50;min-height:100vh;position:fixed}.sidebar-header{padding:20px;background:#1a252f}.sidebar-header h2{color:#fdbe33;font-size:18px}.menu-item{display:block;padding:15px 25px;color:#ecf0f1;text-decoration:none;border-left:3px solid transparent}.menu-item:hover,.menu-item.active{background:rgba(253,190,51,.1);border-left-color:#fdbe33;color:#fdbe33}.menu-item i{margin-right:10px}.main{margin-left:250px;padding:30px;flex:1}.header{background:#fff;padding:20px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between}.alert{padding:12px;border-radius:5px;margin-bottom:15px;background:#d4edda;color:#155724}.card{background:#fff;border-radius:10px;padding:20px;margin-bottom:20px}.card h2{border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:15px}.form-row{display:flex;gap:15px;flex-wrap:wrap}.form-row .fg{flex:1;min-width:150px}.fg{margin-bottom:12px}.fg label{display:block;margin-bottom:5px;font-weight:500}.fc{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px}.fc:focus{border-color:#fdbe33;outline:none}.btn{padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;display:inline-block}.btn-p{background:#fdbe33;color:#282d32}.btn-d{background:#e74c3c;color:#fff}.btn-s{background:#6c757d;color:#fff}.btn-ok{background:#28a745;color:#fff}.btn-sm{padding:6px 10px;font-size:12px}table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}th{background:#f8f9fa}.thumb{width:120px;height:60px;object-fit:cover;border-radius:4px}.badge{padding:3px 8px;border-radius:10px;font-size:11px}.b-ok{background:#d4edda;color:#155724}.b-off{background:#f8d7da;color:#721c24}</style>
</head>
<body>
<aside class="sidebar"><div class="sidebar-header"><h2><i class="fas fa-building"></i> Constru</h2></div>
<nav><a href="index.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a><a href="services.php" class="menu-item"><i class="fas fa-cogs"></i> Services</a><a href="projets.php" class="menu-item"><i class="fas fa-project-diagram"></i> Projets</a><a href="equipe.php" class="menu-item"><i class="fas fa-users"></i> Equipe</a><a href="temoignages.php" class="menu-item"><i class="fas fa-comments"></i> Temoignages</a><a href="sliders.php" class="menu-item active"><i class="fas fa-images"></i> Sliders</a><a href="messages.php" class="menu-item"><i class="fas fa-envelope"></i> Messages</a><a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Deconnexion</a></nav></aside>
<main class="main">
<div class="header"><h1>Sliders</h1><a href="index.php">Retour</a></div>
<?php if($message):?><div class="alert"><?=$message?></div><?php endif;?>
<div class="card"><h2><?=$edit?'Modifier':'Ajouter'?></h2>
<form method="POST" enctype="multipart/form-data">
<?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><input type="hidden" name="image_actuelle" value="<?=$edit['image']??''?>"><?php endif;?>
<div class="form-row"><div class="fg"><label>Titre</label><input type="text" name="titre" class="fc" value="<?=htmlspecialchars($edit['titre']??'')?>"></div><div class="fg"><label>Sous-titre</label><input type="text" name="sous_titre" class="fc" value="<?=htmlspecialchars($edit['sous_titre']??'')?>"></div></div>
<div class="form-row"><div class="fg"><label>Lien</label><input type="text" name="lien" class="fc" value="<?=htmlspecialchars($edit['lien']??'')?>"></div><div class="fg"><label>Texte bouton</label><input type="text" name="texte_bouton" class="fc" value="<?=htmlspecialchars($edit['texte_bouton']??'')?>"></div></div>
<div class="form-row"><div class="fg"><label>Image</label><input type="file" name="image" class="fc" accept="image/*"></div><div class="fg"><label style="display:inline"><input type="checkbox" name="actif" <?=($edit['actif']??1)?'checked':''?>> Actif</label></div></div>
<?php if($edit&&$edit['image']):?><p>Image: <img src="../<?=$edit['image']?>" style="height:60px"></p><?php endif;?>
<button class="btn btn-p">Enregistrer</button> <?php if($edit):?><a href="sliders.php" class="btn btn-s">Annuler</a><?php endif;?>
</form></div>
<div class="card"><h2>Sliders (<?=count($sliders)?>)</h2>
<?php if($sliders):?><table><tr><th>Image</th><th>Titre</th><th>Statut</th><th>Actions</th></tr>
<?php foreach($sliders as $s):?><tr>
<td><?=$s['image']?'<img src="../'.$s['image'].'" class="thumb">':'-'?></td>
<td><b><?=htmlspecialchars($s['titre']??'Sans titre')?></b><br><small><?=htmlspecialchars($s['sous_titre']??'')?></small></td>
<td><span class="badge <?=$s['actif']?'b-ok':'b-off'?>"><?=$s['actif']?'Actif':'Inactif'?></span></td>
<td><a href="?toggle=<?=$s['id']?>" class="btn btn-<?=$s['actif']?'s':'ok'?> btn-sm"><i class="fas fa-<?=$s['actif']?'eye-slash':'eye'?>"></i></a> <a href="?modifier=<?=$s['id']?>" class="btn btn-p btn-sm"><i class="fas fa-edit"></i></a> <a href="?supprimer=<?=$s['id']?>" class="btn btn-d btn-sm" onclick="return confirm('OK?')"><i class="fas fa-trash"></i></a></td>
</tr><?php endforeach;?></table>
<?php else:?><p style="text-align:center;color:#999;padding:30px">Aucun slider</p><?php endif;?></div>
</main></body></html>
