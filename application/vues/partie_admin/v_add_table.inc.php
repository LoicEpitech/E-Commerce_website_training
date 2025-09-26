<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">AJOUTER DES TABLES</h1>
        <p class="lead text-muted mb-0">Ajout de la table choisie.</p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col-4">
            <?php
            if (count(VariablesGlobales::$theErrors) > 0) {
                ?>
                <div class="alert alert-danger text-center mt-3">
                    <?php
                    foreach (VariablesGlobales::$theErrors as $uneErreur) {
                        echo $uneErreur;
                    }
                    ?>
                </div>
                <?php
            }
            ?>
            <form method="POST" action="index.php?controller=Admin&action=addOccurence">
                <div class="input-group mb-3"> 
                        <?php
                        $_SESSION['tableName'] = $_REQUEST['tableName'];
                        for($i = 0; $i < GestionBoutique::getNbColumnByTable("noro1", $_REQUEST['tableName']); $i++) {
                                ?>
                    <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon1">@</span>
                            </div>
                            <input type="text" name="<?php echo "attribut" . $i ;?>" class="form-control" placeholder="<?php echo VariablesGlobales::$theFields[$i]->Field; ?>" aria-label="<?php echo VariablesGlobales::$theFields[$i]->Field; ?>" aria-describedby="basic-addon1">
                        </div>
                        <?php
                        }
                        ?>
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="button" onclick="form.submit()">Ajout !</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-8">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <caption>Table de <?php echo $_REQUEST['tableName']; ?></caption>
                    <thead>
                        <tr>
                            <?php
                            foreach (VariablesGlobales::$theFields as $unChamp) {
                                if ($unChamp->Key == "PRI") {
                                    ?>
                                    <th scope="col"><u><?php echo $unChamp->Field; ?></u></th>
                                    <?php
                                } elseif ($unChamp->Key == "MUL") {
                                    ?>
                                    <th scope="col"><?php echo $unChamp->Field . "#"; ?></th>
                                    <?php
                                } else {
                                    ?>
                                    <th scope="col"><?php echo $unChamp->Field; ?></th>
                                    <?php
                                }
                                ?>
                                <?php
                            }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach (VariablesGlobales::$theOccurrences as $uneOccurence) {
                            ?>
                            <tr>
                                <?php
                                foreach ($uneOccurence as $unAttribut) {
                                    ?>
                                    <td><?php echo $unAttribut; ?></td>
                                    <?php
                                }
                                ?>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
