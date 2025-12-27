<?php
session_start();
require_once '../inc/db.php';
require_once '../inc/functions.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit; }

$message = '';
if (!is_dir('../uploads/equipe')) mkdir('../uploads/equipe', 0755, true);

if (isset($_GET['supprimer'])) { 
    supprimerMembre($pdo, (int)$_GET['supprimer']); 
    $message = "Supprime"; 
}

// La fonction supprimerMembre 
if (!function_exists('supprimerMembre')) {
    function supprimerMembre($pdo, $id) {
        // Supprimer la photo associée si elle existe
        $stmt = $pdo->prepare("SELECT photo FROM equipe WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['photo']) && file_exists('../' . $row['photo'])) {
            unlink('../' . $row['photo']);
        }
        // Supprimer le membre de la base de données
        $stmt = $pdo->prepare("DELETE FROM equipe WHERE id = ?");
        $stmt->execute([$id]);
    }
}

// Fonction pour modifier un membre
if (!function_exists('modifierMembre')) {
    function modifierMembre($pdo, $id, $data) {
        $sql = "UPDATE equipe SET nom = :nom, poste = :poste, email = :email, telephone = :telephone, linkedin = :linkedin, twitter = :twitter, facebook = :facebook, bio = :bio, ordre = :ordre, photo = :photo WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $data['id'] = $id;
        $stmt->execute($data);
    }
}

// Fonction pour ajouter un membre
if (!function_exists('ajouterMembre')) {
    function ajouterMembre($pdo, $data) {
        $sql = "INSERT INTO equipe (nom, poste, email, telephone, linkedin, twitter, facebook, bio, ordre, photo) VALUES (:nom, :poste, :email, :telephone, :linkedin, :twitter, :facebook, :bio, :ordre, :photo)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
    }
}

if (!function_exists('uploadImage')) {
    function uploadImage($file, $destDir) {
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) return false;
        $filename = uniqid('equipe_', true) . '.' . $ext;
        $target = rtrim($destDir, '/') . '/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            // Return relative path for DB storage
            return 'uploads/equipe/' . $filename;
        }
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['nom'=>$_POST['nom'],'poste'=>$_POST['poste']??'','email'=>$_POST['email']??'','telephone'=>$_POST['telephone']??'',
        'linkedin'=>$_POST['linkedin']??'','twitter'=>$_POST['twitter']??'','facebook'=>$_POST['facebook']??'',
        'bio'=>$_POST['bio']??'','ordre'=>(int)($_POST['ordre']??0),'photo'=>$_POST['photo_actuelle']??''];
    if (isset($_FILES['photo']) && $_FILES['photo']['error']===0) { $img=uploadImage($_FILES['photo'],'../uploads/equipe/'); if($img)$data['photo']=$img; }
    if ($_POST['id']??0) modifierMembre($pdo,$_POST['id'],$data); else ajouterMembre($pdo,$data);
    $message = "OK";
}

$edit = isset($_GET['modifier']) ? getMembreById($pdo,$_GET['modifier']) : null;
// Fonction pour récupérer un membre par ID
if (!function_exists('getMembreById')) {
    function getMembreById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM equipe WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if (!function_exists('getEquipe')) {
    function getEquipe($pdo) {
        $stmt = $pdo->query("SELECT * FROM equipe ORDER BY ordre ASC, id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
$equipe = getEquipe($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Equipe - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:Segoe UI,sans-serif;background:#f5f6fa;display:flex}.sidebar{width:250px;background:#2c3e50;min-height:100vh;position:fixed}.sidebar-header{padding:20px;background:#1a252f}.sidebar-header h2{color:#fdbe33;font-size:18px}.menu-item{display:block;padding:15px 25px;color:#ecf0f1;text-decoration:none;border-left:3px solid transparent}.menu-item:hover,.menu-item.active{background:rgba(253,190,51,.1);border-left-color:#fdbe33;color:#fdbe33}.menu-item i{margin-right:10px}.main{margin-left:250px;padding:30px;flex:1}.header{background:#fff;padding:20px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between}.alert{padding:12px;border-radius:5px;margin-bottom:15px;background:#d4edda;color:#155724}.card{background:#fff;border-radius:10px;padding:20px;margin-bottom:20px}.card h2{border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:15px}.form-row{display:flex;gap:15px;flex-wrap:wrap}.form-row .fg{flex:1;min-width:150px}.fg{margin-bottom:12px}.fg label{display:block;margin-bottom:5px;font-weight:500}.fc{width:100%;padding:10px;border:1px solid #ddd;border-radius:5px}.fc:focus{border-color:#fdbe33;outline:none}textarea.fc{min-height:60px}.btn{padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;display:inline-block}.btn-p{background:#fdbe33;color:#282d32}.btn-d{background:#e74c3c;color:#fff}.btn-s{background:#6c757d;color:#fff}.btn-sm{padding:6px 10px;font-size:12px}table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}th{background:#f8f9fa}.thumb{width:50px;height:50px;object-fit:cover;border-radius:50%}</style>
</head>
<body>
<aside class="sidebar"><div class="sidebar-header"><h2><i class="fas fa-building"></i> Constru</h2></div>
<nav><a href="index.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a><a href="services.php" class="menu-item"><i class="fas fa-cogs"></i> Services</a><a href="projets.php" class="menu-item"><i class="fas fa-project-diagram"></i> Projets</a><a href="equipe.php" class="menu-item active"><i class="fas fa-users"></i> Equipe</a><a href="temoignages.php" class="menu-item"><i class="fas fa-comments"></i> Temoignages</a><a href="sliders.php" class="menu-item"><i class="fas fa-images"></i> Sliders</a><a href="messages.php" class="menu-item"><i class="fas fa-envelope"></i> Messages</a><a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Deconnexion</a></nav></aside>
<main class="main">
<div class="header"><h1>Equipe</h1><a href="index.php">Retour</a></div>
<?php if($message):?><div class="alert"><?=$message?></div><?php endif;?>
<div class="card"><h2><?=$edit?'Modifier':'Ajouter'?></h2>
<form method="POST" enctype="multipart/form-data">
<?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><input type="hidden" name="photo_actuelle" value="<?=$edit['photo']??''?>"><?php endif;?>
<div class="form-row"><div class="fg"><label>Nom*</label><input type="text" name="nom" class="fc" required value="<?=htmlspecialchars($edit['nom']??'')?>"></div><div class="fg"><label>Poste</label><input type="text" name="poste" class="fc" value="<?=htmlspecialchars($edit['poste']??'')?>"></div><div class="fg"><label>Ordre</label><input type="number" name="ordre" class="fc" value="<?=$edit['ordre']??0?>"></div></div>
<div class="form-row"><div class="fg"><label>Email</label><input type="email" name="email" class="fc" value="<?=htmlspecialchars($edit['email']??'')?>"></div><div class="fg"><label>Telephone</label><input type="text" name="telephone" class="fc" value="<?=htmlspecialchars($edit['telephone']??'')?>"></div><div class="fg"><label>Photo</label><input type="file" name="photo" class="fc" accept="image/*"></div></div>
<div class="form-row"><div class="fg"><label>LinkedIn</label><input type="url" name="linkedin" class="fc" value="<?=htmlspecialchars($edit['linkedin']??'')?>"></div><div class="fg"><label>Twitter</label><input type="url" name="twitter" class="fc" value="<?=htmlspecialchars($edit['twitter']??'')?>"></div><div class="fg"><label>Facebook</label><input type="url" name="facebook" class="fc" value="<?=htmlspecialchars($edit['facebook']??'')?>"></div></div>
<div class="fg"><label>Bio</label><textarea name="bio" class="fc"><?=htmlspecialchars($edit['bio']??'')?></textarea></div>
<?php if($edit&&$edit['photo']):?><p>Photo: <img src="../<?=$edit['photo']?>" style="height:50px;border-radius:50%"></p><?php endif;?>
<button class="btn btn-p">Enregistrer</button> <?php if($edit):?><a href="equipe.php" class="btn btn-s">Annuler</a><?php endif;?>
</form></div>
<div class="card"><h2>Membres (<?=count($equipe)?>)</h2>
<?php if($equipe):?><table><tr><th>Photo</th><th>Nom</th><th>Poste</th><th>Actions</th></tr>
<?php foreach($equipe as $m):?><tr><td><?=$m['photo']?'<img src="../'.$m['photo'].'" class="thumb">':'-'?></td><td><b><?=htmlspecialchars($m['nom'])?></b></td><td><?=$m['poste']??'-'?></td><td><a href="?modifier=<?=$m['id']?>" class="btn btn-p btn-sm"><i class="fas fa-edit"></i></a> <a href="?supprimer=<?=$m['id']?>" class="btn btn-d btn-sm" onclick="return confirm('OK?')"><i class="fas fa-trash"></i></a></td></tr><?php endforeach;?></table>
<?php else:?><p style="text-align:center;color:#999;padding:30px">Aucun</p><?php endif;?></div>
</main></body></html>
