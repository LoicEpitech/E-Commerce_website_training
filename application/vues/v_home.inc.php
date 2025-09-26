<?php

VariablesGlobales::$lastProduct = GestionBoutique::getDernierProduit(1);
VariablesGlobales::$lastProducts = GestionBoutique::getDernierProduit(4);
VariablesGlobales::$topProduct = GestionBoutique::getMeilleurProduit(1) ;
VariablesGlobales::$topProducts = GestionBoutique::getMeilleurProduit(4) ;            
VariablesGlobales::$theProducts = GestionBoutique::getLesProduitsAndCategories();

?>

<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">LiaKos'Shop</h1>
        <p class="lead text-muted mb-0">Vente d'équipement informatiques.</p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col">
     
            <!-- <div id="carouselExampleIndicators" class="carousel slide border border-primary" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                </ol> -->
                <!-- <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img class="d-block w-100" src="<?php echo Chemins::IMAGES . "home/img_carousel_2.jpg"; ?>" alt="First slide">
                    </div>
                    <div class="carousel-item">
                        <img class="d-block w-100" src="<?php echo Chemins::IMAGES . "home/img_carousel_2.jpg"; ?>" alt="Second slide">
                    </div>
                    <div class="carousel-item">
                        <img class="d-block w-100" src="<?php echo Chemins::IMAGES . "home/img_carousel_2.jpg"; ?>" alt="Third slide">
                    </div>
                </div>
                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div> -->
        </div>
        <!-- <div class="col-12 col-md-3">
            <div class="card m-2">
                <div class="card-header bg-success text-white text-uppercase">
                    <i class="fa fa-heart"></i> Top product
                </div>
                <img class="img-fluid border-0" src="<?php echo Chemins::IMAGES_PRODUITS . strtolower(VariablesGlobales::$topProduct[0]->LibelleCategorie); ?>/<?php echo VariablesGlobales::$topProduct[0]->ImageProduit; ?>" alt="Card image cap">
                <div class="card-body">
                    <h4 class="card-title text-center"><a href="#" title="View Product"><?php echo VariablesGlobales::$topProduct[0]->LibelleProduit; ?></a></h4>
                    <div class="row">
                        <div class="col">
                            <p class="btn btn-danger btn-block"><?php echo VariablesGlobales::$topProduct[0]->PrixHTProduit; ?> $</p>
                        </div>
                        <div class="col">
                            <a href="#" class="btn btn-success btn-block"><i class="fa fa-eye">&nbsp;</i>View</a>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>
<!-- <div class="container mt-3">
    <div class="row">
        <div class="col-sm">
            <div class="card"> -->
                <!-- <div class="card-header bg-primary text-white text-uppercase"> -->
                    <!-- <i class="fa fa-star"></i> Last products
                </div> -->
                <!-- <div class="card-body">
                    <div class="row"> -->
                    <?php
                    foreach (VariablesGlobales::$lastProducts as $lastProduct) //Permet de crée tout les produits de la catégories
                    {
                    ?>
                        <!-- <div class="col-sm">
                            <div class="card box-shadow-product m-2">
                                <span class="badge badge-pill badge-warning m-2">Stock: <?php echo $lastProduct->QteStockProduit;?></span>
                                <?php
                                if (isset($_SESSION['login_username'])) {                            
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2" href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $lastProduct->idProduit; ?>"><i class="fa fa-heart" style="<?php echo GestionBoutique::checkProductFavoriteColorHeart($_SESSION['id_user'], $lastProduct->idProduit); ?>" ></i></a>
                                <?php
                                } else {
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2" href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $lastProduct->idProduit; ?>"><i class="fa fa-heart"></i></a>
                                <?php 
                                }
                                ?>
                                <img class="card-img-top" src="<?php echo Chemins::IMAGES_PRODUITS . strtolower($lastProduct->LibelleCategorie); ?>/<?php echo $lastProduct->ImageProduit;?>" alt="Card image cap">
                                <div class="card-body">
                                    <h4 class="card-title"><a href="product.html" title="View Product"><?php echo $lastProduct->LibelleProduit; ?></a></h4>
                                    <p class="card-text"></p>
                                    <div class="row">
                                        <div class="col">
                                            <p class="btn btn-danger btn-block"><i class="fa fa-tags">&nbsp;</i><?php echo $lastProduct->PrixHTProduit; ?> $</p>
                                        </div>
                                        <div class="col">
                                            <a href="index.php?controller=Panier&action=addToCart&idProduct=<?php echo $lastProduct->idProduit; ?>" class="btn btn-success btn-block"><i class="fa fa-shopping-basket">&nbsp;</i>Ajouter au panier</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    <?php
                    }
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-3 mb-4">
    <div class="row">
        <div class="col-sm">
            <div class="card">
                <div class="card-header bg-primary text-black text-uppercase">
                    <i class="fa fa-photo "></i> Produits en vitrine
                </div>
                <div class="card-body2">
                    <div class="row">
                    <?php
                    foreach (VariablesGlobales::$topProducts as $topProduct) //Permet de crée tout les produits de la catégories
                    {
                    ?>
                        <div class="col-sm">
                            <div class="card box-shadow-product m-2">
                                <?php
                                if (isset($_SESSION['login_username'])) {                            
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2" href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $topProduct->idProduit; ?>"><i class="fa fa-heart" style="<?php echo GestionBoutique::checkProductFavoriteColorHeart($_SESSION['id_user'], $topProduct->idProduit); ?>" ></i></a>
                                <?php
                                } else {
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2" href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $topProduct->idProduit; ?>"><i class="fa fa-heart"></i></a>
                                <?php 
                                }
                                ?>
                                <img class="card-img-top img-restriction" src="<?php echo Chemins::IMAGES_PRODUITS . strtolower($topProduct->LibelleCategorie); ?>/<?php echo $topProduct->ImageProduit; ?>" alt="Card image cap">
                                <div class="card-body card-bodysize">
                                    <h4 class="card-title"><a href="index.php?controller=Produits&action=showProduct" title="View Product"><?php echo $topProduct->LibelleProduit; ?></a></h4>
                                    <p class="card-text">Produit Discount </p><p> Meilleurs ventes du moment !</p>
                                    <div class="row">
                                        <div class="col">
                                            <a class="btn btn-danger btn-block btn-espace"  href="index.php?controller=Produits&action=showProduct&categorie=<?php echo strtolower($topProduct->LibelleCategorie)?>" ><i class="fa fa-tags">&nbsp;</i>Produit similaire</a>
                                        </div>
                                        <div class="col">
                                            <a href="index.php?controller=Panier&action=addToCart&idProduct=<?php echo $topProduct->idProduit; ?>" class="btn btn-success btn-block"><i class="fa fa-shopping-basket">&nbsp;</i> <?php echo $topProduct->PrixHTProduit; ?>€ (<?php echo $topProduct->QteStockProduit;?>)</a>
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
