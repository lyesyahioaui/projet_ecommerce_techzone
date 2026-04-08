-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 08 avr. 2026 à 20:13
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `techzone_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `id` int(11) NOT NULL,
  `id_utilisateur` int(11) DEFAULT NULL,
  `id_produit` int(11) DEFAULT NULL,
  `note` int(11) DEFAULT NULL CHECK (`note` between 1 and 5),
  `titre` varchar(200) DEFAULT NULL,
  `commentaire` text DEFAULT NULL,
  `approuve` tinyint(1) DEFAULT 0,
  `date_avis` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`id`, `id_utilisateur`, `id_produit`, `note`, `titre`, `commentaire`, `approuve`, `date_avis`) VALUES
(1, 3, 19, 3, 'sataisfait', 'fonctionne bien je recommande vivement', 1, '2026-04-08 02:01:02');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `slug` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icone` varchar(50) DEFAULT NULL,
  `couleur` varchar(7) DEFAULT NULL,
  `ordre` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`, `slug`, `description`, `icone`, `couleur`, `ordre`) VALUES
(1, 'Téléphones', 'telephones', 'Smartphones Android et iPhone', '📱', '#10b981', 1),
(2, 'PC Portables', 'pc-portables', 'Ordinateurs portables gaming et pro', '💻', '#3b82f6', 2),
(3, 'PC Fixes', 'pc-fixes', 'Tours gaming et PC professionnels', '🖥️', '#8b5cf6', 3),
(4, 'Tablettes', 'tablettes', 'iPad, Galaxy Tab et tablettes Android', '📲', '#06b6d4', 4),
(5, 'Accessoires', 'accessoires', 'Souris, claviers, casques, câbles', '🛠️', '#f59e0b', 5),
(6, 'Composants PC', 'composants-pc', 'Cartes graphiques, processeurs, RAM', '⚙️', '#ef4444', 6);

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `id_utilisateur` int(11) DEFAULT NULL,
  `numero_commande` varchar(20) DEFAULT NULL,
  `date_commande` datetime DEFAULT current_timestamp(),
  `total_ht` decimal(10,2) DEFAULT NULL,
  `total_tva` decimal(10,2) DEFAULT NULL,
  `total_ttc` decimal(10,2) DEFAULT NULL,
  `statut` enum('en_attente','payee','expediee','livree','annulee') DEFAULT 'en_attente',
  `mode_paiement` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `id_utilisateur`, `numero_commande`, `date_commande`, `total_ht`, `total_tva`, `total_ttc`, `statut`, `mode_paiement`, `notes`) VALUES
(1, 3, 'CMD-20260403-150326', '2026-04-03 15:03:26', NULL, NULL, 699.00, 'payee', NULL, NULL),
(2, 3, 'CMD-20260407-235047', '2026-04-07 23:50:47', NULL, NULL, 349.00, 'payee', NULL, NULL),
(3, 3, 'CMD-20260407-235117', '2026-04-07 23:51:17', NULL, NULL, 399.00, 'payee', NULL, NULL),
(4, 3, 'CMD-20260408-013253', '2026-04-08 01:32:53', NULL, NULL, 748.00, 'payee', NULL, NULL),
(5, 3, 'CMD-20260408-192744', '2026-04-08 19:27:44', NULL, NULL, 2898.00, 'payee', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `lignes_commande`
--

CREATE TABLE `lignes_commande` (
  `id` int(11) NOT NULL,
  `id_commande` int(11) DEFAULT NULL,
  `id_produit` int(11) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `prix_unitaire` decimal(10,2) DEFAULT NULL,
  `total_ligne` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `marques`
--

CREATE TABLE `marques` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `site_web` varchar(100) DEFAULT NULL,
  `pays` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `marques`
--

INSERT INTO `marques` (`id`, `nom`, `logo`, `site_web`, `pays`) VALUES
(1, 'Apple', 'apple.png', 'apple.com', 'USA'),
(2, 'Samsung', 'samsung.png', 'samsung.com', 'Corée'),
(3, 'Xiaomi', 'xiaomi.png', 'mi.com', 'Chine'),
(4, 'OnePlus', 'oneplus.png', 'oneplus.com', 'Chine'),
(5, 'Google', 'google.png', 'store.google.com', 'USA'),
(6, 'Asus', 'asus.png', 'asus.com', 'Taiwan'),
(7, 'MSI', 'msi.png', 'msi.com', 'Taiwan'),
(8, 'Lenovo', 'lenovo.png', 'lenovo.com', 'Chine'),
(9, 'HP', 'hp.png', 'hp.com', 'USA'),
(10, 'Dell', 'dell.png', 'dell.com', 'USA'),
(11, 'Logitech', 'logitech.png', 'logitech.com', 'Suisse'),
(12, 'Razer', 'razer.png', 'razer.com', 'USA'),
(13, 'Corsair', 'corsair.png', 'corsair.com', 'USA'),
(14, 'HyperX', 'hyperx.png', 'hyperx.com', 'USA'),
(15, 'SteelSeries', 'steelseries.png', 'steelseries.com', 'Danemark'),
(16, 'Sony', 'sony.png', 'sony.com', 'Japon'),
(17, 'Huawei', 'huawei.png', 'consumer.huawei.com', 'Chine'),
(18, 'Realme', 'realme.png', 'realme.com', 'Chine'),
(19, 'Acer', 'acer.png', 'acer.com', 'Taiwan'),
(20, 'Alienware', 'alienware.png', 'alienware.com', 'USA'),
(21, 'Apple', 'apple.png', 'apple.com', 'USA'),
(22, 'Samsung', 'samsung.png', 'samsung.com', 'Corée'),
(23, 'Xiaomi', 'xiaomi.png', 'mi.com', 'Chine'),
(24, 'OnePlus', 'oneplus.png', 'oneplus.com', 'Chine'),
(25, 'Google', 'google.png', 'store.google.com', 'USA'),
(26, 'Asus', 'asus.png', 'asus.com', 'Taiwan'),
(27, 'MSI', 'msi.png', 'msi.com', 'Taiwan'),
(28, 'Lenovo', 'lenovo.png', 'lenovo.com', 'Chine'),
(29, 'HP', 'hp.png', 'hp.com', 'USA'),
(30, 'Dell', 'dell.png', 'dell.com', 'USA'),
(31, 'Logitech', 'logitech.png', 'logitech.com', 'Suisse'),
(32, 'Razer', 'razer.png', 'razer.com', 'USA'),
(33, 'Corsair', 'corsair.png', 'corsair.com', 'USA'),
(34, 'HyperX', 'hyperx.png', 'hyperx.com', 'USA'),
(35, 'SteelSeries', 'steelseries.png', 'steelseries.com', 'Danemark'),
(36, 'Sony', 'sony.png', 'sony.com', 'Japon'),
(37, 'Huawei', 'huawei.png', 'consumer.huawei.com', 'Chine'),
(38, 'Realme', 'realme.png', 'realme.com', 'Chine'),
(39, 'Acer', 'acer.png', 'acer.com', 'Taiwan'),
(40, 'Alienware', 'alienware.png', 'alienware.com', 'USA');

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `id` int(11) NOT NULL,
  `id_utilisateur` int(11) DEFAULT NULL,
  `id_produit` int(11) DEFAULT NULL,
  `quantite` int(11) DEFAULT 1,
  `prix_unitaire` decimal(10,2) DEFAULT NULL,
  `date_ajout` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `prix_promo` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `categorie_id` int(11) NOT NULL,
  `marque_id` int(11) DEFAULT NULL,
  `modele` varchar(100) DEFAULT NULL,
  `ean` varchar(20) DEFAULT NULL,
  `poids` decimal(8,2) DEFAULT NULL,
  `dimensions` varchar(50) DEFAULT NULL,
  `specifications` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications`)),
  `caracteristiques` text DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `seo_title` varchar(200) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `date_ajout` datetime DEFAULT current_timestamp(),
  `date_modif` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `actif` tinyint(1) DEFAULT 1,
  `vues` int(11) DEFAULT 0,
  `ventes` int(11) DEFAULT 0,
  `note_moyenne` decimal(3,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `slug`, `description`, `prix`, `prix_promo`, `stock`, `categorie_id`, `marque_id`, `modele`, `ean`, `poids`, `dimensions`, `specifications`, `caracteristiques`, `images`, `seo_title`, `seo_description`, `date_ajout`, `date_modif`, `actif`, `vues`, `ventes`, `note_moyenne`) VALUES
(1, 'iPhone 15 Pro Max 256Go Titan Noir', 'iphone-15-pro-max-256go-titan-noir', 'Le smartphone le plus puissant jamais créé par Apple avec caméra 48MP triple, puce A17 Pro et titane grade 5', 1449.00, 1349.00, 15, 1, 1, 'iPhone 15 Pro Max', NULL, NULL, NULL, '{\"ecran\":\"6.7 pouces Super Retina XDR 120Hz\",\"processeur\":\"A17 Pro 6-core\",\"ram\":\"8Go\",\"stockage\":\"256Go\",\"cam_Ar\":\"48MP+12MP+12MP\",\"cam_Av\":\"12MP TrueDepth\",\"batterie\":\"4441mAh\",\"poids\":\"221g\"}', NULL, '[\"iphone15-promax-noir.jpg\",\"iphone15-promax-2.jpeg\",\"iphone15-promax-3.jpg\"]', 'iPhone 15 Pro Max 256Go Titan Noir | TechZone', 'Achetez iPhone 15 Pro Max Titan Noir 256Go au meilleur prix', '2026-04-02 16:52:13', '2026-04-08 17:30:18', 1, 0, 0, 0.00),
(3, 'Samsung Galaxy S24 Ultra 256Go Titan Noir', 'samsung-galaxy-s24-ultra-256go-titan-noir', 'S Pen intégré, écran AMOLED, Snapdragon 8 Gen 3, zoom 100x', 1359.00, 1259.00, 18, 1, 2, 'Galaxy S24 Ultra', NULL, NULL, NULL, '{\"ecran\":\"6.8 pouces Dynamic AMOLED 120Hz\",\"processeur\":\"Snapdragon 8 Gen 3\",\"ram\":\"12Go\",\"stockage\":\"256Go\",\"cam_Ar\":\"200MP+50MP+10MP+12MP\",\"zoom\":\"100x\"}', NULL, '[\"s24-ultra-noir.jpeg\",\"s24-ultra-2.jpeg\"]', 'Galaxy S24 Ultra 256Go Titan Noir', 'Le smartphone Android le plus avancé', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(4, 'Samsung Galaxy S24+ 256Go Ambre', 'samsung-galaxy-s24-plus-256go-ambre', 'Écran AMOLED 120Hz, Galaxy AI, 7 ans de mises à jour', 1059.00, NULL, 25, 1, 2, 'Galaxy S24+', NULL, NULL, NULL, '{\"ecran\":\"6.7 pouces AMOLED 120Hz\",\"processeur\":\"Exynos 2400\",\"ram\":\"12Go\",\"stockage\":\"256Go\"}', NULL, '[\"s24-plus-ambre.jpeg\"]', 'Galaxy S24+ Ambre 256Go', 'Puissant et élégant', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(5, 'Xiaomi 14 Ultra 512Go Noir', 'xiaomi-14-ultra-512go-noir', 'Capteur Leica, Snapdragon 8 Gen 3, écran LTPO 120Hz', 1399.00, 1299.00, 12, 1, 3, 'Xiaomi 14 Ultra', NULL, NULL, NULL, '{\"ecran\":\"6.73 pouces LTPO AMOLED 120Hz\",\"processeur\":\"Snapdragon 8 Gen 3\",\"ram\":\"16Go\",\"stockage\":\"512Go\",\"cam_Ar\":\"50MP Leica\"}', NULL, '[\"xiaomi14-ultra.jpeg\"]', 'Xiaomi 14 Ultra 512Go', 'Excellent en photo', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(6, 'Asus ROG Strix G16 RTX 4070', 'asus-rog-strix-g16-rtx4070', 'Gaming QHD 240Hz, Intel i9, RTX 4070', 2499.00, 2299.00, 8, 2, 6, 'ROG Strix G16', NULL, NULL, NULL, '{\"processeur\":\"Intel i9-14900HX\",\"gpu\":\"RTX 4070\",\"ram\":\"32Go\",\"stockage\":\"1To SSD\",\"ecran\":\"16 pouces QHD 240Hz\"}', NULL, '[\"rog-strix-g16.jpeg\"]', 'Asus ROG Strix G16', 'PC gaming puissant', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(7, 'MSI Katana 15 RTX 4060', 'msi-katana-15-rtx4060', 'Gaming FHD 144Hz, Intel i7, RTX 4060', 1599.00, NULL, 15, 2, 7, 'Katana 15', NULL, NULL, NULL, '{\"processeur\":\"Intel i7-13620H\",\"gpu\":\"RTX 4060\",\"ram\":\"16Go\",\"stockage\":\"512Go SSD\",\"ecran\":\"15.6 pouces FHD 144Hz\"}', NULL, '[\"msi-katana.jpeg\"]', 'MSI Katana 15 RTX 4060', 'Gaming abordable', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(8, 'MacBook Pro 16 M3 Max', 'macbook-pro-16-m3-max', 'Puissance extrême Apple M3 Max', 4499.00, NULL, 5, 2, 1, 'MacBook Pro 16', NULL, NULL, NULL, '{\"puce\":\"M3 Max\",\"ram\":\"36Go\",\"stockage\":\"1To SSD\",\"ecran\":\"16.2 pouces Retina XDR\"}', NULL, '[\"macbook-pro.jpeg\"]', 'MacBook Pro 16 M3 Max', 'Usage professionnel', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(9, 'Logitech MX Master 3S', 'logitech-mx-master-3s', 'Souris ergonomique haut de gamme', 119.00, 99.00, 45, 5, 11, 'MX Master 3S', NULL, NULL, NULL, '{\"dpi\":\"8000\",\"batterie\":\"70 jours\",\"connectivite\":\"Bluetooth\"}', NULL, '[\"mx-master.jpeg\"]', 'Logitech MX Master 3S', 'Souris pro', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(10, 'Razer DeathAdder V3 Pro', 'razer-deathadder-v3-pro', 'Souris gaming esports ultra légère', 169.00, NULL, 32, 5, 12, 'DeathAdder V3 Pro', NULL, NULL, NULL, '{\"dpi\":\"30000\",\"poids\":\"63g\",\"batterie\":\"90h\"}', NULL, '[\"deathadder.jpeg\"]', 'Razer DeathAdder V3 Pro', 'Gaming pro', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(11, 'NVIDIA RTX 4090', 'nvidia-rtx-4090', 'Carte graphique ultime', 1799.00, NULL, 6, 6, NULL, 'RTX 4090', NULL, NULL, NULL, '{\"memoire\":\"24Go\",\"tdp\":\"450W\"}', NULL, '[\"rtx4090.jpeg\"]', 'RTX 4090', '4K / 8K', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(12, 'AMD Ryzen 9 7950X3D', 'amd-ryzen-9-7950x3d', 'CPU gaming haut de gamme', 699.00, 649.00, 28, 6, NULL, 'Ryzen 9', NULL, NULL, NULL, '{\"cores\":\"16\",\"threads\":\"32\",\"boost\":\"5.7GHz\"}', NULL, '[\"ryzen.jpeg\"]', 'Ryzen 9 7950X3D', 'CPU puissant', '2026-04-02 16:52:13', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(13, 'iPad Pro 12.9 M2 256Go WiFi', 'ipad-pro-12-9-m2-256go', 'Tablette Apple ultra puissante avec puce M2 et écran Liquid Retina XDR', 1399.00, 1299.00, 10, 4, 1, 'iPad Pro 12.9', NULL, NULL, NULL, '{\"ecran\":\"12.9 pouces Liquid Retina XDR\",\"processeur\":\"Apple M2\",\"stockage\":\"256Go\",\"camera\":\"12MP\",\"batterie\":\"10h\"}', NULL, '[\"ipad-pro.jpeg\"]', 'iPad Pro 12.9 M2', 'Tablette premium Apple', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(14, 'Samsung Galaxy Tab S9 Ultra', 'galaxy-tab-s9-ultra', 'Écran AMOLED géant, S Pen inclus, Snapdragon 8 Gen 2', 1199.00, NULL, 12, 4, 2, 'Galaxy Tab S9 Ultra', NULL, NULL, NULL, '{\"ecran\":\"14.6 pouces AMOLED\",\"processeur\":\"Snapdragon 8 Gen 2\",\"ram\":\"12Go\",\"stockage\":\"256Go\"}', NULL, '[\"tab-s9.jpeg\"]', 'Galaxy Tab S9 Ultra', 'Tablette Android premium', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(15, 'Xiaomi Pad 6 128Go', 'xiaomi-pad-6-128go', 'Tablette performante avec écran 144Hz et Snapdragon 870', 399.00, 349.00, 20, 4, 3, 'Pad 6', NULL, NULL, NULL, '{\"ecran\":\"11 pouces 144Hz\",\"processeur\":\"Snapdragon 870\",\"ram\":\"6Go\",\"stockage\":\"128Go\"}', NULL, '[\"pad6.jpeg\"]', 'Xiaomi Pad 6', 'Excellent rapport qualité prix', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(16, 'Lenovo Tab P12', 'lenovo-tab-p12', 'Tablette polyvalente avec grand écran et bonne autonomie', 349.00, NULL, 18, 4, 8, 'Tab P12', NULL, NULL, NULL, '{\"ecran\":\"12.7 pouces\",\"processeur\":\"MediaTek\",\"ram\":\"8Go\",\"stockage\":\"128Go\"}', NULL, '[\"lenovo-tab.jpeg\"]', 'Lenovo Tab P12', 'Tablette polyvalente', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(17, 'Huawei MatePad 11.5', 'huawei-matepad-11-5', 'Tablette élégante avec écran 120Hz et stylet compatible', 299.00, 269.00, 14, 4, 17, 'MatePad', NULL, NULL, NULL, '{\"ecran\":\"11.5 pouces 120Hz\",\"ram\":\"6Go\",\"stockage\":\"128Go\",\"batterie\":\"7700mAh\"}', NULL, '[\"matepad.jpeg\"]', 'Huawei MatePad 11.5', 'Tablette fluide et légère', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(18, 'PC Gamer RTX 4080 i9', 'pc-gamer-rtx4080-i9', 'PC fixe ultra gaming avec RTX 4080 et Intel i9', 2899.00, 2699.00, 5, 3, NULL, 'PC Gamer', NULL, NULL, NULL, '{\"cpu\":\"Intel i9\",\"gpu\":\"RTX 4080\",\"ram\":\"32Go\",\"stockage\":\"2To SSD\"}', NULL, '[\"pc-gamer1.jpeg\"]', 'PC Gamer RTX 4080', 'Ultra performance gaming', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(19, 'PC Gamer RTX 4070 Ryzen 7', 'pc-gamer-rtx4070-ryzen7', 'Configuration gaming équilibrée avec Ryzen 7 et RTX 4070', 1999.00, 1899.00, 7, 3, NULL, 'PC Gamer', NULL, NULL, NULL, '{\"cpu\":\"Ryzen 7\",\"gpu\":\"RTX 4070\",\"ram\":\"16Go\",\"stockage\":\"1To SSD\"}', NULL, '[\"pc-gamer2.jpeg\"]', 'PC Gamer RTX 4070', 'Gaming performant', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(20, 'PC Bureautique Ryzen 5', 'pc-bureautique-ryzen5', 'PC idéal pour travail et navigation', 699.00, NULL, 15, 3, NULL, 'PC Bureau', NULL, NULL, NULL, '{\"cpu\":\"Ryzen 5\",\"ram\":\"16Go\",\"stockage\":\"512Go SSD\"}', NULL, '[\"pc-bureau.jpeg\"]', 'PC Bureautique', 'Usage quotidien', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(21, 'PC Creator RTX 4060', 'pc-creator-rtx4060', 'PC pour montage vidéo et création graphique', 1599.00, NULL, 6, 3, NULL, 'PC Creator', NULL, NULL, NULL, '{\"cpu\":\"Intel i7\",\"gpu\":\"RTX 4060\",\"ram\":\"32Go\",\"stockage\":\"1To SSD\"}', NULL, '[\"pc-creator.jpeg\"]', 'PC Creator', 'Création et montage', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(22, 'Mini PC Intel NUC i5', 'mini-pc-intel-nuc-i5', 'Mini PC compact et performant', 599.00, 549.00, 10, 3, NULL, 'Intel NUC', NULL, NULL, NULL, '{\"cpu\":\"Intel i5\",\"ram\":\"16Go\",\"stockage\":\"512Go SSD\"}', NULL, '[\"mini-pc.jpeg\"]', 'Mini PC Intel', 'Compact et efficace', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(23, 'Clavier Logitech MX Keys', 'logitech-mx-keys', 'Clavier sans fil haut de gamme rétroéclairé', 129.00, 109.00, 30, 5, 11, 'MX Keys', NULL, NULL, NULL, '{\"type\":\"Sans fil\",\"retroeclairage\":\"Oui\",\"autonomie\":\"10 jours\"}', NULL, '[\"mx-keys.jpeg\"]', 'Logitech MX Keys', 'Clavier premium', '2026-04-02 17:23:27', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(24, 'Casque Sony WH-1000XM5', 'sony-wh1000xm5', 'Casque à réduction de bruit haut de gamme', 399.00, 349.00, 20, 5, 16, 'WH-1000XM5', NULL, NULL, NULL, '{\"type\":\"Bluetooth\",\"reduction_bruit\":\"Oui\",\"autonomie\":\"30h\"}', NULL, '[\"casquesony.jpeg\"]\r\n', 'Sony WH-1000XM5', 'Casque premium', '2026-04-02 17:23:27', '2026-04-08 18:05:34', 1, 0, 0, 0.00),
(25, 'Google Pixel 8 Pro 128Go', 'pixel-8-pro-128go', 'Smartphone Google avec IA avancée et photo exceptionnelle', 1099.00, 999.00, 14, 1, 5, 'Pixel 8 Pro', NULL, NULL, NULL, '{\"ecran\":\"6.7 pouces OLED\",\"processeur\":\"Tensor G3\",\"ram\":\"12Go\",\"stockage\":\"128Go\"}', NULL, '[\"pixel8.jpeg\"]', 'Pixel 8 Pro', 'Google flagship', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(26, 'OnePlus 12 256Go', 'oneplus-12-256go', 'Smartphone rapide avec Snapdragon 8 Gen 3', 899.00, NULL, 20, 1, 4, 'OnePlus 12', NULL, NULL, NULL, '{\"ecran\":\"6.8 pouces AMOLED\",\"ram\":\"12Go\",\"stockage\":\"256Go\"}', NULL, '[\"oneplus12.jpeg\"]', 'OnePlus 12', 'Performance rapide', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(27, 'Samsung Galaxy A55', 'galaxy-a55', 'Smartphone milieu de gamme performant', 499.00, 449.00, 30, 1, 2, 'Galaxy A55', NULL, NULL, NULL, '{\"ecran\":\"6.6 pouces AMOLED\",\"ram\":\"8Go\",\"stockage\":\"128Go\"}', NULL, '[\"a55.jpeg\"]', 'Galaxy A55', 'Bon rapport qualité prix', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(28, 'Xiaomi Redmi Note 13 Pro', 'redmi-note-13-pro', 'Smartphone abordable avec bon appareil photo', 399.00, 349.00, 25, 1, 3, 'Redmi Note 13', NULL, NULL, NULL, '{\"ecran\":\"6.67 pouces\",\"ram\":\"8Go\",\"stockage\":\"256Go\"}', NULL, '[\"redmi13.jpeg\"]', 'Redmi Note 13 Pro', 'Petit prix performant', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(29, 'HP Pavilion 15 Ryzen 7', 'hp-pavilion-15-ryzen7', 'PC portable polyvalent pour travail et loisirs', 899.00, NULL, 18, 2, 9, 'Pavilion 15', NULL, NULL, NULL, '{\"cpu\":\"Ryzen 7\",\"ram\":\"16Go\",\"stockage\":\"512Go SSD\",\"ecran\":\"15.6 pouces\"}', NULL, '[\"hp15.jpeg\"]', 'HP Pavilion 15', 'Polyvalent', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(30, 'Dell XPS 13 Plus', 'dell-xps-13-plus', 'Ultrabook premium design compact', 1399.00, 1299.00, 10, 2, 10, 'XPS 13', NULL, NULL, NULL, '{\"cpu\":\"Intel i7\",\"ram\":\"16Go\",\"stockage\":\"1To SSD\",\"ecran\":\"13.4 pouces\"}', NULL, '[\"xps13.jpeg\"]', 'Dell XPS 13', 'Ultrabook premium', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(31, 'Lenovo Legion 5 RTX 4060', 'lenovo-legion-5-rtx4060', 'PC gaming puissant', 1599.00, 1499.00, 12, 2, 8, 'Legion 5', NULL, NULL, NULL, '{\"cpu\":\"Ryzen 7\",\"gpu\":\"RTX 4060\",\"ram\":\"16Go\",\"stockage\":\"1To SSD\"}', NULL, '[\"legion5.jpeg\"]', 'Lenovo Legion 5', 'Gaming', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(32, 'Acer Aspire 5 i5', 'acer-aspire-5-i5', 'PC portable abordable', 699.00, NULL, 20, 2, 19, 'Aspire 5', NULL, NULL, NULL, '{\"cpu\":\"Intel i5\",\"ram\":\"8Go\",\"stockage\":\"512Go SSD\"}', NULL, '[\"aspire5.jpeg\"]', 'Acer Aspire 5', 'Budget', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(33, 'MacBook Air M2 13', 'macbook-air-m2-13', 'Ultrabook Apple léger et puissant', 1299.00, NULL, 9, 2, 1, 'MacBook Air', NULL, NULL, NULL, '{\"puce\":\"M2\",\"ram\":\"16Go\",\"stockage\":\"512Go SSD\"}', NULL, '[\"mba-m2.jpeg\"]', 'MacBook Air M2', 'Portable Apple', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(34, 'Amazon Fire HD 10', 'fire-hd-10', 'Tablette multimédia abordable', 199.00, 179.00, 25, 4, NULL, 'Fire HD 10', NULL, NULL, NULL, '{\"ecran\":\"10 pouces\",\"stockage\":\"64Go\"}', NULL, '[\"firehd10.jpeg\"]', 'Fire HD 10', 'Petit prix', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(35, 'Samsung Galaxy Tab A9+', 'tab-a9-plus', 'Tablette Android entrée de gamme', 249.00, NULL, 22, 4, 2, 'Tab A9+', NULL, NULL, NULL, '{\"ecran\":\"11 pouces\",\"ram\":\"4Go\",\"stockage\":\"64Go\"}', NULL, '[\"taba9.jpeg\"]', 'Galaxy Tab A9+', 'Tablette simple', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(36, 'Lenovo Tab M10', 'lenovo-tab-m10', 'Tablette familiale', 199.00, NULL, 18, 4, 8, 'Tab M10', NULL, NULL, NULL, '{\"ecran\":\"10.1 pouces\",\"ram\":\"4Go\"}', NULL, '[\"tabm10.jpeg\"]', 'Lenovo Tab M10', 'Usage basique', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(37, 'PC Gamer RTX 4060 i5', 'pc-gamer-rtx4060-i5', 'PC gaming entrée de gamme', 1299.00, NULL, 10, 3, NULL, 'PC Gamer', NULL, NULL, NULL, '{\"cpu\":\"Intel i5\",\"gpu\":\"RTX 4060\",\"ram\":\"16Go\"}', NULL, '[\"pc1.jpeg\"]', 'PC Gamer', 'Gaming', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(38, 'PC Gamer RTX 4070 i7', 'pc-gamer-rtx4070-i7', 'PC gaming performant', 1999.00, NULL, 8, 3, NULL, 'PC Gamer', NULL, NULL, NULL, '{\"cpu\":\"Intel i7\",\"gpu\":\"RTX 4070\",\"ram\":\"32Go\"}', NULL, '[\"pc2.jpeg\"]', 'PC Gamer RTX 4070', 'Gaming', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(39, 'PC Bureau Intel i3', 'pc-bureau-i3', 'PC bureautique simple', 499.00, NULL, 20, 3, NULL, 'PC Bureau', NULL, NULL, NULL, '{\"cpu\":\"Intel i3\",\"ram\":\"8Go\"}', NULL, '[\"pcb.jpeg\"]', 'PC Bureau', 'Bureau', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(41, 'Tapis de souris XXL RGB', 'tapis-souris-rgb', 'Tapis gaming avec RGB', 39.00, NULL, 50, 5, NULL, 'Tapis RGB', NULL, NULL, NULL, '{\"taille\":\"XXL\",\"rgb\":\"Oui\"}', NULL, '[\"tapis.jpeg\"]', 'Tapis RGB', 'Gaming', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(42, 'Webcam Logitech C920', 'logitech-c920', 'Webcam Full HD pour streaming', 99.00, 79.00, 25, 5, 11, 'C920', NULL, NULL, NULL, '{\"resolution\":\"1080p\",\"micro\":\"Oui\"}', NULL, '[\"c920.jpeg\"]', 'Logitech C920', 'Streaming', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(43, 'Micro Blue Yeti', 'blue-yeti', 'Microphone USB professionnel', 149.00, NULL, 18, 5, NULL, 'Yeti', NULL, NULL, NULL, '{\"type\":\"USB\",\"qualite\":\"Pro\"}', NULL, '[\"yeti.jpeg\"]', 'Blue Yeti', 'Audio', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(44, 'Support PC portable', 'support-pc', 'Support ergonomique aluminium', 49.00, NULL, 40, 5, NULL, 'Support', NULL, NULL, NULL, '{\"materiau\":\"Aluminium\"}', NULL, '[\"support.jpeg\"]', 'Support PC', 'Ergonomie', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(45, 'RTX 4070 Super', 'rtx-4070-super', 'Carte graphique performante', 699.00, NULL, 10, 6, NULL, 'RTX 4070', NULL, NULL, NULL, '{\"memoire\":\"12Go\"}', NULL, '[\"4070.jpeg\"]', 'RTX 4070 Super', 'GPU', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(46, 'RTX 4060', 'rtx-4060', 'Carte graphique gaming', 399.00, NULL, 15, 6, NULL, 'RTX 4060', NULL, NULL, NULL, '{\"memoire\":\"8Go\"}', NULL, '[\"4060.jpeg\"]', 'RTX 4060', 'GPU', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(47, 'Ryzen 5 7600X', 'ryzen-5-7600x', 'Processeur AMD performant', 299.00, NULL, 20, 6, NULL, 'Ryzen 5', NULL, NULL, NULL, '{\"cores\":\"6\",\"boost\":\"5.3GHz\"}', NULL, '[\"r5.jpeg\"]', 'Ryzen 5', 'CPU', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(48, 'Intel i5-14600K', 'intel-i5-14600k', 'CPU Intel nouvelle génération', 349.00, NULL, 18, 6, NULL, 'i5', NULL, NULL, NULL, '{\"cores\":\"14\"}', NULL, '[\"i5.jpeg\"]', 'Intel i5', 'CPU', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(49, 'RAM Corsair 32Go DDR5', 'ram-32go-ddr5', 'Mémoire vive rapide', 179.00, NULL, 30, 6, 13, 'DDR5', NULL, NULL, NULL, '{\"capacite\":\"32Go\"}', NULL, '[\"ram.jpeg\"]', 'RAM 32Go', 'Mémoire', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00),
(50, 'SSD Samsung 1To NVMe', 'ssd-1to-nvme', 'Stockage ultra rapide', 129.00, 109.00, 35, 6, 2, 'SSD', NULL, NULL, NULL, '{\"capacite\":\"1To\",\"type\":\"NVMe\"}', NULL, '[\"ssd.jpeg\"]', 'SSD 1To', 'Stockage', '2026-04-08 02:21:19', '2026-04-08 17:27:53', 1, 0, 0, 0.00);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `role` enum('client','admin') DEFAULT 'client',
  `avatar` varchar(255) DEFAULT 'avatar-default.png',
  `date_inscription` datetime DEFAULT current_timestamp(),
  `derniere_connexion` datetime DEFAULT NULL,
  `actif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `adresse`, `role`, `avatar`, `date_inscription`, `derniere_connexion`, `actif`) VALUES
(1, 'Administrateur', 'Master', 'admin@techzone.com', 'Lyes200406', '0123456789', NULL, 'admin', 'avatar-default.png', '2026-03-25 17:06:15', NULL, 1),
(2, 'Manager', 'Tech', 'manager@techzone.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', NULL, 'admin', 'avatar-default.png', '2026-03-25 17:06:15', NULL, 1),
(3, 'YAHIAOUI', 'LYES', 'lyesyahiaoui1007@gmail.com', '$2y$10$M2SumZbWd7DLureivllcTeqFGx9vFQifAEe.thyfu3jT6f0WnHYH2', '0619987859', '33Boulevard Gallieni\r\nappart3504 Gallieni 2', 'client', 'avatar-default.png', '2026-04-01 15:04:50', '2026-04-08 19:54:24', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utilisateur` (`id_utilisateur`),
  ADD KEY `id_produit` (`id_produit`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_commande` (`numero_commande`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `lignes_commande`
--
ALTER TABLE `lignes_commande`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_commande` (`id_commande`),
  ADD KEY `id_produit` (`id_produit`);

--
-- Index pour la table `marques`
--
ALTER TABLE `marques`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_panier` (`id_utilisateur`,`id_produit`),
  ADD KEY `id_produit` (`id_produit`);

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `categorie_id` (`categorie_id`),
  ADD KEY `marque_id` (`marque_id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `lignes_commande`
--
ALTER TABLE `lignes_commande`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `marques`
--
ALTER TABLE `marques`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT pour la table `panier`
--
ALTER TABLE `panier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `avis_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `avis_ibfk_2` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `lignes_commande`
--
ALTER TABLE `lignes_commande`
  ADD CONSTRAINT `lignes_commande_ibfk_1` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id`),
  ADD CONSTRAINT `lignes_commande_ibfk_2` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `panier_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `panier_ibfk_2` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id`);

--
-- Contraintes pour la table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `produits_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `produits_ibfk_2` FOREIGN KEY (`marque_id`) REFERENCES `marques` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
