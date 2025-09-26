<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">Bienvenue dans les paramètres de votre compte <?php echo $_SESSION['login_username']; ?></h1>
        <p class="lead text-muted mb-0">Ici, vous pouvez gérer vos préférences.</p>
    </div>
</section>
<div id="myModalDelete" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">Supprimer le compte 🗑</h5>
            </div>
            <div class="modal-body">
                <p class="text-center">Je confirme ma demande de <span class="text-danger">suppression</span> de mon compte selon les conditions définies dans la politique de confidentialité.</p>
            </div>
            <div class="modal-footer">
                <a href="index.php?controller=Utilisateur&action=deleteUser"><button type="button" class="btn btn-danger">Supprimer le compte</button></a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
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
                <h5 class="card-header">Mes informations</h5>
                <div class="card-body">
                    <h6>Prénom</h6>
                    <p><?php echo VariablesGlobales::$theUser[0]->prenomUtilisateur ;?></p>
                    <hr>
                    <h6>Nom</h6>
                    <p><?php echo VariablesGlobales::$theUser[0]->nomUtilisateur ;?></p>
                    <hr>
                    <h6>Nom d'utilisateur</h6>
                    <p><?php echo VariablesGlobales::$theUser[0]->loginUtilisateur ;?></p>
                    <hr>
                    <h6>E-mail</h6>
                    <p><?php echo VariablesGlobales::$theUser[0]->emailUtilisateur ;?></p>
                    <hr>
                    <h6>Numéro de téléphone</h6>
                    <p><?php echo VariablesGlobales::$theUser[0]->telUtilisateur ;?></p>
                    <hr>
                    <h6>Adresse</h6>
                    <p><?php echo VariablesGlobales::$theUser[0]->adresseRueUtilisateur . ", " . VariablesGlobales::$theUser[0]->adresseCpUtilisateur . " " . VariablesGlobales::$theUser[0]->adresseVilleUtilisateur;?></p>
                    <hr>                    
                    <a class="btn btn-outline-secondary btn-block mb-2" href="index.php?controller=Utilisateur&action=showEditUser">Modifier mes données</a>
                    <button type="button" id="btnDeleteAccount" class="btn btn-outline-danger btn-block">Supprimer mon compte</button>
                </div>
            </div>
        </div>
    </div>
</div>
