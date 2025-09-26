<?php

//Classe statique, peut aussi être géré avec un singleton

class GestionPanier {

// <editor-fold defaultstate="collapsed" desc="région INITS DE PANIER">

    public static function initialiser() {
        if (!isset($_SESSION['produits'])) {
            $_SESSION['produits'] = array();
        }
        if (!isset($_SESSION['panier'])) { // Ajout pour initialiser $_SESSION['panier']
            $_SESSION['panier'] = [];
        }
    }

    public static function vider() {
        $_SESSION['produits'] = array();
    }

    public static function detruire() {
        unset($_SESSION['produits']);
    }

// </editor-fold>
// <editor-fold defaultstate="collapsed" desc="région AJOUTS / MODIFS / SUPRESSION">

    public static function ajouterProduit($idProduit, $qte) {
        if (self::contains($idProduit)) {
            $_SESSION['produits'][$idProduit] += $qte;
        } else {
            $_SESSION['produits'][$idProduit] = $qte;
        }
    }

    public static function modifierQteProduit($idProduit, $qte) {
        if (array_key_exists($idProduit, self::getProduits()))
            $_SESSION['produits'][$idProduit] = $qte;
    }

    public static function retirerProduit($idProduit) {
        if (array_key_exists($idProduit, self::getProduits()))
            unset($_SESSION['produits'][$idProduit]);
    }
    
    

// </editor-fold>
// <editor-fold defaultstate="collapsed" desc="région FONCTIONS GET">

    public static function getProduits() {
        return $_SESSION['produits'];
    }

    public static function getNbProduits() {
        $nb = 0;
        if (isset($_SESSION['produits'])) {
            $nb = count($_SESSION['produits']);
        }
        return $nb;
        // ou en 1 ligne : 
        //return isset($_SESSION['produits'])?count($_SESSION['produits']):0;
    }

    public static function getQteByProduit($idProduit) {
        $nb = 0;
        if (array_key_exists($idProduit, self::getProduits()))
            $nb = $_SESSION['produits'][$idProduit];

        return $nb;
    }

      // Obtenir le total du panier
public static function getTotal() {
    $total = 0;

    // Vérifiez que $_SESSION['produits'] est initialisé et contient des données valides
    if (isset($_SESSION['produits']) && is_array($_SESSION['produits'])) {
        foreach ($_SESSION['produits'] as $item) {
            // Vérifiez que chaque élément contient les clés 'price' et 'quantity'
            if (isset($item['price']) && isset($item['quantity'])) {
                // Assurez-vous que les valeurs sont correctement formatées
                $price = is_numeric($item['price']) ? (float)$item['price'] : 0;
                $quantity = is_numeric($item['quantity']) ? (int)$item['quantity'] : 0;

                // Ajoutez au total
                $total += $price * $quantity;
            }
        }
    }

    return number_format($total, 2, '.', ''); // Retournez le total formaté
}
    
// </editor-fold>   
// <editor-fold defaultstate="collapsed" desc="région FONCTIONS BOOLEENNES">
    public static function isVide() {
        return (self::getNbProduits() == 0);
    }

    public static function contains($idProduit) {
        return (array_key_exists($idProduit, self::getProduits()));
    }

// </editor-fold> 
}
?>
