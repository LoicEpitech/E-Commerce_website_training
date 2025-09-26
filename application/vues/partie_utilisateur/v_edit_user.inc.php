<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">Welcome to your account settings <?php echo $_SESSION['login_username']; ?></h1>
        <p class="lead text-muted mb-0">Here you will find the possibility to manage your preferences.</p>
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
        <div class="col-lg-9 col-md-9 col-sm-6 mb-3">
            <div class="card mb-5">
                <h5 class="card-header">Modifier mes informations</h5>
                <div class="card-body">
                    <form data-toggle="validator" role="form" method="POST" action="index.php?controller=Utilisateur&action=editUser">
                        <h6>Nom</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_name" value="<?php echo VariablesGlobales::$theUser[0]->nomUtilisateur ;?>" required>
                        </div> 
                        <hr>
                        <h6>Prénom</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_last_name" value="<?php echo VariablesGlobales::$theUser[0]->prenomUtilisateur ;?>" required>
                        </div> 
                        <hr>
                        <h6>Nom d'utilisateur</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_username" value="<?php echo VariablesGlobales::$theUser[0]->loginUtilisateur ;?>">
                        </div> 
                        <hr>
                        <h6>E-mail</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_email" value="<?php echo VariablesGlobales::$theUser[0]->emailUtilisateur ;?>" required>
                        </div> 
                        <hr>                      
                        <h6>Numéro de téléphone</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_phone_number" value="<?php echo VariablesGlobales::$theUser[0]->telUtilisateur ;?>" required>
                        </div> 
                        <hr>
                        <h6>Adresse</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_address" value="<?php echo VariablesGlobales::$theUser[0]->adresseRueUtilisateur ;?>" required>
                        </div> 
                        <hr>
                        <h6>Code Postal</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_zip_code" value="<?php echo VariablesGlobales::$theUser[0]->adresseCpUtilisateur ;?>" required>
                        </div> 
                        <hr>
                        <h6>Ville</h6>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="edit_city" value="<?php echo VariablesGlobales::$theUser[0]->adresseVilleUtilisateur ;?>" required>
                        </div> 
                        <hr>
                        <input type="submit" class="btn btn-success btn-block mb-2" value="Confirmer le changement" name="submit">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
