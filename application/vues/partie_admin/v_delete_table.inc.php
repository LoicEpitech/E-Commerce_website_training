<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">SUPPRIMER DES TABLES</h1>
        <p class="lead text-muted mb-0">Supression de la table choisie.</p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col-4">
            <form method="POST" action="index.php?controller=Admin&action=deleteOccurence">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <label class="input-group-text" for="inputGroupSelect01">Supprimer</label>
                    </div>
                    <select class="custom-select" id="choicePrimaryKey" name="choicePrimaryKey">
                        <option selected>Choisir...</option>
                        <?php
                        foreach (VariablesGlobales::$theOccurrences as $theOccurrence) {
                            foreach (VariablesGlobales::$theFieldsPrimaryKey as $theFieldPrimaryKey) {
                                ?>
                                <option value="<?php echo $theOccurrence->$theFieldPrimaryKey; ?>"><?php echo $theOccurrence->$theFieldPrimaryKey; ?></option>
                                <?php
                            }
                        }
                        $_SESSION['tableName'] = $_REQUEST['tableName'];
                        $_SESSION['theFieldPrimaryKey'] = $theFieldPrimaryKey;
                        ?>
                    </select>
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="button" onclick="form.submit()">Go!</button>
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
