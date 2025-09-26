<?php
require_once '../../configs/chemins.class.php';
require_once '../../' . Chemins::CONFIGS . 'mysql_config.class.php';
require_once '../../' . Chemins::MODELES . 'gestion_ps.class.php';
require_once '../../' . Chemins::LIBS . 'utils.class.php';
require_once '../../' . Chemins::CONFIGS . 'variables_globales.class.php';
if (isset($_POST['elementVerif']) && isset($_POST['typeverif'])) {

    $result = GestionFonctionStocker::verifSiEmailOrPseudoExisteByFS($_POST['elementVerif'], $_POST['typeverif']);
    // retourne le nombre d ocurence trouver \\
    
    if(isset($result) && $result != "") {
        echo json_encode($result); // Encodez la ligne comme JSON
    } else {
        echo json_encode(['error' => 'Aucune donnée trouvée']);
    }
} else {
    echo json_encode(['error' => 'Paramètres manquants']);
}
?>