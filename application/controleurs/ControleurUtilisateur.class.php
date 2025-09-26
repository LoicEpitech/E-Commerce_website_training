<?php

class ControleurUtilisateur {
            
    public function __construct() {
        
    }

    public function showIndexUser() {
        if (!isset($_SESSION['login_username'])) {
            require Chemins::VUES . 'v_error_403.inc.php';
        }
        else {
            VariablesGlobales::$theUser = GestionBoutique::getDetailsUtilisateur($_SESSION['login_username']);
            require Chemins::VUES_UTILISATEUR . 'v_index_user.inc.php';
        }
    }
    
    public function showEditUser() {
    VariablesGlobales::$theUser = GestionBoutique::getDetailsUtilisateur($_SESSION['login_username']);
    require Chemins::VUES_UTILISATEUR . 'v_edit_user.inc.php';
    }
    
    public function showFavoriteProductUser() {
    VariablesGlobales::$theUser = GestionBoutique::getDetailsUtilisateur($_SESSION['login_username']);
    VariablesGlobales::$theFavoriteProductsUser = GestionBoutique::getFavoriteProductsUtilisateur($_SESSION['id_user']);
    require Chemins::VUES_UTILISATEUR . 'v_favorite_product_user.inc.php';
    }

    public function deleteUser() {
        VariablesGlobales::$theUser = GestionBoutique::getDetailsUtilisateur($_SESSION['login_username']);
        GestionBoutique::deleteByTable($_SESSION['id_user'], "utilisateur", "idUtilisateur");
        $_SESSION = array(); //Initialise le tableau de session vide donc à 0
        session_destroy(); //Destruction de la session en cours
        setcookie('login_username', ''); //Supression du cookie login_admin en supprimant sont contenue.
        setcookie('is_admin', '');
        header("Location:index.php"); //Redirige vers l'index
    }
    
    public function editUser() {
       GestionBoutique::updateUser($_SESSION['id_user'], $_POST['edit_last_name'], $_POST['edit_name'], $_POST['edit_username'], $_POST['edit_email'], $_POST['edit_phone_number'], $_POST['edit_address'], $_POST['edit_zip_code'], $_POST['edit_city']);
       header(Utils::getPreviousURI());
    }
}

?>