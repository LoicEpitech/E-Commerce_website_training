<?php
require_once '../../configs/chemins.class.php';
require_once '../../' . Chemins::CONFIGS . 'mysql_config.class.php';
require_once '../../' . Chemins::MODELES . 'gestion_boutique.class.php';
require_once '../../' . Chemins::LIBS . 'utils.class.php';
require_once '../../' . Chemins::CONFIGS . 'variables_globales.class.php';
if (isset($_GET['term'])) {
    $term = $_GET['term'];
    $result = GestionBoutique::getMailProposition($_GET['term']);
    // retourne le nombre d ocurence trouver \\
    
    if(isset($result) && $result != "") {
        foreach ($result as $row) {
            echo "<div>" . htmlspecialchars($_GET['term2'].'@'. $row['nameService']) . "</div>";
        }
    } else {
        echo json_encode(['error' => 'Aucune donnée trouvée']);
    }
} else {
    echo json_encode(['error' => 'Paramètres manquants']);
}
?>