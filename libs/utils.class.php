<?php

/**
 * Classe regroupant des fonctions/méthodes utilitaires.
 */
class Utils {
    
    /**
     * Retourne l'URI de la page précédente.
     * @return string URI
     */
    public static function getPreviousURI() {
        $URI = "Location: " . $_SERVER['HTTP_REFERER'];
        return $URI;
    }
}

?>

