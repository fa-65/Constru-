<?php
/**
 * DECONNEXION
 * Detruit la session et redirige vers la page de connexion
 */
session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit;
?>
