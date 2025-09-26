<?php

class ControleurAdmin
{
    public function __construct()
    {
        // Démarrer la session si elle n'est pas déjà démarrée
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showIndexAdmin() {
        if (!isset($_SESSION['is_admin'])) {
            require Chemins::VUES . 'v_error_403.inc.php';
        }
        else {
            VariablesGlobales::$theTables = GestionBoutique::getNomTables();
            require Chemins::VUES_ADMIN . 'v_index_admin.inc.php';
        }
    }

    public function showFromTable()
    {
        if (isset($_REQUEST['tableName'])) {
            $_SESSION['tableName'] = $_REQUEST['tableName']; // Stocker le nom de la table dans la session
            VariablesGlobales::$theFields = GestionBoutique::getNomChampsByTable($_REQUEST['tableName']);
            VariablesGlobales::$theOccurrences = GestionBoutique::getLesTuplesByTable($_REQUEST['tableName']);
            require Chemins::VUES_ADMIN . 'v_show_table.inc.php';
        } else {
            VariablesGlobales::$theErrors[] = "Nom de table manquant.";
            require_once("application/vues/v_admin_error.php");
        }
    }

    public function deleteFromTable()
    {
        if (isset($_REQUEST['tableName'])) {
            $_SESSION['tableName'] = $_REQUEST['tableName']; // Stocker le nom de la table dans la session
            VariablesGlobales::$theFields = GestionBoutique::getNomChampsByTable($_REQUEST['tableName']);
            VariablesGlobales::$theOccurrences = GestionBoutique::getLesTuplesByTable($_REQUEST['tableName']);
            VariablesGlobales::$theFieldsPrimaryKey = GestionBoutique::getNomAttributsClePrimaire($_REQUEST['tableName']);
            require Chemins::VUES_ADMIN . 'v_delete_table.inc.php';
        } else {
            VariablesGlobales::$theErrors[] = "Nom de table manquant.";
            require_once("application/vues/v_admin_error.php");
        }
    }

    public function addFromTable()
    {
        if (isset($_REQUEST['tableName'])) {
            $_SESSION['tableName'] = $_REQUEST['tableName']; // Stocker le nom de la table dans la session
            VariablesGlobales::$theFields = GestionBoutique::getNomChampsByTable($_REQUEST['tableName']);
            VariablesGlobales::$theOccurrences = GestionBoutique::getLesTuplesByTable($_REQUEST['tableName']);
            VariablesGlobales::$theFieldsPrimaryKey = GestionBoutique::getNomAttributsClePrimaire($_REQUEST['tableName']);
            require Chemins::VUES_ADMIN . 'v_add_table.inc.php';
        } else {
            VariablesGlobales::$theErrors[] = "Nom de table manquant.";
            require_once("application/vues/v_admin_error.php");
        }
    }

    public function deleteOccurence()
    {
        if (isset($_POST['choicePrimaryKey'], $_SESSION['tableName'], $_SESSION['theFieldPrimaryKey'])) {
            GestionBoutique::deleteByTable($_POST['choicePrimaryKey'], $_SESSION['tableName'], $_SESSION['theFieldPrimaryKey']);
            echo "<script>location.reload();</script>";
            header("Location: " . Utils::getPreviousURI());
            exit;
        } else {
            VariablesGlobales::$theErrors[] = "Données manquantes pour la suppression.";
            require_once("application/vues/v_admin_error.php");
        }
    }

    public function addOccurence()
    {
        if (isset($_SESSION['tableName'])) {
            $lesValeurs = "";
            for ($i = 0; $i < GestionBoutique::getNbColumnByTable("noro1", $_SESSION['tableName']); $i++) {
                if (isset($_POST['attribut' . $i])) {
                    if (is_string($_POST['attribut' . $i])) {
                        $lesValeurs .= "'" . $_POST['attribut' . $i] . "',";
                    } else {
                        $lesValeurs .= $_POST['attribut' . $i] . ",";
                    }
                }
            }
            $lesValeurs = rtrim($lesValeurs, ","); // Supprimer la dernière virgule
            GestionBoutique::addByTable($_SESSION['tableName'], $lesValeurs);
            header("Location: " . Utils::getPreviousURI());
            exit;
        } else {
            VariablesGlobales::$theErrors[] = "Nom de table manquant.";
            require_once("application/vues/v_admin_error.php");
        }
    }

    public function updateFromTable() {
        VariablesGlobales::$theFields = GestionBoutique::getNomChampsByTable($_REQUEST['tableName']);
        VariablesGlobales::$theOccurrences = GestionBoutique::getLesTuplesByTable($_REQUEST['tableName']);
        VariablesGlobales::$theFieldsPrimaryKey = GestionBoutique::getNomAttributsClePrimaire($_REQUEST['tableName']);
        //2.0
        VariablesGlobales::$theFieldsName = GestionBoutique::getNomAttributsLibelleIfExist($_REQUEST['tableName']);
        if (VariablesGlobales::$theFieldsName != "none") 
        {
            VariablesGlobales::$theFieldsNameValues = GestionBoutique::getElemByNomAttributsLibelle($_REQUEST['tableName'], VariablesGlobales::$theFieldsName);
        }
        //2.0
        require Chemins::VUES_ADMIN . 'v_modifier_table_inc.php';
    }

    public function updateOccurence() { // sert au update action \

        $dictionnaireAtribut = json_decode($_POST['dictionnaireAtribut'], true);
        $dictionnaireAtributValues = [];
        $indexE = 0;
        foreach($dictionnaireAtribut as $unNomAtribut) {
            $namPost = "attribut". $indexE;
            if (isset($_POST[$namPost])) {
                $dictionnaireAtributValues[$unNomAtribut] = htmlspecialchars($_POST[$namPost], ENT_QUOTES, 'UTF-8');
            }
            $indexE++;
        }
        GestionBoutique::updateByTableById($_SESSION['tableName'], $_POST['primaryAtribut'], $dictionnaireAtribut, $dictionnaireAtributValues, $_POST['primaryAtributValues']);
        header(Utils::getPreviousURI());
    }



    
}