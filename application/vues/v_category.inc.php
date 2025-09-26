<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">LiaKos'Shop</h1>
        <p class="lead text-muted mb-0">Ici vous trouverez tous les produits proposées.</p>
    </div>
</section>
<!-- <div class="container">
    <div class="row">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php?controller=Produits&action=showProduct">Category</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sub-category</li>
                </ol>
            </nav>
        </div>
    </div>
</div> -->
<div class="container">
    <div class="row">
        <div class="col-12 col-sm-3">
            <div class="card bg-light mb-3">
                <div class="card-header bg-primary text-black text-uppercase"><i class="fa fa-list"></i> Categories</div>
                <ul class="list-group category_block">
                <?php
                foreach(VariablesGlobales::$theCategories as $uneCategorie) //Permet d'afficher toutes les catégories dans le menu
                {
                ?>
                <li class="list-group-item">
                    <a href=index.php?controller=Produits&action=showProduct&categorie=<?php echo $uneCategorie->LibelleCategorie; ?>><?php echo $uneCategorie->LibelleCategorie; ?></a>
                </li>
                <?php
                }
                ?>
                </ul>
            </div>
            <!-- <div class="card bg-light mb-3 ">
                <div class="card-header bg-success text-white text-uppercase">Last product</div>
                <div class="card-body">
                    <img class="img-fluid" src="<?php echo Chemins::IMAGES_PRODUITS . strtolower(VariablesGlobales::$lastProduct[0]->LibelleCategorie); ?>/<?php echo VariablesGlobales::$lastProduct[0]->ImageProduit; ?>" />
                    <h5 class="card-title"><?php echo VariablesGlobales::$lastProduct[0]->LibelleProduit; ?></h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    <p class="bloc_left_price"><?php echo VariablesGlobales::$lastProduct[0]->PrixHTProduit; ?> $</p>
                </div>
            </div> -->
        </div>
        <div class="col">
            <div class="row ">
                <?php
                foreach (VariablesGlobales::$theProducts as $unProduit) //Permet de crée tout les produits de la catégories
                {
                ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card mb-4 box-shadow-product ">
                        
                        <img class="card-img-top img-restriction" src="<?php echo Chemins::IMAGES_PRODUITS .  strtolower($unProduit->LibelleCategorie); ?>/<?php echo $unProduit->ImageProduit; ?>" alt="Card image cap">
                        <div class="card-body">
                            <h4 class="card-title"><a title="View Product"></i><?php echo $unProduit->LibelleProduit; ?></a></h4>
                            <p class="card-text">Produit en stock:   <?php echo $unProduit->PrixHTProduit; ?>$</p>
                            <div class="row">
                                <div class="col">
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
                        <span class="badge badge-pill badge-warning m-2 ">Stock: <?php echo $unProduit->QteStockProduit; ?></span>
                                </div>

                                

                                <div class="col">
                                    <a href="index.php?controller=Panier&action=addToCart&idProduct=<?php echo $unProduit->idProduit; ?>" class="btn btn-success btn-block"><i class="fa fa-shopping-basket">&nbsp;</i> Ajoutez au panier</a>
                                </div>
                               

                            </div>
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>
<!--                <div class="col-12">
                    <nav aria-label="...">
                        <ul class="pagination">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Previous</a>
                            </li>
                            <li class="page-item"><a class="page-link" href="#">1</a></li>
                            <li class="page-item active">
                                <a class="page-link" href="#">2 <span class="sr-only">(current)</span></a>
                            </li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>-->
            </div>
        </div>
    </div>
</div>