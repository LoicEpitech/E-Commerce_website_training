<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">TABLES</h1>
        <p class="lead text-muted mb-0">Visualisation de la table choisie.</p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="table-responsive m-5">
            <table class="table table-striped table-bordered">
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
