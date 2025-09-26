<section class="jumbotron text-center">
    <div class="container">
        <h1 class="jumbotron-heading">LIAKOS'SHOP CONTACT</h1>
        <p class="lead text-muted mb-0">Voici où vous trouverez des informations sur nous et la possibilité de nous contacter.</p>
    </div>
</section>
<div class="container">
    <div class="row">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Menu</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card" style="margin-bottom: 100px;">
                <div class="card-header bg-primary text-black"><i class="fa fa-envelope"></i> Contactez nous.
                </div>
                <div class="card-body">
                    <form action="index.php?controller=Contact&action=sendMessageFromForm" method="POST">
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
                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input type="text" class="form-control" id="name" name="contact_name" aria-describedby="emailHelp" placeholder="Votre Nom" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email </label>
                            <input type="email" class="form-control" id="email" name="contact_email" aria-describedby="emailHelp" placeholder="Votre Email" required>
                            <small id="emailHelp" class="form-text text-muted">Nous ne partagerons jamais votre adresse e-mail avec qui que ce soit.</small>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="form-control" id="message" name="contact_message" rows="6" placeholder="Votre Message" required></textarea>
                        </div>
                        <div class="form-group">
                            <input id="checkbox_accept" type="checkbox" name="accept" required>
                            <label for="checkbox_accept">J'ai lu et j'accepte la <a href="index.php?case=showPrivacyPolicy">politique de confidentialité</a> de ce site.</label>
                        </div>
                        <div class="h-captcha mb-2" data-sitekey="40b0cc96-6809-458a-8bf4-6528dc08fa98"></div>
                        <div class="mx-auto">
                        <button type="submit" class="btn btn-primary text-right">Envoyer</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="card bg-light mb-3">
                <div class="card-header bg-success text-black text-uppercase"><i class="fa fa-home"></i> Address</div>
                <div class="card-body">
                    <p>1 Av. Georges Frêche</p>
                    <p>34410 Sérignan</p>
                    <p>France</p>
                    <p>Email : email@example.com</p>
                    <p>Tel. 04 67 35 35 10</p>
                </div>
            </div>
        </div>
    </div>
</div>