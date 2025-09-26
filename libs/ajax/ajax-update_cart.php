<?php
require_once '../../configs/chemins.class.php';
require_once '../../' . Chemins::CONFIGS . 'mysql_config.class.php';
require_once '../../' . Chemins::LIBS . 'utils.class.php';
require_once '../../' . Chemins::LIBS . 'panier.class.php';
require_once '../../' . Chemins::CONFIGS . 'variables_globales.class.php';


session_start();
ob_start(); 
GestionPanier::initialiser();
if (isset($_COOKIE['login_username'])) {
    $_SESSION['login_username'] = $_COOKIE['login_username']; // Provoque une connexion automatique.
}

if (isset($_POST['idProduct']) && isset($_POST['quantity'])) {
    GestionPanier::updateQteByProduit($_POST['idProduct'], $_POST['quantity']);
    //echo json_encode(['error' => 'Aucune donnée trouvée']);
} else {
    echo json_encode(['error' => 'Paramètres manquants']);
}
?>