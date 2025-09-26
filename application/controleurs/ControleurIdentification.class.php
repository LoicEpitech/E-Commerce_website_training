<?php

class ControleurIdentification {

    public function __construct() {
        
    }

    public function showLogin() {
        require Chemins::VUES . 'v_login.inc.php';
    }
    
    public function showRegister() {
        require Chemins::VUES . 'v_register.inc.php';
    }
    
    public function showForgotPassword() {
        require Chemins::VUES . 'v_forgot_password.inc.php';
    }
    
    public function checkConnection() {
        if (GestionBoutique::isRegistered($_POST['login_username'], $_POST['login_password'])) // Si la méthode retourne "true"
        {
            $_SESSION['login_username'] = $_POST['login_username'];
            $_SESSION['id_user'] = GestionBoutique::getUtilisateurId($_SESSION['login_username']);

            if (isset($_POST['remember']))
            {
                setcookie('login_username', $_SESSION['login_username'], time() + 7*24*3600, null, null, false, true); // Le cookie sera sauvegardé pendant une semaine
                
            }
            if (GestionBoutique::isAdminOK($_POST['login_username'], $_POST['login_password'])) {
                $_SESSION['is_admin'] = "yes";
                if (isset($_POST['remember'])) {
                    setcookie('is_admin', $_SESSION['is_admin'], time() + 7*24*3600, null, null, false, true);
                }
                header("Location:index.php");
            }
            else {
                header("Location:index.php");
                // require Chemins::VUES_UTILISATEUR . 'v_index_utilisateur.inc.php';
            }
        }
        else
        {
            VariablesGlobales::$theErrors['wrong_password'] = "Nom d'utilisateur ou mot de passe invalide !";
            require Chemins::VUES . 'v_login.inc.php';
        }
    }
    
    public function checkOtpCode() {
        if (GestionBoutique::checkOtpCode($_SESSION['forgot_email'], $_POST['check_otp_code'])) {
            require Chemins::VUES . 'v_reset_password.inc.php';
        } else {
            VariablesGlobales::$theErrors['wrong_otp_code'] = "Le code OTP saisi n'est pas valide.";
            require Chemins::VUES . 'v_check_otp.inc.php';
        }
    }
    
    public function logOff() { 
        // Suppression des variables de session et de la session
        $_SESSION = array(); // Initialise le tableau de session vide, donc à 0
        session_destroy(); // Destruction de la session en cours
        setcookie('login_username', ''); // Suppression du cookie login_username en effaçant son contenu.
        setcookie('is_admin', '');
        header("Location:index.php"); // Redirige vers l'index
    }
    
    public function registerUser() {
        // if (GestionCaptcha::verifyCaptcha()) {
            GestionBoutique::insertUtilisateur($_POST['register_username'], $_POST['register_password'], $_POST['register_last_name'], $_POST['register_name'], $_POST['register_email'], $_POST['register_phone_number'], $_POST['register_address'], $_POST['register_zip_code'], $_POST['register_city']);
            require Chemins::VUES.'v_register_succes.inc.php';
            //VariablesGlobales::$theSuccesses['register_succes'] = "Vous avez été enregistré, vous pouvez maintenant vous connecter au site.";
        // } else {
        //     VariablesGlobales::$theErrors['hcaptcha_fail'] =  "La vérification anti-robot a échoué, veuillez réessayer.";
        // }
    }
    
    public function resetPassword() {
        if($_POST['reset_password'] == $_POST['reset_password_confirm']) {
            GestionBoutique::updatePasswordUtilisateur($_SESSION['forgot_email'], $_POST['reset_password']);
            VariablesGlobales::$theSuccesses['succes_reset_password'] = "Votre mot de passe a été modifié.";
            require Chemins::VUES . 'v_reset_password.inc.php';
            GestionBoutique::updateOtpCodeUtilisateur(0, $_SESSION['forgot_email']);
        }
        else {
            VariablesGlobales::$theErrors['wrong_password'] = "Les deux mots de passe ne sont pas identiques, veuillez vérifier.";
            require Chemins::VUES . 'v_reset_password.inc.php';
        }
    }
    
    public function forgotPassword() {
        if(GestionBoutique::emailExist($_POST['forgot_email'])) {
            $_SESSION['forgot_email'] = $_POST['forgot_email'];
            $otpCode = rand(999999, 111111);
            GestionEmail::sendMailReset($_POST['forgot_email'], $otpCode);
            GestionBoutique::updateOtpCodeUtilisateur($otpCode, $_POST['forgot_email']);
            require Chemins::VUES . 'v_check_otp.inc.php';
            }
        else {
            VariablesGlobales::$theErrors['wrong_email'] = "L'adresse e-mail que vous avez saisie ne correspond à aucun compte.";
            require Chemins::VUES . 'v_forgot_password.inc.php';
        }
    }
   
    
}

?>