<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">Bienvenue dans les paramètres de votre compte <?php echo $_SESSION['login_username']; ?></h1>
        <p class="lead text-muted mb-0">Ici, vous pouvez gérer vos préférences.</p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6">
            <p class="text-uppercase" style="margin-bottom: 2px !important;">Mon compte</p>
            <h5 class="font-weight-bold mb-4"><?php echo VariablesGlobales::$theUser[0]->prenomUtilisateur . " " . VariablesGlobales::$theUser[0]->nomUtilisateur; ?></h5>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
            <div class="list-group">
                <a href="#" class="list-group-item list-group-item-action active text-white text-uppercase">
                    Détails du compte utilisateur
                </a>
                <a href="index.php?controller=Utilisateur&action=ShowIndexUser" class="list-group-item list-group-item-action"><i class="fa fa-user"></i>&nbsp;Mon compte</a>
                <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-history"></i>&nbsp;Mon historique de commandes</a>
                <a href="index.php?controller=Utilisateur&action=showFavoriteProductUser" class="list-group-item list-group-item-action"><i class="fa fa-heart"></i>&nbsp;Ma liste de favoris</a>
                <a href="index.php?controller=Identification&action=logOff" class="list-group-item list-group-item-action text-danger"><i class="fa fa-sign-out"></i>&nbsp;Déconnexion</a>
            </div>
        </div>
        <div class="col">
            <div class="card mb-5">
                <h5 class="card-header">Mes produits favoris</h5>
                <div class="card-body">
                    <div class="row">
                    <?php
                    if (VariablesGlobales::$theFavoriteProductsUser == null) {
                        ?>
                        <h6>Vous n'avez actuellement aucun produit dans vos favoris.</h6>
                        <?php
                    }
                    foreach (VariablesGlobales::$theFavoriteProductsUser as $unProduit) // Permet de créer tous les produits de la catégorie
                    {
                    ?>
                        <div class="col-sm">
                            <div class="card box-shadow-product m-2">
                                <span class="badge badge-pill badge-warning m-2">Stock: <?php echo $unProduit->QteStockProduit;?></span>
                                <?php
                                if (isset($_SESSION['login_username'])) {                            
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2" href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $unProduit->idProduit; ?>"><i class="fa fa-heart" style="<?php echo GestionBoutique::checkProductFavoriteColorHeart($_SESSION['id_user'], $unProduit->idProduit); ?>" ></i></a>
                                <?php
                                } else {
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2" href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $unProduit->idProduit; ?>"><i class="fa fa-heart"></i></a>
                                <?php 
                                }
                                ?>
                                <img class="card-img-top" src="<?php echo Chemins::IMAGES_PRODUITS . strtolower($unProduit->LibelleCategorie); ?>/<?php echo $unProduit->ImageProduit;?>" alt="Card image cap">
                                <div class="card-body">
                                    <h4 class="card-title"><a href="product.html" title="Voir le produit"><?php echo $unProduit->LibelleProduit; ?></a></h4>
                                    <p class="card-text">Un texte rapide pour illustrer le titre de la carte et compléter le contenu de la carte.</p>
                                    <div class="row">
                                        <div class="col">
                                            <p class="btn btn-danger btn-block"><i class="fa fa-tags">&nbsp;</i><?php echo $unProduit->PrixHTProduit; ?> $</p>
                                        </div>
                                        <div class="col">
                                            <a href="index.php?controller=Panier&action=addToCart&idProduct=<?php echo $unProduit->idProduit; ?>" class="btn btn-success btn-block"><i class="fa fa-shopping-basket">&nbsp;</i>Ajouter au panier</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
