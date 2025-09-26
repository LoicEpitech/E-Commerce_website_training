<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">E-COMMERCE Update TABLES</h1>
        <p class="lead text-muted mb-0"><a style="color: #ffc107;">Vous êtes sur le point de modifier des éléments de la table <?php echo $_REQUEST['tableName'];?>.</a></p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col-4">
            <form method="POST" action="index.php?controller=Admin&action=updateOccurence">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <label class="input-group-text" for="inputGroupSelect01">Modifier</label>
                    </div>
                    <select class="custom-select" id="choicePrimaryKey" name="choicePrimaryKey">
                        <option selected>sélectionner...</option>
                        <?php
                        $theFieldsName = VariablesGlobales::$theFieldsName;
                        foreach (VariablesGlobales::$theOccurrences as $theOccurrence) {
                            foreach (VariablesGlobales::$theFieldsPrimaryKey as $theFieldPrimaryKey) {
                                if ($theFieldsName != "none") 
                                {
                                ?>
                                    <option value="<?php echo $theOccurrence->$theFieldPrimaryKey; ?>"><?php echo $theOccurrence->$theFieldPrimaryKey; ?> - <?php echo VariablesGlobales::$theFieldsNameValues[$theOccurrence->$theFieldPrimaryKey - 1]->$theFieldsName;?> </option>
                                <?php
                                } else {
                                ?>
                                    <option value="<?php echo $theOccurrence->$theFieldPrimaryKey; ?>"><?php echo $theOccurrence->$theFieldPrimaryKey; ?> </option>
                                <?php
                                }
                            }
                        }
                        $_SESSION['tableName'] = $_REQUEST['tableName'];
                        $_SESSION['theFieldPrimaryKey'] = $theFieldPrimaryKey;
                        ?>
                    </select>
                    <div class="input-group-append">
                        <!--<button class="btn btn-outline-secondary" type="button" onclick="form.submit()">Go!</button>-->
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
        <?php 
        $atribut = array();
        for($i = 0; $i < GestionBoutique::getNbColumnByTable(MysqlConfig::BASE, $_REQUEST['tableName']); $i++) {
            $atribut[$i] = VariablesGlobales::$theFields[$i]->Field;
        }
        ?>
        <div class="updateBox">
            <form method="POST" action="index.php?controller=Admin&action=updateOccurence">
                <div class="input-group mb-3"> 
                    <?php
                        $_SESSION['tableName'] = $_REQUEST['tableName'];
                        for($i = 0; $i < GestionBoutique::getNbColumnByTable(MysqlConfig::BASE, $_REQUEST['tableName']); $i++) { 
                    ?>
                        <div class="input-group mb-3 updateRow" style="">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon1">@</span>
                            </div>
                            <input type="text" name="<?php echo "attribut" . $i ;?>" class="form-control" placeholder="<?php echo VariablesGlobales::$theFields[$i]->Field; ?>" aria-label="<?php echo VariablesGlobales::$theFields[$i]->Field; ?>" aria-describedby="basic-addon1">
                        </div>
                    <?php
                        }
                        
                    ?>
                    <div class="input-group-append">
                        <input type="hidden" name="primaryAtribut" value='<?php echo VariablesGlobales::$theFields[0]->Field; ?>'>
                        <input type="hidden" name="dictionnaireAtribut" value='<?php echo json_encode($atribut); ?>'>
                        <input type="hidden" name="primaryAtributValues" value="">
                        <button class="btn btn-outline-secondary btnUpdateValidation" type="button" onclick="form.submit()">Go!</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>


<script> // remplisseur de text box \\ a partire des information de l element selectionner \\   VariablesGlobales::$theFields[$i]->Field // obtenir le nombre d element  GestionBoutique::getNbColumnByTable(MysqlConfig::BASE, $_REQUEST['tableName'])
    $(document).ready(function () {
        $('#choicePrimaryKey').change(function () {
            var selectedValue = $(this).val();

            $('input[name="primaryAtributValues"]').val(selectedValue);
            //var nbElement

            let dictionnaireAtribut = {
            <?php 
                for($i = 0; $i < GestionBoutique::getNbColumnByTable(MysqlConfig::BASE, $_REQUEST['tableName']); $i++) {
            ?>
                <?php echo $i; ?>: "<?php echo VariablesGlobales::$theFields[$i]->Field; ?>",
            <?php
            }
            ?>
            };

            if (selectedValue !== 'sélectionner...') {
                // requette ajax \\ id de le nom de l agrega id

                $.ajax({
                    url: 'http://localhost/AP2/libs/ajax/ajax-getInformation-global.php', // Fichier PHP à créer
                    type: 'POST',
                    data: {
                        id: selectedValue, // ID sélectionné
                        tableName: '<?php echo $_REQUEST["tableName"]; ?>', // Nom de la table
                        idName: '<?php echo VariablesGlobales::$theFields[0]->Field; ?>'
                    },
                    success: function (response) {
                        // Parsez la réponse JSON renvoyée
                        var data = JSON.parse(response);
                        console.log(data);
                        
                        // Remplissez les champs de texte
                        Object.keys(dictionnaireAtribut).forEach(function (key) {
                            var fieldName = dictionnaireAtribut[key];
                            $('input[name="attribut' + key + '"]').val(data[fieldName]);
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Erreur AJAX:', error);
                    }
                });
            } else {
                // Videz les champs si "sélectionner..." est choisi
                Object.keys(dictionnaireAtribut).forEach(function (key) {
                    $('input[name="attribut' + key + '"]').val('');
                });
            }
        });
    });

</script>