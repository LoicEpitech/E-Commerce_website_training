<?php

class ControleurContact {

    public function __construct() {
        
    }

    public function showContact() {
         require Chemins::VUES . 'v_contact.inc.php';
    }
    
    public function sendMessageFromForm() {
        // if (($_POST['h-captcha-response']) == null) {
        //     VariablesGlobales::$theErrors['hcaptcha_not_solved_fail'] =  "Robot verification failed, please solve the captcha.";
        // }
        // else {
        //     if (GestionCaptcha::verifyCaptcha())
             {
                GestionEmail::sendMailContact($_POST['contact_name'], $_POST['contact_email'] , $_POST['contact_message'], "st2delghabra@gmail.com");
                VariablesGlobales::$theSuccesses['send_email_succes'] = "Votre message a été envoyé, vous recevrez généralement une réponse dans les 24 heures.";
            // } else {
            //     VariablesGlobales::$theErrors['hcaptcha_fail'] =  "Robot verification failed, please try again.";
            // }
        }
        require Chemins::VUES . 'v_contact.inc.php';
    }
    
    
}

?>