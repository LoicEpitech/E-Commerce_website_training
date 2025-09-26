<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">Vous êtes Administrateur <?php echo $_SESSION['login_username'].' !' ; ?></h1>
        <p class="lead text-muted mb-0"></p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col-6 col-sm-6">
            <div class="card bg-light mb-3">
                <div class="card-header bg-primary text-black text-uppercase"><i class="fa fa-list"></i>&nbsp;Visualisation</div>
                <ul class="list-group category_block">
                <?php
                foreach(VariablesGlobales::$theTables as $uneTable) //Permet d'afficher toutes les catégories dans le menu
                {
                ?>
                <li class="list-group-item">
                    <a href="index.php?controller=Admin&action=showFromTable&tableName=<?php echo $uneTable->Tables_in_noro1;?>"><?php echo $uneTable->Tables_in_noro1;?></a>
                </li>
                <?php
                }
                ?>
                </ul>
            </div>
        </div>
        <div class="col-6 col-sm-6">
            <div class="card bg-light mb-3">
                <div class="card-header bg-warning text-black text-uppercase"><i class="fa fa-list"></i>&nbsp;Editer</div>
                <ul class="list-group category_block">
                <?php
                foreach(VariablesGlobales::$theTables as $uneTable) //Permet d'afficher toutes les catégories dans le menu
                {
                ?>
                <li class="list-group-item">
                    <a href="index.php?controller=Admin&action=updateFromTable&tableName=<?php echo $uneTable->Tables_in_noro1;?>"><?php echo $uneTable->Tables_in_noro1;?></a>
                </li>
                <?php
                }
                ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-6 col-sm-6">
            <div class="card bg-light mb-3">
                <div class="card-header bg-success text-black text-uppercase"><i class="fa fa-list"></i>&nbsp;Ajout</div>
                <ul class="list-group category_block">
                <?php
                foreach(VariablesGlobales::$theTables as $uneTable) //Permet d'afficher toutes les catégories dans le menu
                {
                ?>
                <li class="list-group-item">
                    <a href="index.php?controller=Admin&action=addFromTable&tableName=<?php echo $uneTable->Tables_in_noro1;?>"><?php echo $uneTable->Tables_in_noro1;?></a>                </li>
                <?php
                }
                ?>
                </ul>
            </div>
        </div>
        <div class="col-6 col-sm-6">
            <div class="card bg-light mb-3">
                <div class="card-header bg-danger text-black text-uppercase"><i class="fa fa-list"></i>&nbsp;Supprimer</div>
                <ul class="list-group category_block">
                <?php
                foreach(VariablesGlobales::$theTables as $uneTable) //Permet d'afficher toutes les catégories dans le menu
                {
                ?>
                <li class="list-group-item">
                    <a href="index.php?controller=Admin&action=deleteFromTable&tableName=<?php echo $uneTable->Tables_in_noro1;?>"><?php echo $uneTable->Tables_in_noro1;?></a>
                </li>
                <?php
                }
                ?>
                </ul>
            </div>
        </div>
    </div>
</div>