<link type="text/css" rel="stylesheet" href="<?php echo Chemins::STYLES . 'style_contact_sent.css' ?>" />
<div class="container">
    <div class="row justify-content-center align-items-center">
        <div class="card w-75" style="margin-top: 60px; margin-bottom: 120px;">
            <h4 class="card-header">S'inscrire</h4>
            <div class="card-body">
                <form data-toggle="validator" role="form" method="post" action="index.php?controller=Identification&action=registerUser">
                <?php
                    if (count(VariablesGlobales::$theSuccesses) > 0) {
                        ?>
                        <div class="alert alert-success text-center mt-3">
                            <?php
                            foreach (VariablesGlobales::$theSuccesses as $unSucces) {
                                echo $unSucces;
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Nom d'utilisateur</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="register_username" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre nom d'utilisateur ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Nom de famille</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="register_last_name" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre nom de famille ici">
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Prénom</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="register_name" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre prénom ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>E-mail</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-at" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="email" class="form-control" name="register_email" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre e-mail ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Numéro de téléphone</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="tel" class="form-control" name="register_phone_number" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre numéro de téléphone ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Adresse</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-map-pin" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="register_address" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre adresse ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Code postal</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-map-pin" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="register_zip_code" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre code postal ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ville</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-map-pin" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="register_city" value="" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre ville ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Mot de passe</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-unlock" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="password" name="register_password" class="form-control" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre mot de passe ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Confirmer le mot de passe</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-unlock" aria-hidden="true"></i></span>
                                    </div>
                                    <input type="password" name="register_confirm_password" class="form-control" pattern=".{4,}" title="Quatre (4) caractères ou plus" required="" placeholder="Votre mot de passe ici">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="checkbox checkbox-primary">
                            <input id="checkbox_accept" type="checkbox" name="checkbox_accept" required="true">
                            <label for="checkbox_accept"> J'ai lu et j'accepte la <a href="index.php?case=showPrivacyPolicy">politique de confidentialité</a> de ce site.</label>
                        </div>
                    </div>
                    <div class="h-captcha mb-2" data-sitekey="40b0cc96-6809-458a-8bf4-6528dc08fa98"></div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <input type="hidden" name="redirect" value="">
                            <input type="submit" class="btn btn-primary btn-md btn-block" value="S'inscrire" name="submit">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
