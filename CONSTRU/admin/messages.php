<?php
/**
 * GESTION DES MESSAGES DE CONTACT
 * Affichage, lecture et suppression des messages
 */
session_start();
require_once '../inc/db.php';
require_once '../inc/functions.php';

// fonction marquerMessageLu
if (!function_exists('marquerMessageLu')) {
    function marquerMessageLu($pdo, $id) {
        $stmt = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?");
        $stmt->execute([$id]);
    }
}

// fonction supprimerMessage
if (!function_exists('supprimerMessage')) {
    function supprimerMessage($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$id]);
    }
}

// fonction getMessageById
if (!function_exists('getMessageById')) {
    function getMessageById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// fonction getMessages
if (!function_exists('getMessages')) {
    function getMessages($pdo) {
        $stmt = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: login.php'); exit; }

$message = '';

// Marquer comme lu
if (isset($_GET['lu'])) {
    marquerMessageLu($pdo, (int)$_GET['lu']);
    $message = "Message marque comme lu";
}

// Suppression
if (isset($_GET['supprimer'])) {
    supprimerMessage($pdo, (int)$_GET['supprimer']);
    $message = "Message supprime";
}

// Voir un message
$voir = isset($_GET['voir']) ? getMessageById($pdo, $_GET['voir']) : null;
if ($voir && !$voir['lu']) {
    marquerMessageLu($pdo, $voir['id']);
}

$messages_list = getMessages($pdo);
$non_lus = count(array_filter($messages_list, fn($m) => !$m['lu']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}body{font-family:Segoe UI,sans-serif;background:#f5f6fa;display:flex}
        .sidebar{width:250px;background:#2c3e50;min-height:100vh;position:fixed}.sidebar-header{padding:20px;background:#1a252f}
        .sidebar-header h2{color:#fdbe33;font-size:18px}.menu-item{display:block;padding:15px 25px;color:#ecf0f1;text-decoration:none;border-left:3px solid transparent}
        .menu-item:hover,.menu-item.active{background:rgba(253,190,51,.1);border-left-color:#fdbe33;color:#fdbe33}.menu-item i{margin-right:10px}
        .main{margin-left:250px;padding:30px;flex:1}.header{background:#fff;padding:20px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center}
        .alert{padding:12px;border-radius:5px;margin-bottom:15px;background:#d4edda;color:#155724}
        .card{background:#fff;border-radius:10px;padding:20px;margin-bottom:20px}.card h2{border-bottom:2px solid #eee;padding-bottom:10px;margin-bottom:15px}
        .btn{padding:10px 18px;border:none;border-radius:5px;cursor:pointer;text-decoration:none;display:inline-block}
        .btn-p{background:#fdbe33;color:#282d32}.btn-d{background:#e74c3c;color:#fff}.btn-s{background:#6c757d;color:#fff}.btn-ok{background:#28a745;color:#fff}.btn-sm{padding:6px 10px;font-size:12px}
        table{width:100%;border-collapse:collapse}th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}th{background:#f8f9fa}
        .badge{padding:3px 8px;border-radius:10px;font-size:11px}.b-ok{background:#d4edda;color:#155724}.b-new{background:#fff3cd;color:#856404}
        .non-lu{background:#fffbe6}.msg-detail{background:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px}
        .msg-detail h3{margin-bottom:15px;color:#2c3e50}.msg-meta{color:#666;font-size:14px;margin-bottom:15px}
        .msg-content{background:#fff;padding:15px;border-radius:5px;border-left:4px solid #fdbe33;line-height:1.6}
        .count-badge{background:#e74c3c;color:#fff;padding:2px 8px;border-radius:10px;font-size:12px;margin-left:5px}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header"><h2><i class="fas fa-building"></i> Constru</h2></div>
    <nav>
        <a href="index.php" class="menu-item"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="services.php" class="menu-item"><i class="fas fa-cogs"></i> Services</a>
        <a href="projets.php" class="menu-item"><i class="fas fa-project-diagram"></i> Projets</a>
        <a href="equipe.php" class="menu-item"><i class="fas fa-users"></i> Equipe</a>
        <a href="temoignages.php" class="menu-item"><i class="fas fa-comments"></i> Temoignages</a>
        <a href="sliders.php" class="menu-item"><i class="fas fa-images"></i> Sliders</a>
        <a href="messages.php" class="menu-item active"><i class="fas fa-envelope"></i> Messages<?php if($non_lus):?><span class="count-badge"><?=$non_lus?></span><?php endif;?></a>
        <a href="logout.php" class="menu-item"><i class="fas fa-sign-out-alt"></i> Deconnexion</a>
    </nav>
</aside>
<main class="main">
    <div class="header">
        <h1><i class="fas fa-envelope"></i> Messages de Contact</h1>
        <div>
            <span class="badge b-new"><?=$non_lus?> non lu(s)</span>
            <a href="index.php" class="btn btn-s btn-sm">Retour</a>
        </div>
    </div>
    <?php if($message):?><div class="alert"><?=$message?></div><?php endif;?>

    <?php if($voir):?>
    <div class="card">
        <h2><i class="fas fa-envelope-open"></i> Message de <?=htmlspecialchars($voir['nom'])?></h2>
        <div class="msg-detail">
            <div class="msg-meta">
                <p><strong>De:</strong> <?=htmlspecialchars($voir['nom'])?> &lt;<?=htmlspecialchars($voir['email'])?>&gt;</p>
                <?php if($voir['telephone']):?><p><strong>Tel:</strong> <?=htmlspecialchars($voir['telephone'])?></p><?php endif;?>
                <p><strong>Sujet:</strong> <?=htmlspecialchars($voir['sujet'] ?: 'Sans sujet')?></p>
                <p><strong>Date:</strong> <?=isset($voir['date_envoi']) ? date('d/m/Y H:i', strtotime($voir['date_envoi'])) : 'N/A'?></p>
            </div>
            <div class="msg-content">
                <?=nl2br(htmlspecialchars($voir['message']))?>
            </div>
        </div>
        <a href="messages.php" class="btn btn-s"><i class="fas fa-arrow-left"></i> Retour a la liste</a>
        <a href="mailto:<?=htmlspecialchars($voir['email'])?>" class="btn btn-p"><i class="fas fa-reply"></i> Repondre</a>
        <a href="?supprimer=<?=$voir['id']?>" class="btn btn-d" onclick="return confirm('Supprimer ce message?')"><i class="fas fa-trash"></i> Supprimer</a>
    </div>
    <?php endif;?>

    <div class="card">
        <h2>Tous les Messages (<?=count($messages_list)?>)</h2>
        <?php if($messages_list):?>
        <table>
            <tr><th>Statut</th><th>Expediteur</th><th>Sujet</th><th>Date</th><th>Actions</th></tr>
            <?php foreach($messages_list as $m):?>
            <tr class="<?=$m['lu']?'':'non-lu'?>">
                <td><span class="badge <?=$m['lu']?'b-ok':'b-new'?>"><?=$m['lu']?'Lu':'Nouveau'?></span></td>
                <td>
                    <strong><?=htmlspecialchars($m['nom'])?></strong><br>
                    <small><?=htmlspecialchars($m['email'])?></small>
                </td>
                <td><?=htmlspecialchars($m['sujet'] ?: 'Sans sujet')?></td>
                <td><?=isset($m['date_envoi']) ? date('d/m/Y H:i', strtotime($m['date_envoi'])) : 'N/A'?></td>
                <td>
                    <a href="?voir=<?=$m['id']?>" class="btn btn-p btn-sm"><i class="fas fa-eye"></i></a>
                    <?php if(!$m['lu']):?><a href="?lu=<?=$m['id']?>" class="btn btn-ok btn-sm" title="Marquer lu"><i class="fas fa-check"></i></a><?php endif;?>
                    <a href="?supprimer=<?=$m['id']?>" class="btn btn-d btn-sm" onclick="return confirm('Supprimer?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach;?>
        </table>
        <?php else:?>
        <p style="text-align:center;color:#999;padding:40px"><i class="fas fa-inbox" style="font-size:48px;display:block;margin-bottom:15px"></i>Aucun message pour le moment</p>
        <?php endif;?>
    </div>
</main>
</body>
</html>
