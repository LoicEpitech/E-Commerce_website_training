<?php

class ControleurPanier {

    public function __construct() {
        
    }

    public function showCart() {
        if (GestionPanier::isVide()) {
            require Chemins::VUES . 'v_error_cart_empty.inc.php';
        } else {
            require Chemins::VUES . 'v_cart.inc.php';
        }
    }

    public function updateCart() {
        if (isset($_POST['idProduit']) && isset($_POST['qte'])) {
            $idProduit = $_POST['idProduit'];
            $qte = intval($_POST['qte']);

            if ($qte > 0 && $qte <= 10) {
                GestionPanier::modifierQteProduit($idProduit, $qte);
            }

            // Calculez les totaux
            $sousTotal = GestionPanier::getTotal();
            $total = $sousTotal + 5.5; // Total avec frais de livraison
            // Réponse JSON
            echo json_encode([
                'sousTotal' => number_format($sousTotal, 2, '.', ''),
                'total' => number_format($total, 2, '.', '')
            ]);
            exit();
        }
    }

    public function addToCart() {
        GestionPanier::ajouterProduit($_REQUEST['idProduct'], 1);
        header(Utils::getPreviousURI());
    }

    public function removeFromCart() {
        GestionPanier::retirerProduit($_REQUEST['idProduct']);
        header(Utils::getPreviousURI());
    }

    public function processPayment() {

        // Vérifie si l'utilisateur est connecté
        if (!isset($_SESSION['login_username'])) {
            header("Location: index.php?controller=Identification&action=showLogin");
            exit();
        }

        if (!empty($_SESSION['produits'])) {
            foreach ($_SESSION['produits'] as $idProduit => $qteAchetee) {
                // Récupère les informations actuelles du produit
                $produit = GestionBoutique::getProduitById($idProduit);

                // Vérifie que le produit existe et que le stock est suffisant
                if ($produit && $produit->QteStockProduit >= $qteAchetee) {
                    // Nouveau stock
                    $nouveauStock = $produit->QteStockProduit - $qteAchetee;

                    // Nouveau nombre de ventes
                    $nouvellesVentes = $produit->nbVenteProduit + $qteAchetee;

                    // Mettre à jour le stock et les ventes dans la base de données
                    GestionBoutique::mettreAJourStockEtVentes($idProduit, $nouveauStock, $nouvellesVentes);

                    $utilisateurId = GestionBoutique::getUtilisateurId($_SESSION['login_username']);
                    GestionBoutique::insertCommande($utilisateurId);


                } else {
                    require_once Chemins::VUES . 'v_error_stock.inc.php';
                    exit();
                }
            }

            // Vider le panier après paiement
            GestionPanier::vider();

            // Rediriger vers la page de confirmation
            header("Location: index.php");
            exit();
        } else {
            echo "Le panier est vide.";
            exit();
        }
    
        // Une fois le stock mis à jour, vider le panier
        GestionPanier::vider();

        

        


      
    }
}

?>

