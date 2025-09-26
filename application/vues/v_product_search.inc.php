<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading ">RESULTAT DE VOTRE RECHERCHE</h1>
        <p class="lead text-muted mb-0">Ici se trouve vos recherches</p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="row">
                <?php
                foreach (VariablesGlobales::$theResearchProducts as $unProduit) //Permet de crée tout les produits de la catégories
                {
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card mb-4 box-shadow-product">
                            <span class="badge badge-pill badge-warning m-2">Stock:
                                <?php echo $unProduit->QteStockProduit; ?></span>
                            <?php
                            if (isset($_SESSION['login_username'])) {
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2"
                                    href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $unProduit->idProduit; ?>"><i
                                        class="fa fa-heart"
                                        style="<?php echo GestionBoutique::checkProductFavoriteColorHeart($_SESSION['id_user'], $unProduit->idProduit); ?>"></i></a>
                                <?php
                            } else {
                                ?>
                                <a class="btn btn-dark btn-circle btn-circle-sm float-right m-2"
                                    href="index.php?controller=Produits&action=addProductToListFavorite&idProduct=<?php echo $unProduit->idProduit; ?>"><i
                                        class="fa fa-heart"></i></a>
                            <?php
                            }
                            ?>
                            <img class="card-img-top"
                                src="<?php echo Chemins::IMAGES_PRODUITS . strtolower($unProduit->LibelleCategorie); ?>/<?php echo $unProduit->ImageProduit; ?>"
                                alt="Card image cap">
                            <div class="card-body">
                                <h4 class="card-title"><?php echo $unProduit->LibelleProduit; ?></a></h4>
                                <p class="card-text">Produit qui correspond à votre recherche.</p>
                            
                                <div class="row">
                                    <div class="col">
                                        <a class="btn btn-danger btn-block btn-espace"
                                            href="index.php?controller=Produits&action=showProduct&categorie=<?php echo strtolower($unProduit->LibelleCategorie) ?>"><i
                                                class="fa fa-tags">&nbsp;</i>Produit similaire</a>
                                    </div>
                                    <div class="col">
                                        <a href="index.php?controller=Panier&action=addToCart&idProduct=<?php echo $unProduit->idProduit; ?>"
                                            class="btn btn-success btn-block"><i class="fa fa-shopping-basket">&nbsp;</i>
                                            <?php echo $unProduit->PrixHTProduit; ?>€
                                            (<?php echo $unProduit->QteStockProduit; ?>)</a>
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