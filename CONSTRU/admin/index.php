<?php
session_start();
require('../inc/db.php');

// Vérification de l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Récupération des statistiques
$stats = [];

// Nombre de projets
$stmt = $pdo->query("SELECT COUNT(*) as total FROM projets");
$stats['projets'] = $stmt->fetch()['total'];

// Nombre de messages non lus
$stmt = $pdo->query("SELECT COUNT(*) as total FROM messages_contact WHERE lu = 0");
$stats['messages_non_lus'] = $stmt->fetch()['total'];

// Nombre de temoignages en attente
$stmt = $pdo->query("SELECT COUNT(*) as total FROM temoignages WHERE approuve = 0");
$stats['temoignages_attente'] = $stmt->fetch()['total'];

// Statistiques supplementaires
$stmt = $pdo->query("SELECT COUNT(*) as total FROM services");
$stats['services'] = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM equipe");
$stats['equipe'] = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM sliders WHERE actif = 1");
$stats['sliders_actifs'] = $stmt->fetch()['total'];

// Derniers messages
$stmt = $pdo->query("SELECT * FROM messages_contact ORDER BY date_envoi DESC LIMIT 5");
$derniers_messages = $stmt->fetchAll();

// Derniers temoignages en attente
$stmt = $pdo->query("SELECT * FROM temoignages WHERE approuve = 0 ORDER BY id DESC LIMIT 5");
$temoignages_attente = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Constru</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            display: flex;
        }
        .sidebar {
            width: 260px;
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
        }
        .sidebar-header {
            padding: 25px 20px;
            background: #1a252f;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-header h2 {
            font-size: 24px;
            color: #3498db;
        }
        .sidebar-menu {
            padding: 20px 0;
        }
        .menu-item {
            padding: 15px 25px;
            color: #ecf0f1;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .menu-item:hover, .menu-item.active {
            background: rgba(52, 152, 219, 0.1);
            border-left-color: #3498db;
            color: #3498db;
        }
        .menu-item i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #3498db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        .stat-icon.blue { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-icon.green { background: linear-gradient(135deg, #2ecc71, #27ae60); }
        .stat-icon.orange { background: linear-gradient(135deg, #e67e22, #d35400); }
        .stat-icon.purple { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        .stat-icon.red { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .stat-icon.teal { background: linear-gradient(135deg, #1abc9c, #16a085); }
        .stat-info h3 {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .stat-info p {
            color: #7f8c8d;
            font-size: 14px;
        }
        .content-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .content-section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }
        .message-item, .temoignage-item {
            padding: 15px;
            border: 1px solid #ecf0f1;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        .message-item:hover, .temoignage-item:hover {
            background: #f8f9fa;
            border-color: #3498db;
        }
        .message-item.unread {
            background: #e3f2fd;
            border-left: 4px solid #3498db;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .message-name {
            font-weight: bold;
            color: #2c3e50;
        }
        .message-date {
            color: #7f8c8d;
            font-size: 12px;
        }
        .message-subject {
            color: #3498db;
            font-weight: 500;
            margin-bottom: 5px;
        }
        .message-text {
            color: #555;
            font-size: 14px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge.unread {
            background: #e74c3c;
            color: white;
        }
        .badge.pending {
            background: #f39c12;
            color: white;
        }
        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s;
            margin-right: 5px;
        }
        .action-btn.view {
            background: #3498db;
            color: white;
        }
        .action-btn.view:hover {
            background: #2980b9;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-building"></i> Constru Admin</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="index.php" class="menu-item active">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
            <a href="services.php" class="menu-item">
                <i class="fas fa-cogs"></i>
                <span>Services</span>
            </a>
            <a href="projets.php" class="menu-item">
                <i class="fas fa-project-diagram"></i>
                <span>Projets</span>
            </a>
            <a href="equipe.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Équipe</span>
            </a>
            <a href="temoignages.php" class="menu-item">
                <i class="fas fa-comments"></i>
                <span>Témoignages</span>
                <?php if ($stats['temoignages_attente'] > 0): ?>
                    <span class="badge pending" style="margin-left: auto;"><?php echo $stats['temoignages_attente']; ?></span>
                <?php endif; ?>
            </a>
            <a href="sliders.php" class="menu-item">
                <i class="fas fa-images"></i>
                <span>Sliders</span>
            </a>
            <a href="messages.php" class="menu-item">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
                <?php if ($stats['messages_non_lus'] > 0): ?>
                    <span class="badge unread" style="margin-left: auto;"><?php echo $stats['messages_non_lus']; ?></span>
                <?php endif; ?>
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1>Tableau de Bord</h1>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['user_nom'], 0, 1)); ?>
                </div>
                <div>
                    <div style="font-weight: 500; color: #2c3e50;"><?php echo htmlspecialchars($_SESSION['user_nom']); ?></div>
                    <div style="font-size: 12px; color: #7f8c8d;">Administrateur</div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['projets']; ?></h3>
                    <p>Projets</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['messages_non_lus']; ?></h3>
                    <p>Messages Non Lus</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['temoignages_attente']; ?></h3>
                    <p>Témoignages en Attente</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-cogs"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['services']; ?></h3>
                    <p>Services</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['equipe']; ?></h3>
                    <p>Membres Équipe</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon teal">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $stats['sliders_actifs']; ?></h3>
                    <p>Sliders Actifs</p>
                </div>
            </div>
        </div>

        <div class="content-section">
            <h2><i class="fas fa-envelope"></i> Derniers Messages</h2>
            <?php if (count($derniers_messages) > 0): ?>
                <?php foreach ($derniers_messages as $message): ?>
                    <div class="message-item <?php echo $message['lu'] == 0 ? 'unread' : ''; ?>">
                        <div class="message-header">
                            <span class="message-name">
                                <?php echo htmlspecialchars($message['nom']); ?>
                                <?php if ($message['lu'] == 0): ?>
                                    <span class="badge unread">Non lu</span>
                                <?php endif; ?>
                            </span>
                            <span class="message-date">
                                <i class="far fa-clock"></i> 
                                <?php echo date('d/m/Y H:i', strtotime($message['date_envoi'])); ?>
                            </span>
                        </div>
                        <div class="message-subject"><?php echo htmlspecialchars($message['sujet']); ?></div>
                        <div class="message-text">
                            <?php echo htmlspecialchars(substr($message['message'], 0, 150)); ?>
                            <?php echo strlen($message['message']) > 150 ? '...' : ''; ?>
                        </div>
                        <div style="margin-top: 10px;">
                            <a href="messages.php?id=<?php echo $message['id']; ?>" class="action-btn view">
                                <i class="fas fa-eye"></i> Voir Détails
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="messages.php" class="action-btn view">Voir Tous les Messages</a>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucun message pour le moment</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if (count($temoignages_attente) > 0): ?>
        <div class="content-section">
            <h2><i class="fas fa-clock"></i> Témoignages en Attente d'Approbation</h2>
            <?php foreach ($temoignages_attente as $temoignage): ?>
                <div class="temoignage-item">
                    <div class="message-header">
                        <span class="message-name">
                            <?php echo htmlspecialchars($temoignage['nom']); ?>
                            <span class="badge pending">En attente</span>
                        </span>
                    </div>
                    <div style="color: #7f8c8d; font-size: 13px; margin-bottom: 8px;">
                        <?php echo htmlspecialchars($temoignage['poste']); ?> 
                        <?php if ($temoignage['entreprise']): ?>
                            - <?php echo htmlspecialchars($temoignage['entreprise']); ?>
                        <?php endif; ?>
                    </div>
                    <div class="message-text">
                        <?php echo htmlspecialchars(substr($temoignage['message'], 0, 150)); ?>
                        <?php echo strlen($temoignage['message']) > 150 ? '...' : ''; ?>
                    </div>
                    <div style="margin-top: 10px;">
                        <a href="temoignages.php" class="action-btn view">
                            <i class="fas fa-check"></i> Gérer
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div style="text-align: center; margin-top: 20px;">
                <a href="temoignages.php" class="action-btn view">Voir Tous les Témoignages</a>
            </div>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>