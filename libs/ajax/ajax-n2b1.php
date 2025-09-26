<?php
require_once '../../configs/chemins.class.php';
require_once '../../' . Chemins::CONFIGS . 'mysql_config.class.php';
require_once '../../' . Chemins::MODELES . 'gestion_boutique.class.php';
require_once '../../' . Chemins::LIBS . 'utils.class.php';
require_once '../../' . Chemins::CONFIGS . 'variables_globales.class.php';

if (isset($_POST['id']) && isset($_POST['tableName']) && isset($_POST['idName']) ) {
    $result = GestionBoutique::getTupleByTableAndId($_POST['tableName'], $_POST['idName'], $_POST['id']);
    if(isset($result) && $result != "") {
        echo json_encode($result); // Encodez la ligne comme JSON
    } else {
        echo json_encode(['error' => 'Aucune donnée trouvée']);
    }
} else {
    echo json_encode(['error' => 'Paramètres manquants']);
}
?>