<?php

require_once 'modelePDO.class.php';

class GestionBoutique extends ModelePDO
{


    // <editor-fold defaultstate="collapsed" desc="Méthodes/Fonctions statiques - catégorie">

    /**
     * Ajoute un tuple dans la table catégorie.
     * @param int $idCategorie id de la catégorie.
     * @param string $libelleCategorie libellé de la catégorie.
     */
    public static function ajouterCategorie($idCategorie, $libelleCategorie)
    {
        self::seConnecter();
        self::$requete = "INSERT INTO categorie VALUES(:idCategorie, :LibelleCategorie)";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idCategorie', $idCategorie);
        self::$pdoStResults->bindValue('LibelleCategorie', $libelleCategorie);
        self::$pdoStResults->execute();
    }

    /**
     * Retourne les occurences de la table catégorie.
     */
    public static function getLesCategories()
    {
        return self::getLesTuplesByTable("categorie");
    }

    public static function updateByTable($tableName, $fields, $primaryKey)
    {
        try {
            $pdo = self::seConnecter();

            if (empty($tableName) || !preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new Exception("Nom de table invalide.");
            }

            $primaryKeyField = $_SESSION['theFieldPrimaryKey'] ?? null;
            if (empty($primaryKeyField)) {
                throw new Exception("Clé primaire non définie.");
            }

            $setValues = [];
            foreach ($fields as $field => $value) {
                $setValues[] = "`$field` = :$field";
            }
            $setClause = implode(', ', $setValues);

            $query = "UPDATE `$tableName` SET $setClause WHERE `$primaryKeyField` = :primaryKey";

            $stmt = $pdo->prepare($query);

            foreach ($fields as $field => $value) {
                $stmt->bindValue(":$field", $value);
            }
            $stmt->bindValue(":primaryKey", $primaryKey);

            $stmt->execute();
        } catch (PDOException $e) {
            die("Erreur lors de la mise à jour : " . $e->getMessage());
        }
    }


    /**
     * Retourne les occurences des produits selon la catégorie choisi.
     * @param string $libelleCategorie libellé de la catégorie ciblés.
     * @return object Occurences des produits de la catégorie.
     */
    public static function getLesProduitsByCategorie($libelleCategorie)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM produit P, categorie C WHERE P.idCat = C.idCategorie AND C.libelleCategorie = :libelleCategorie";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('libelleCategorie', $libelleCategorie);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    // </editor-fold>

    // <editor-fold defaultstate="collapsed" desc="Méthodes/Fonctions statiques - produits">

    /**
     * Retourne les occurences de la table produit.
     * @return object Occurences des produits de la table produit.
     */
    public static function getLesProduits()
    {
        return self::getLesTuplesByTable("produit");
    }

    /**
     * @param int $idProduit l'id du produit.
     * Retourne l'occurence de la table produit selon l'id désiré.
     * @return object Occurence du produit.
     */
    public static function getProduitById($idProduit)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM produit P, categorie C where P.idCat = C.idCategorie
                          AND P.idProduit = :idProduit";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idProduit', $idProduit);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch(PDO::FETCH_OBJ);
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    /**
     * Retourne la liste des produits ainsi que la catégorie qu'il lui ai associé.
     * @return object Occurences des produits de la catégorie. 
     */
    public static function getLesProduitsAndCategories()
    {
        return self::requeteSelect("*", "produit, categorie", "(produit.idCat = categorie.idCategorie)");
    }

    /*
     * @param int $nbTuples le nombre d'occurence désirer.
     * Retourne la/les dernière occurence de la table produit.
     * @return object Occurences des derniers produits. 
     */
    public static function getDernierProduit($nbTuples)
    {
        return self::requeteSelect("*", "produit, categorie", "(produit.idCat = categorie.idCategorie) ORDER BY idProduit DESC LIMIT $nbTuples");
    }


    /*
     * @param int $nbTuples le nombre d'occurence désirer.
     * Retourne la/les  occurence de la table produit selon leur nombres de ventes.
     * @return object Occurences des derniers produits. 
     */
    public static function getMeilleurProduit($nbTuples)
    {
        return self::requeteSelect("*", "produit, categorie", "(produit.idCat = categorie.idCategorie) ORDER BY nbVenteProduit DESC LIMIT $nbTuples");
    }


    /*
     * @param string motCle Le mot clé de la recherche.
     * Retourne la/les  occurence de la table produit selon le mot clé.
     * @return object Occurences des produits correspondant au mot clé. 
     */
    public static function rechercherProduit($motCle)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM produit, categorie  WHERE (produit.idCat = categorie.idCategorie) AND LibelleProduit LIKE CONCAT('%', :motCle, '%')";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue(':motCle', $motCle);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    /**
     * Retourne le nombre de produits.
     * @return int nombre d'occurences de la table produit.  
     */
    public static function getNbProduits()
    {
        return self::getNbTuples("produit");
    }

    // </editor-fold>

    // <editor-fold defaultstate="collapsed" desc="Méthodes/Fonctions statiques - utilisateur/indenfication">

    /**
     * Vérifie si l'utilisateur est un administrateur présent dans la base.
     * @param type $login Login de l'utilisateur
     * @param type $passe Passe de l'utilisateur
     * @return type Booléen
     */
    public static function isAdminOK($login, $passe)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM utilisateur where loginUtilisateur=:login and passUtilisateur=:passe";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('login', $login);
        self::$pdoStResults->bindValue('passe', sha1((string)$passe));
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();

        if ((self::$resultat != null) and (self::$resultat->isAdmin)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Vérifie si l'utilisateur est présent dans la base.
     * @param type $login Login de l'utilisateur
     * @param type $passe Passe de l'utilisateur
     * @return type Booléen
     */
    public static function isRegistered($login, $passe)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM utilisateur where loginUtilisateur=:login and passUtilisateur=:passe";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('login', $login);
        self::$pdoStResults->bindValue('passe', sha1((string)$passe));
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();

        return (self::$resultat != null);
    }

    /**
     * Permet d'insérer un utilisateur dans la table.
     * @param type $login
     * @param type $pass
     * @param type $nom
     * @param type $prenom
     * @param type $email
     * @param type $tel
     * @param type $adresseRue
     * @param type $adresseCp
     * @param type $adresseVille
     */
    public static function insertUtilisateur($login, $pass, $nom, $prenom, $email, $tel, $adresseRue, $adresseCp, $adresseVille)
    {
        self::seConnecter();
        self::$requete = "INSERT INTO utilisateur (loginUtilisateur, passUtilisateur, nomUtilisateur, prenomUtilisateur, emailUtilisateur, telUtilisateur, adresseRueUtilisateur, adresseCpUtilisateur, adresseVilleUtilisateur, adresseIpUtilisateur) "
            . "VALUES (:loginUtilisateur, :passUtilisateur, :nomUtilisateur, :prenomUtilisateur, :emailUtilisateur, :telUtilisateur, :adresseRueUtilisateur, :adresseCpUtilisateur, :adresseVilleUtilisateur, :adresseIpUtilisateur)";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('loginUtilisateur', $login);
        self::$pdoStResults->bindValue('passUtilisateur', sha1((string)$pass));
        self::$pdoStResults->bindValue('nomUtilisateur', $nom);
        self::$pdoStResults->bindValue('prenomUtilisateur', $prenom);
        self::$pdoStResults->bindValue('emailUtilisateur', $email);
        self::$pdoStResults->bindValue('telUtilisateur', $tel);
        self::$pdoStResults->bindValue('adresseRueUtilisateur', $adresseRue);
        self::$pdoStResults->bindValue('adresseCpUtilisateur', $adresseCp);
        self::$pdoStResults->bindValue('adresseVilleUtilisateur', $adresseVille);
        self::$pdoStResults->bindValue('adresseIpUtilisateur', $_SERVER['REMOTE_ADDR']);
        self::$pdoStResults->execute();
    }

    /**
     * Permet de savoir si un utilisateur existe ou non.
     * @param string email voulant être vérifier.
     * @return boolean Retourne si oui ou non l'email est présente en BDD.
     */
    public static function emailExist($email)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM utilisateur WHERE emailUtilisateur=:email";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('email', $email);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();

        return (self::$resultat != null);
    }

    /**
     * Permet de mettre à jour le code otp d'un utilisateur.
     * @param int $otpCode le code OTP.
     * @param string $email l'email.
     */
    public static function updateOtpCodeUtilisateur($otpCode, $email)
    {
        self::seConnecter();
        self::$requete = "UPDATE utilisateur SET otpCode = :otpCode WHERE emailUtilisateur = :emailUtilisateur";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('otpCode', $otpCode);
        self::$pdoStResults->bindValue('emailUtilisateur', $email);
        self::$pdoStResults->execute();
        self::$pdoStResults->closeCursor();
    }

    /**
     * Permet de mettre à jour le mot de passe d'un utilisateur.
     * @param type $email l'email.
     * @param type $password le mot de passe.
     */
    public static function updatePasswordUtilisateur($email, $password)
    {
        self::seConnecter();
        self::$requete = "UPDATE utilisateur SET passUtilisateur = :passwordUtilisateur WHERE emailUtilisateur = :emailUtilisateur";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('passwordUtilisateur', sha1((string)$password));
        self::$pdoStResults->bindValue('emailUtilisateur', $email);
        self::$pdoStResults->execute();
        self::$pdoStResults->closeCursor();
    }

    /**
     * Permet de vérifier si le code OTP entrer est correct ou non.
     * @param type $email l'email.
     * @param type $otpCode le code otp
     * @return boolean Retourne true si le code otp est le bon sinon false.
     */
    public static function checkOtpCode($email, $otpCode)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM utilisateur WHERE (emailUtilisateur=:email AND otpCode=:otpCode)";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('email', $email);
        self::$pdoStResults->bindValue('otpCode', $otpCode);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();

        return (self::$resultat != null);
    }

    // </editor-fold>

    // <editor-fold defaultstate="collapsed" desc="Méthodes/Fonctions statiques - partie admin">

    public static function deleteByTable($primaryKey, $tableName, $fieldName)
    {
        self::seConnecter();
        var_dump($fieldName, $primaryKey, $tableName);
        self::$requete = "DELETE FROM $tableName WHERE $fieldName = $primaryKey";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$pdoStResults->closeCursor();
    }

    public static function addByTable($tableName, $values)
    {
        self::requeteInsert($tableName, $values);
    }

    // </editor-fold>

    // <editor-fold defaultstate="collapsed" desc="Méthodes/Fonctions statiques - partie utilisateur">

    public static function getDetailsUtilisateur($loginUtilisateur)
    {
        return self::requeteSelect("*", "utilisateur", "loginUtilisateur = '$loginUtilisateur'");
    }

    public static function updateUser($id, $prenom, $nom, $login, $email, $tel, $rue, $cp, $ville)
    {
        self::seConnecter();
        self::$requete = "UPDATE utilisateur "
            . "SET loginUtilisateur = :loginUtilisateur, "
            . "nomUtilisateur = :nomUtilisateur, "
            . "prenomUtilisateur = :prenomUtilisateur, "
            . "emailUtilisateur = :emailUtilisateur, "
            . "telUtilisateur = :telUtilisateur, "
            . "adresseRueUtilisateur = :rueUtilisateur, "
            . "adresseCpUtilisateur = :cpUtilisateur, "
            . "adresseVilleUtilisateur = :villeUtilisateur "
            . "WHERE idUtilisateur = :idUtilisateur";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('loginUtilisateur', $login);
        self::$pdoStResults->bindValue('nomUtilisateur', $nom);
        self::$pdoStResults->bindValue('prenomUtilisateur', $prenom);
        self::$pdoStResults->bindValue('emailUtilisateur', $email);
        self::$pdoStResults->bindValue('telUtilisateur', $tel);
        self::$pdoStResults->bindValue('rueUtilisateur', $rue);
        self::$pdoStResults->bindValue('cpUtilisateur', $cp);
        self::$pdoStResults->bindValue('villeUtilisateur', $ville);
        self::$pdoStResults->bindValue('idUtilisateur', $id);
        self::$pdoStResults->execute();
        self::$pdoStResults->closeCursor();
    }

    public static function addProductToFavorite($idUtilisateur, $idProduit)
    {
        self::requeteInsert("favorisutilisateur", "$idUtilisateur, $idProduit");
    }

    public static function removeProductToFavorite($idUtilisateur, $idProduit)
    {
        self::requeteDelete("favorisutilisateur", "idUtilisateur = $idUtilisateur AND idProduit = $idProduit");
    }

    public static function checkProductFavorite($idUtilisateur, $idProduit)
    {
        return self::itExist("favorisutilisateur", "idUtilisateur = $idUtilisateur AND idProduit = $idProduit");
    }

    public static function checkProductFavoriteColorHeart($idUtilisateur, $idProduit)
    {
        $bool = self::itExist("favorisutilisateur", "idUtilisateur = $idUtilisateur AND idProduit = $idProduit");
        if ($bool) {
            return 'color: red;';
        } else {
            return 'color: white;';
        }
    }

    public static function getUtilisateurId($loginUtilisateur)
    {
        return self::getPremierAttributByChamp("utilisateur", "idUtilisateur", "loginUtilisateur", $loginUtilisateur);
    }

    public static function getFavoriteProductsUtilisateur($idUtilisateur)
    {
        return self::requeteSelect("*", "favorisutilisateur, produit, categorie", "(produit.idProduit = favorisutilisateur.idProduit) AND (categorie.idCategorie = produit.idCat) AND (favorisutilisateur.idUtilisateur = $idUtilisateur)");
    }

    // </editor-fold>
    public static function getOccurrenceByPrimaryKey($databaseName, $tableName, $primaryKeyValue)
    {
        try {
            // Connexion à la base de données
            $pdo = self::seConnecter();

            // Vérifier les noms de la table et de la base pour éviter les injections SQL
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $databaseName) || !preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new Exception("Nom de la base de données ou de la table invalide.");
            }

            // Obtenir les colonnes et identifier la clé primaire
            $primaryKeyField = $_SESSION['theFieldPrimaryKey'] ?? null;
            if (empty($primaryKeyField)) {
                throw new Exception("Clé primaire non définie.");
            }

            // Préparer la requête SQL pour récupérer l'occurrence
            $query = "SELECT * FROM `$databaseName`.`$tableName` WHERE `$primaryKeyField` = :primaryKeyValue LIMIT 1";
            $stmt = $pdo->prepare($query);

            // Lier les valeurs de la clé primaire
            $stmt->bindValue(':primaryKeyValue', $primaryKeyValue);

            // Exécuter la requête
            $stmt->execute();

            // Retourner l'occurrence sous forme d'objet
            $result = $stmt->fetch(PDO::FETCH_OBJ);

            // Vérifier si une occurrence a été trouvée
            if (!$result) {
                throw new Exception("Aucune occurrence trouvée avec la clé primaire : $primaryKeyValue.");
            }

            return $result;
        } catch (PDOException $e) {
            // Gestion des erreurs de la base de données
            die("Erreur lors de la récupération de l'occurrence : " . $e->getMessage());
        } catch (Exception $e) {
            // Gestion des erreurs d'application
            die("Erreur d'application : " . $e->getMessage());
        }
    }


    // Récupérer le champ de clé primaire de la table
    private static function getPrimaryKeyField($databaseName, $tableName)
    {
        $pdo = self::seConnecter();
        $query = "SHOW KEYS FROM `$databaseName`.`$tableName` WHERE Key_name = 'PRIMARY'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);

        return $result->Column_name ?? null;
    }

    public static function getFieldsByTable($databaseName, $tableName)
    {
        try {
            $pdo = ModelePDO::seConnecter();
            // Supprimez `$databaseName` si la base de données par défaut est déjà définie dans PDO
            $query = "SHOW COLUMNS FROM `$tableName`";
            $stmt = $pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (Exception $e) {
            // Gérez les erreurs
            VariablesGlobales::$theErrors[] = "Erreur dans getFieldsByTable : " . $e->getMessage();
            return [];
        }
    }



    public static function getAllOccurrences($databaseName, $tableName)
    {
        $pdo = ModelePDO::seConnecter();
        $query = "SELECT * FROM `$databaseName`.`$tableName`";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }


    /**
     * Fonction perméttant de recupérer les tuples d'une table d'une base de données.
     * @param string $table Nom de la table.
     * @return object array Occureences de la table en question.
     */
    public static function getLesTuplesByTable($table)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM " . $table;
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll(PDO::FETCH_OBJ);
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }

    public static function mettreAJourStockEtVentes($idProduit, $nouveauStock, $nouvellesVentes)
    {
        self::seConnecter();
        // Requête SQL pour mettre à jour le stock et les ventes
        $query = "UPDATE produit 
              SET QteStockProduit = :stock, nbVenteProduit = :ventes 
              WHERE idProduit = :id";
        $stmt = self::$pdoCnxBase->prepare($query);
        $stmt->bindParam(':stock', $nouveauStock, PDO::PARAM_INT);
        $stmt->bindParam(':ventes', $nouvellesVentes, PDO::PARAM_INT);
        $stmt->bindParam(':id', $idProduit, PDO::PARAM_INT);
        $stmt->execute();
    }


    private static function insertLigneCommande($idCommande, $idProduit, $qteProduit) {
        self::requeteInsert("lignedecommande", "$idCommande, $idProduit, $qteProduit");
    }

    public static function insertCommande($idUtilisateur) {
        self::seConnecter();
        self::$requete = "SELECT _FS_createCommande_commande(:idUtilisateur) AS idCommande ;";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idUtilisateur', $idUtilisateur);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        if (isset(self::$resultat, self::$resultat->idCommande, $_SESSION['produits'])) {
            $idNewCommande = self::$resultat->idCommande;
            foreach ($_SESSION['produits'] as $key=>$qteProduct) {
                GestionBoutique::insertLigneCommande($idNewCommande, $key, $qteProduct);
            }
        }
    }


    //
    /**
     * Retourne les occurences des produits selon la catégorie choisi.
     * @param string $libelleCategorie libellé de la catégorie ciblés.
     * @return object Occurences des produits de la catégorie.
     */
    public static function getTupleByTableAndId($table, $nomIdTable, $id)
    {
        self::seConnecter();
        self::$requete = "SELECT * FROM " . $table . " WHERE " . $nomIdTable . " = :idValue";
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->bindValue('idValue', $id);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetch();
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }


    /**
     * Permet de mettre à jour un ou plusieurs attributs d'un utilisateur dans une table.
     * 
     * @param string $tableName Le nom de la table.
     * @param string $primaryAtribut L'attribut primaire (clé primaire).
     * @param array $dictionnaireAtribut Tableau des noms des attributs à mettre à jour.
     * @param array $dictionnaireAtributValue Tableau des valeurs associées aux attributs à mettre à jour.
     * @param mixed $primaryAtributValues La valeur de l'attribut primaire pour identifier la ligne à mettre à jour.
     */
    public static function updateByTableById($tableName, $primaryAtribut, $dictionnaireAtribut, $dictionnaireAtributValue, $primaryAtributValues) {
        self::seConnecter();

        // Construction dynamique de la requête SQL avec des placeholders pour les attributs
        $setClause = [];
        foreach ($dictionnaireAtribut as $unAtribut) {
            $setClause[] = "$unAtribut = :$unAtribut"; // Construction des SET dynamique
        }
        $setQuery = implode(", ", $setClause); // Implémente chaque SET séparé par une virgule
        $requete = "UPDATE $tableName SET $setQuery WHERE $primaryAtribut = :primaryAtributValues";
        self::$pdoStResults = self::$pdoCnxBase->prepare($requete);

        // Binding des valeurs
        foreach ($dictionnaireAtribut as $unAtribut) {
            self::$pdoStResults->bindValue("$unAtribut", $dictionnaireAtributValue[$unAtribut]); 
        }
        self::$pdoStResults->bindValue(":primaryAtributValues", $primaryAtributValues);
        self::$pdoStResults->execute();
        self::$pdoStResults->closeCursor();
    }




   

    public static function getElemByNomAttributsLibelle($table, $libelleName) {
        self::seConnecter();
        self::$requete = "SELECT $libelleName FROM $table";  // Utilisation des backticks pour sécuriser les noms de colonnes et de tables
        self::$pdoStResults = self::$pdoCnxBase->prepare(self::$requete);
        self::$pdoStResults->execute();
        self::$resultat = self::$pdoStResults->fetchAll(PDO::FETCH_OBJ);
        self::$pdoStResults->closeCursor();
        return self::$resultat;
    }


}