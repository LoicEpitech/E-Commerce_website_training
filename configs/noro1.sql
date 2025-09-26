use database noro1
--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `idCategorie` int NOT NULL,
  `LibelleCategorie` varchar(45) DEFAULT NULL,
  `CaCategorie` float DEFAULT NULL,
  PRIMARY KEY (`idCategorie`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`idCategorie`, `LibelleCategorie`, `CaCategorie`) VALUES
(1, 'Materiel', 2160),
(2, 'Logiciel', 8250),
(3, 'Service', 895.96),
(4, 'Documentation', 2838.5);

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

DROP TABLE IF EXISTS `commande`;
CREATE TABLE IF NOT EXISTS `commande` (
  `idCommande` int NOT NULL,
  `DateCommande` varchar(10) DEFAULT NULL,
  `idUtilisateur` int DEFAULT NULL,
  `isNotSolde` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`idCommande`),
  KEY `FKCli` (`idUtilisateur`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`idCommande`, `DateCommande`, `idUtilisateur`, `isNotSolde`) VALUES
(1, '19/11/2021', 1, 0),
(2, '18/11/2021', 20, 0),
(3, '26/11/2021', 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `favorisutilisateur`
--

DROP TABLE IF EXISTS `favorisutilisateur`;
CREATE TABLE IF NOT EXISTS `favorisutilisateur` (
  `idUtilisateur` int NOT NULL,
  `idProduit` int NOT NULL,
  PRIMARY KEY (`idUtilisateur`,`idProduit`),
  KEY `FK_PRODUIT` (`idProduit`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `favorisutilisateur`
--

INSERT INTO `favorisutilisateur` (`idUtilisateur`, `idProduit`) VALUES
(22, 10),
(22, 11),
(22, 12);

-- --------------------------------------------------------

--
-- Structure de la table `fournisseur`
--

DROP TABLE IF EXISTS `fournisseur`;
CREATE TABLE IF NOT EXISTS `fournisseur` (
  `idFournisseur` int NOT NULL,
  `NomFournisseur` varchar(100) DEFAULT NULL,
  `VilleFournisseur` varchar(100) DEFAULT NULL,
  `CPFournisseur` int DEFAULT NULL,
  PRIMARY KEY (`idFournisseur`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `fournisseur`
--

INSERT INTO `fournisseur` (`idFournisseur`, `NomFournisseur`, `VilleFournisseur`, `CPFournisseur`) VALUES
(1, 'DELL Computers', 'Montpellier', 34000),
(2, 'IBM', 'Montpellier', 34000),
(3, 'RC Consulting', 'Sérignan', 34500);

-- --------------------------------------------------------

--
-- Structure de la table `lignedecommande`
--

DROP TABLE IF EXISTS `lignedecommande`;
CREATE TABLE IF NOT EXISTS `lignedecommande` (
  `idCommande` int NOT NULL,
  `idProduit` int NOT NULL,
  `QuantiteCom` int NOT NULL,
  PRIMARY KEY (`idCommande`,`idProduit`),
  KEY `FKCom` (`idCommande`),
  KEY `FKProd` (`idProduit`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `lignedecommande`
--

INSERT INTO `lignedecommande` (`idCommande`, `idProduit`, `QuantiteCom`) VALUES
(1, 1, 2),
(1, 3, 10),
(1, 5, 1),
(1, 6, 5),
(1, 9, 2),
(1, 10, 2),
(1, 12, 2),
(2, 4, 1),
(2, 8, 1),
(3, 1, 3),
(3, 3, 2),
(3, 8, 3);

--
-- Déclencheurs `lignedecommande`
--
DROP TRIGGER IF EXISTS `!incrementeCaCategorieInsert`;
DELIMITER $$
CREATE TRIGGER `!incrementeCaCategorieInsert` BEFORE INSERT ON `lignedecommande` FOR EACH ROW ### Déclencheur incrémentant à chaque nouvelle commande de produit un chiffre d’affaires pour la catégorie du produit concerné.

BEGIN
DECLARE myIdCategorie INT;
DECLARE myPrixHTProduit DOUBLE;
DECLARE myQteProduit INT;

SET myIdCategorie = (SELECT idCat FROM produit WHERE (idProduit = NEW.idProduit));
SET myPrixHTProduit = (SELECT PrixHTProduit FROM produit WHERE (idProduit = NEW.idProduit));
SET myQteProduit = NEW.QuantiteCom;

UPDATE categorie SET CaCategorie = (CaCategorie + (myPrixHTProduit*myQteProduit)) WHERE (idCategorie = myIdCategorie);

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

DROP TABLE IF EXISTS `produit`;
CREATE TABLE IF NOT EXISTS `produit` (
  `idProduit` int NOT NULL,
  `LibelleProduit` varchar(100) DEFAULT NULL,
  `PrixHTProduit` float(6,2) DEFAULT NULL,
  `QteStockProduit` int DEFAULT NULL,
  `idFourn` int DEFAULT NULL,
  `idCat` int DEFAULT NULL,
  `ImageProduit` varchar(50) DEFAULT NULL,
  `nbVenteProduit` int DEFAULT NULL,
  PRIMARY KEY (`idProduit`),
  KEY `FKFourn` (`idFourn`),
  KEY `FKCat` (`idCat`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`idProduit`, `LibelleProduit`, `PrixHTProduit`, `QteStockProduit`, `idFourn`, `idCat`, `ImageProduit`, `nbVenteProduit`) VALUES
(1, 'Optiplex 3010', 350.00, 7, 1, 1, 'img_produit_optiflex_3010.png', 1),
(2, 'Nas Server', 890.00, 6, 2, 1, 'img_produit_nas_serveur.png', 138),
(3, 'Logiciel GestCom', 550.00, 90, 3, 2, 'img_produit_logiciel.png', 7),
(4, 'Form. GestCom', 100.00, 10, 3, 3, 'img_produit_formation.png', 25),
(5, 'Souris Gaming', 30.00, 15, 1, 1, 'img_produit_souris_gaming.png', 69),
(6, 'Support User', 150.00, 5, 3, 4, 'img_produit_support.png', 12),
(7, 'Form. Photo', 150.00, 17, 3, 3, 'img_produit_formation.png', 6),
(8, 'Form. Montage', 148.99, 14, 3, 3, 'img_produit_formation.png', 5),
(9, 'Support Tech', 278.00, 8, 3, 4, 'img_produit_support.png', 13),
(10, 'Support IT', 125.50, 101, 3, 4, 'img_produit_support.png', 38),
(11, 'Logiciel Photo', 750.00, 10, 3, 2, 'img_produit_logiciel.png', 8),
(12, 'Logiciel Vidéo', 825.00, 8, 3, 2, 'img_produit_logiciel.png', 55);

-- --------------------------------------------------------

--
-- Structure de la table `statsutilisateur`
--

DROP TABLE IF EXISTS `statsutilisateur`;
CREATE TABLE IF NOT EXISTS `statsutilisateur` (
  `idUtilisateur` int DEFAULT NULL,
  `nbTotalCommande` int DEFAULT NULL,
  `idProduitPlusCommander` int DEFAULT NULL,
  `montantTotalDepense` float DEFAULT NULL,
  `motantMoyenneCommande` float DEFAULT NULL,
  `dateHistorique` varchar(50) DEFAULT NULL,
  KEY `FK_PRODUIT` (`idProduitPlusCommander`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `statsutilisateur`
--

INSERT INTO `statsutilisateur` (`idUtilisateur`, `nbTotalCommande`, `idProduitPlusCommander`, `montantTotalDepense`, `motantMoyenneCommande`, `dateHistorique`) VALUES
(1, 2, 3, 10184, 1273, '2021-11-28 21:36:25'),
(1, 2, 3, 10934, 1215, '2021-11-30 16:12:49');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `idUtilisateur` int NOT NULL AUTO_INCREMENT,
  `loginUtilisateur` varchar(50) DEFAULT NULL,
  `passUtilisateur` varchar(50) DEFAULT NULL,
  `nomUtilisateur` varchar(100) DEFAULT NULL,
  `prenomUtilisateur` varchar(100) DEFAULT NULL,
  `emailUtilisateur` varchar(150) DEFAULT NULL,
  `telUtilisateur` varchar(50) DEFAULT NULL,
  `adresseRueUtilisateur` varchar(100) DEFAULT NULL,
  `adresseCpUtilisateur` int DEFAULT NULL,
  `adresseVilleUtilisateur` varchar(100) DEFAULT NULL,
  `adresseIpUtilisateur` varchar(50) DEFAULT NULL,
  `isAdmin` bit(1) NOT NULL DEFAULT b'0',
  `otpCode` int DEFAULT '0',
  PRIMARY KEY (`idUtilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`idUtilisateur`, `loginUtilisateur`, `passUtilisateur`, `nomUtilisateur`, `prenomUtilisateur`, `emailUtilisateur`, `telUtilisateur`, `adresseRueUtilisateur`, `adresseCpUtilisateur`, `adresseVilleUtilisateur`, `adresseIpUtilisateur`, `isAdmin`, `otpCode`) VALUES
(1, 'grandChef', '86f7e437faa5a7fce15d1ddcb9eaeaea377667b8', 'GRANDES', 'Chefe', 'hugo.robin34500@gmail.com', '0606060606', '2 Rue De Pot', 77000, 'Béziers', '127.0.0.1', b'1', 0),
(21, 'Username', '81fe8bfe87576c3ecb22426f8e57847382917acf', 'NAME', 'Lastname3', 'email@email.fr', '0617522577', 'Adresse', 34500, 'Béziers', '::1', b'0', 0),
(22, 'star', '9cf95dacd226dcf43da376cdb6cbba7035218921', 'star', 'star', 'star@gmail.com', '06584484', 'fffdsf', 0, 'sdfsdfs', '::1', b'1', 0);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `lignedecommande`
--
ALTER TABLE `lignedecommande`
  ADD CONSTRAINT `FKCom` FOREIGN KEY (`idCommande`) REFERENCES `commande` (`idCommande`) ON DELETE CASCADE,
  ADD CONSTRAINT `FKProd` FOREIGN KEY (`idProduit`) REFERENCES `produit` (`idProduit`);

--
-- Contraintes pour la table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `FKCat` FOREIGN KEY (`idCat`) REFERENCES `categorie` (`idCategorie`),
  ADD CONSTRAINT `FKFourn` FOREIGN KEY (`idFourn`) REFERENCES `fournisseur` (`idFournisseur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
