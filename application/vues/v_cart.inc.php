<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">PANIER</h1>
        <p class="lead text-muted mb-0">Ici, vous trouverez votre panier avec les articles que vous avez ajoutés.</p>
    </div>
</section>
<div class="container mb-4">
    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col"> </th>
                            <th scope="col">Produit</th>
                            <th scope="col">Disponible</th>
                            <th scope="col" class="text-center">Quantité</th>
                            <th scope="col" class="text-right">Prix</th>
                            <th> </th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $lesIdsProduits = array_keys($_SESSION['produits']); // Mettre dans le controleur Panier
                        $subTotal = 0;
                        foreach ($lesIdsProduits as $key => $value) {
                            $leProduit = GestionBoutique::getProduitById($value);
                            $subTotal += ($leProduit->PrixHTProduit * GestionPanier::getQteByProduit($value));
                        ?>
                            <tr>
                                <td>
                                    <img src="<?php echo Chemins::IMAGES_PRODUITS . strtolower($leProduit->LibelleCategorie); ?>/<?php echo $leProduit->ImageProduit; ?>" style="width: 50px; height: 50px;" />
                                </td>
                                <td><?php echo $leProduit->LibelleProduit; ?></td>
                                <td>En stock</td>
                                <td>
                                    <input
                                        class="form-control"
                                        type="number"
                                        value="<?php echo GestionPanier::getQteByProduit($value); ?>"
                                        min="1" max="10" step="1"
                                        onchange="updateCart(<?php echo $value; ?>, this.value)" />
                                </td>
                                <td class="text-right"><?php echo $leProduit->PrixHTProduit; ?> $</td>
                                <td class="text-right">
                                    <a href="index.php?controller=Panier&action=removeFromCart&idProduct=<?php echo $leProduit->idProduit; ?>" class="btn btn-sm btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>

                        <!-- Ligne pour le sous-total avec ID -->
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>Sous-total</td>
                            <td class="text-right" id="sousTotal"><?php echo number_format($subTotal, 2, '.', ''); ?> $</td>
                        </tr>

                        <!-- Ligne pour les frais de livraison -->
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>Livraison</td>
                            <td class="text-right">6.50 $</td>
                        </tr>

                        <!-- Ligne pour le total avec ID -->
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><strong>Total</strong></td>
                            <td class="text-right" id="total">
                                <strong><?php echo number_format($subTotal + 6.50, 2, '.', ''); ?> $</strong>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="col mb-2">
            <div class="row">
                <div class="col-sm-12 col-md-6">
                    <a href="index.php">
                        <button href="index.php" class="btn btn-block btn-light">Continuer vos achats</button>
                    </a>
                </div>
                <div class="col-sm-12 col-md-6 text-right">
                    <div action="index.php?controller=Panier&action=processPayment" id="paypal-button-container"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script pour gérer l'AJAX -->
<script>
    function updateCart(idProduit, nouvelleQuantite) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "index.php?controller=Panier&action=updateCart", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.send("idProduit=" + idProduit + "&qte=" + nouvelleQuantite);

        xhr.onload = function() {
            if (xhr.status == 200) {
                // Recharge la page pour afficher les nouvelles valeurs
                location.reload();
            }
        };
    }
</script>

<!-- Script pour PayPal -->
<script src="https://www.paypal.com/sdk/js?client-id=AZqShFxdpRnXCnjtEkjgssRVtwjETaqA6dN7sK-JUbi1l4hKuhTccoABokJRTNtbTUP8WrEj1wvvADSd&currency=USD" onload="initPayPalButton()"></script>
<script>
    paypal.Buttons({
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: document.getElementById('total').innerText.replace('$', '').trim()
                    }
                }]
            });
        },
        onApprove: function(data, actions) {
            alert('You have successfully subscribed to ' + data.subscriptionID); // Optional message given to subscriber
        }
    }).render('#paypal-button-container'); // Renders the PayPal button
</script>