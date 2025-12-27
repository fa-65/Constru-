<?php
session_start();
require_once '../inc/db.php';
require_once '../inc/functions.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit; }

$message = '';
if (isset($_GET['approuver'])) { approuverTemoignage($pdo, (int)$_GET['approuver']); $message = "Approuve"; }
if (isset($_GET['supprimer'])) { supprimerTemoignage($pdo, (int)$_GET['supprimer']); $message = "Supprime"; }

// Definition de la fonction approuverTemoignage
if (!function_exists('approuverTemoignage')) {
	function approuverTemoignage($pdo, $id) {
		$stmt = $pdo->prepare("UPDATE temoignages SET approuve = 1 WHERE id = ?");
		$stmt->execute([$id]);
	}
}

// Definition de la fonction supprimerTemoignage
if (!function_exists('supprimerTemoignage')) {
	function supprimerTemoignage($pdo, $id) {
		$stmt = $pdo->prepare("DELETE FROM temoignages WHERE id = ?");
		$stmt->execute([$id]);
	}
}

// Definition de la fonction getAllTemoignages
if (!function_exists('getAllTemoignages')) {
	function getAllTemoignages($pdo) {
		$stmt = $pdo->query("SELECT * FROM temoignages ORDER BY id DESC");
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}

$temoignages = getAllTemoignages($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Temoignages - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:Segoe UI,sans-serif;background:#f5f6fa;display:flex}.sidebar{width:250px;background:#2c3e50;min-height:100vh;position:fixed}.sidebar-header{padding:20px;background:#1a252f}.sidebar-header h2{color:#fdbe33;font-size:18px}.menu-item{display:block;padding:15px 25px;color:#ecf0f1;text-decoration:none;border-left:3px solid transparent}.menu-item:hover,.menu-item.active{background:rgba(253,190,51,.1);border-left-color:#fdbe33;color:#fdbe33}.menu-item i{margin-right:10px}.main{margin-left:250px;padding:30px;flex:1}.header{background:#fff;padding:20px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between}.alert{padding:12px;border-radius:5px;margin-bottom:15px;background:#d4edda;color:#155724}.card{background:#fff;border-radius:10px;padding:20px;margin-bottom:20px}.card h2{border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:15px}.btn{padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;display:inline-block}.btn-p{background:#fdbe33;color:#282d32}.btn-d{background:#e74c3c;color:#fff}.btn-ok{background:#28a745;color:#fff}.btn-sm{padding:6px 10px;font-size:12px}.item{border:1px solid #eee;padding:15px;border-radius:8px;margin-bottom:10px}.item.pending{border-left:4px solid #ffc107;background:#fffbeb}.badge{padding:3px 8px;border-radius:10px;font-size:11px}.b-wait{background:#fff3cd;color:#856404}.b-ok{background:#d4edda;color:#155724}.stars{color:#fdbe33}</style>
</head>
<body>
<aside class="sidebar"><div class="sidebar-header"><h2><i class="fas fa-building"></i> Constru</h2></div>
<nav><a href="index.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a><a href="services.php" class="menu-item"><i class="fas fa-cogs"></i> Services</a><a href="projets.php" class="menu-item"><i class="fas fa-project-diagram"></i> Projets</a><a href="equipe.php" class="menu-item"><i class="fas fa-users"></i> Equipe</a><a href="temoignages.php" class="menu-item active"><i class="fas fa-comments"></i> Temoignages</a><a href="sliders.php" class="menu-item"><i class="fas fa-images"></i> Sliders</a><a href="messages.php" class="menu-item"><i class="fas fa-envelope"></i> Messages</a><a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Deconnexion</a></nav></aside>
<main class="main">
<div class="header"><h1>Temoignages</h1><a href="index.php">Retour</a></div>
<?php if($message):?><div class="alert"><?=$message?></div><?php endif;?>
<div class="card"><h2>Liste (<?=count($temoignages)?>)</h2>
<?php if($temoignages): foreach($temoignages as $t):?>
<div class="item <?=$t['approuve']?'':'pending'?>">
<div style="display:flex;justify-content:space-between;align-items:start">
<div><strong><?=htmlspecialchars($t['nom'])?></strong> <span class="badge <?=$t['approuve']?'b-ok':'b-wait'?>"><?=$t['approuve']?'Approuve':'En attente'?></span><br>
<small style="color:#666"><?=htmlspecialchars($t['poste']??'')?> <?=$t['entreprise']?' - '.$t['entreprise']:''?></small><br>
<span class="stars"><?=str_repeat('★',$t['note']??5)?><?=str_repeat('☆',5-($t['note']??5))?></span></div>
<div>
<?php if(!$t['approuve']):?><a href="?approuver=<?=$t['id']?>" class="btn btn-ok btn-sm"><i class="fas fa-check"></i></a><?php endif;?>
<a href="?supprimer=<?=$t['id']?>" class="btn btn-d btn-sm" onclick="return confirm('Supprimer?')"><i class="fas fa-trash"></i></a>
</div></div>
<p style="margin-top:10px;color:#555"><?=htmlspecialchars($t['message'])?></p>
</div>
<?php endforeach; else:?><p style="text-align:center;color:#999;padding:30px">Aucun temoignage</p><?php endif;?></div>
</main></body></html>
