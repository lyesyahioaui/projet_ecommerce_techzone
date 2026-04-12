<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isAdmin()) {
    header('Location: connexion.php?from=admin');
    exit;
}

// Fallback slug function if not in functions.php
if (!function_exists('createSlug')) {
    function createSlug($str) {
        $str = mb_strtolower(trim($str), 'UTF-8');
        $str = preg_replace('/[àáâãäå]/u', 'a', $str);
        $str = preg_replace('/[èéêë]/u', 'e', $str);
        $str = preg_replace('/[ìíîï]/u', 'i', $str);
        $str = preg_replace('/[òóôõö]/u', 'o', $str);
        $str = preg_replace('/[ùúûü]/u', 'u', $str);
        $str = preg_replace('/[ç]/u', 'c', $str);
        $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
        $str = preg_replace('/[\s-]+/', '-', $str);
        return trim($str, '-');
    }
}

$message = '';
$error = '';

// AJOUT PRODUIT
if ($_POST && isset($_POST['add_product'])) {
    try {
        $nom = trim($_POST['nom'] ?? '');
        $slug = createSlug($nom);
        $description = trim($_POST['description'] ?? '');
        $prix = isset($_POST['prix']) ? (float)$_POST['prix'] : 0;
        $prix_promo = isset($_POST['prix_promo']) && $_POST['prix_promo'] !== '' ? (float)$_POST['prix_promo'] : null;
        $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 0;
        $categorie_id = isset($_POST['categorie_id']) ? (int)$_POST['categorie_id'] : null;
        $marque_id = !empty($_POST['marque_id']) ? (int)$_POST['marque_id'] : null;
        $modele = trim($_POST['modele'] ?? '');

        $images_raw = trim($_POST['images'] ?? '');
        $images = array_filter(array_map('trim', explode(',', $images_raw)));
        $images_json = json_encode($images);

        $specs_array = array_filter($_POST['specs'] ?? [], function ($value) {
            return trim((string)$value) !== '';
        });
        $specs_json = json_encode($specs_array);

        if (empty($nom) || $prix <= 0 || $stock < 0 || empty($categorie_id)) {
            throw new Exception('Le nom, le prix, le stock et la catégorie sont obligatoires.');
        }

        $stmt = $db->pdo->prepare("
            INSERT INTO produits (nom, slug, description, prix, prix_promo, stock, categorie_id, marque_id, modele, images, specifications) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $nom,
            $slug,
            $description,
            $prix,
            $prix_promo,
            $stock,
            $categorie_id,
            $marque_id,
            $modele,
            $images_json,
            $specs_json
        ]);
        $message = "✅ Produit ajouté avec succès !";
    } catch (PDOException $e) {
        if (isset($e->errorInfo[1]) && $e->errorInfo[1] === 1062) {
            $error = '❌ Un produit avec ce nom existe déjà, changez le nom ou ajoutez un suffixe.';
        } else {
            $error = '❌ Erreur : ' . $e->getMessage();
        }
    } catch (Exception $e) {
        $error = '❌ ' . $e->getMessage();
    }
}

// AJOUT ADHERENT
if ($_POST && isset($_POST['add_member'])) {
    try {
        $nom = trim($_POST['nom_member'] ?? '');
        $prenom = trim($_POST['prenom_member'] ?? '');
        $email = trim($_POST['email_member'] ?? '');
        $telephone = trim($_POST['telephone_member'] ?? '');
        $adresse = trim($_POST['adresse_member'] ?? '');
        $password = $_POST['password_member'] ?? '';
        $password_confirm = $_POST['password_confirm_member'] ?? '';
        $role = in_array($_POST['role_member'] ?? 'client', ['client', 'admin']) ? $_POST['role_member'] : 'client';

        if (empty($nom) || empty($email) || empty($password) || empty($password_confirm)) {
            throw new Exception('Le nom, l’email et le mot de passe sont obligatoires.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Email invalide.');
        }
        if ($password !== $password_confirm) {
            throw new Exception('Les mots de passe ne correspondent pas.');
        }
        if (strlen($password) < 6) {
            throw new Exception('Le mot de passe doit contenir au moins 6 caractères.');
        }

        $stmt = $db->pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new Exception('Cet email est déjà utilisé.');
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, adresse, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $hashed_password, $telephone, $adresse, $role]);

        $message = '✅ Adhérent ajouté avec succès !';
    } catch (Exception $e) {
        $error = '❌ ' . $e->getMessage();
    }
}

// SUPPRESSION
if (isset($_GET['delete'])) {
    try {
        $stmt = $db->pdo->prepare("DELETE FROM produits WHERE id = ?");
        $stmt->execute([(int)$_GET['delete']]);
        $message = "✅ Produit supprimé !";
    } catch (PDOException $e) {
        $error = "❌ Erreur suppression";
    }
}

// LISTE PRODUITS + CATEGORIES/MARQUES
$stmt = $db->pdo->query("SELECT * FROM categories ORDER BY ordre, nom");
$categories = $stmt->fetchAll();

$stmt = $db->pdo->query("SELECT * FROM marques ORDER BY nom");
$marques = $stmt->fetchAll();

$stmt = $db->pdo->query("
    SELECT p.*, c.nom as categorie_nom, m.nom as marque_nom 
    FROM produits p 
    LEFT JOIN categories c ON p.categorie_id = c.id 
    LEFT JOIN marques m ON p.marque_id = m.id 
    ORDER BY p.date_ajout DESC 
    LIMIT 20
");
$produits = $stmt->fetchAll();
$usersStmt = $db->pdo->query("SELECT id, nom, prenom, email, role, actif, date_inscription FROM utilisateurs ORDER BY date_inscription DESC LIMIT 20");
$users = $usersStmt->fetchAll();
$pageTitle = "Administration";
include __DIR__ . '/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Admin -->
    <div class="bg-gradient-to-r from-orange-500 to-red-600 text-white rounded-2xl p-6 mb-8 text-center shadow-xl">
        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fas fa-crown text-lg text-orange-500"></i>
        </div>
        <h1 class="text-base font-bold mb-2 drop-shadow-lg">Administration</h1>
        <p class="text-sm opacity-90">Gestion complète des produits</p>
        <div class="flex justify-center space-x-4 mt-4 text-sm">
            <span><i class="fas fa-plus mr-1"></i>Ajouter</span>
            <span><i class="fas fa-edit mr-1"></i>Modifier</span>
            <span><i class="fas fa-trash mr-1"></i>Supprimer</span>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-2xl mb-6 shadow-lg">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-500/10 border border-red-500/30 text-red-300 p-4 rounded-2xl mb-6 shadow-lg">
            <?= $error ?>
        </div>
    <?php endif; ?>
    <!-- Formulaire AJOUT -->
    <div class="glass p-6 mb-8">
        <h2 class="text-xl font-black text-white mb-6 flex items-center">
            <i class="fas fa-plus-circle mr-3 text-emerald-400"></i>
            Ajouter un produit
        </h2>
        
        <form method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Nom du produit *</label>
                    <input type="text" name="nom" required 
                           class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                           placeholder="iPhone 15 Pro Max 256Go Titan Noir">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Catégorie *</label>
                    <select name="categorie_id" required class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white">
                        <option value="">Choisir catégorie</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Marque</label>
                    <select name="marque_id" class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white">
                        <option value="">Sans marque</option>
                        <?php foreach ($marques as $marque): ?>
                            <option value="<?= $marque['id'] ?>"><?= htmlspecialchars($marque['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Prix * (€)</label>
                    <input type="number" name="prix" step="0.01" required min="0"
                           class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 text-white">
                </div>
            </div>
            
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Prix promo (€)</label>
                    <input type="number" name="prix_promo" step="0.01" min="0"
                           class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-orange-500/30 focus:border-orange-500 text-white"
                           placeholder="Laisser vide pour prix normal">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Stock *</label>
                    <input type="number" name="stock" required min="0"
                           class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Modèle</label>
                    <input type="text" name="modele" 
                           class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                           placeholder="iPhone 15 Pro Max">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-white mb-2">Images (URLs séparées par virgule)</label>
                    <input type="text" name="images" 
                           class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 text-white"
                           placeholder="image1.jpg, image2.jpg, image3.jpg">
                </div>
            </div>
            
            <div class="lg:col-span-2">
                <label class="block text-sm font-semibold text-white mb-2">Description</label>
                <textarea name="description" rows="6" 
                          class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white resize-vertical"
                          placeholder="Description détaillée du produit..."></textarea>
            </div>
            
            <div class="lg:col-span-2 bg-[rgba(255,255,255,0.03)] p-4 rounded-2xl">
                <label class="block text-sm font-semibold text-white mb-2">Caractéristiques techniques (JSON simple)</label>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                    <div>
                        <label class="block text-xs font-semibold text-[rgba(200,210,255,0.8)] mb-2">Écran</label>
                        <input type="text" name="specs[ecran]" class="w-full px-3 py-2 rounded-lg bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white" placeholder="6.7\" AMOLED 120Hz">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[rgba(200,210,255,0.8)] mb-2">Processeur</label>
                        <input type="text" name="specs[processeur]" class="w-full px-3 py-2 rounded-lg bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white" placeholder="Snapdragon 8 Gen 3">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[rgba(200,210,255,0.8)] mb-2">RAM</label>
                        <input type="text" name="specs[ram]" class="w-full px-3 py-2 rounded-lg bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white" placeholder="12Go">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[rgba(200,210,255,0.8)] mb-2">Stockage</label>
                        <input type="text" name="specs[stockage]" class="w-full px-3 py-2 rounded-lg bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white" placeholder="256Go">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[rgba(200,210,255,0.8)] mb-2">Caméra</label>
                        <input type="text" name="specs[cam_Ar]" class="w-full px-3 py-2 rounded-lg bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white" placeholder="48MP triple">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[rgba(200,210,255,0.8)] mb-2">Batterie</label>
                        <input type="text" name="specs[batterie]" class="w-full px-3 py-2 rounded-lg bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white" placeholder="5000mAh">
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-2 flex gap-6">
                <button type="submit" name="add_product" 
                        class="flex-1 btn-primary py-3 text-sm flex items-center justify-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>Ajouter le produit</span>
                </button>
                <a href="#liste-produits" class="flex-1 btn-ghost py-3 text-sm text-center flex items-center justify-center">
                    <i class="fas fa-list mr-3"></i> Voir la liste
                </a>
            </div>
        </form>
    </div>

    <!-- Formulaire ADHERENT -->
    <div class="glass p-6 mb-8">
        <h2 class="text-xl font-black text-white mb-6 flex items-center">
            <i class="fas fa-user-plus mr-3 text-emerald-400"></i>
            Ajouter un adhérent
        </h2>

        <form method="POST" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Nom *</label>
                <input type="text" name="nom_member" required
                       class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                       placeholder="Dupont">
            </div>
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Prénom</label>
                <input type="text" name="prenom_member"
                       class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                       placeholder="Jean">
            </div>
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Email *</label>
                <input type="email" name="email_member" required
                       class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                       placeholder="client@example.com">
            </div>
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Téléphone</label>
                <input type="text" name="telephone_member"
                       class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                       placeholder="06 12 34 56 78">
            </div>
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Adresse</label>
                <input type="text" name="adresse_member"
                       class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                       placeholder="12 rue des Lilas, 75001 Paris">
            </div>
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Mot de passe *</label>
                <input type="password" name="password_member" required minlength="6"
                       class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                       placeholder="••••••••">
            </div>
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Confirmer mot de passe *</label>
                <input type="password" name="password_confirm_member" required minlength="6"
                       class="w-full px-4 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white"
                       placeholder="••••••••">
            </div>
            <div>
                <label class="block text-sm font-semibold text-white mb-2">Rôle</label>
                <select name="role_member" class="w-full px-3 py-2 text-sm bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] text-white">
                    <option value="client">Client</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="lg:col-span-2 flex gap-6">
                <button type="submit" name="add_member" 
                        class="flex-1 btn-primary py-3 text-sm flex items-center justify-center space-x-2">
                    <i class="fas fa-user-plus"></i>
                    <span>Ajouter l’adhérent</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Liste ADHERENTS -->
    <div class="glass p-6 mb-8">
        <h2 class="text-xl font-black text-white mb-6 flex items-center">
            <i class="fas fa-users mr-3 text-blue-400"></i>
            Liste des adhérents (<?= count($users) ?>)
        </h2>
        <div class="overflow-x-auto shadow-xl rounded-2xl">
            <table class="w-full glass">
                <thead class="bg-[rgba(255,255,255,0.03)]">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-bold text-white rounded-tl-2xl">Nom</th>
                        <th class="px-3 py-3 text-center text-sm font-bold text-white">Email</th>
                        <th class="px-3 py-3 text-center text-sm font-bold text-white">Rôle</th>
                        <th class="px-3 py-3 text-center text-sm font-bold text-white">Inscription</th>
                        <th class="px-4 py-3 text-center text-sm font-bold text-white rounded-tr-2xl">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[rgba(255,255,255,0.08)]">
                    <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                            <td class="px-4 py-3 font-semibold text-sm text-white"><?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?></td>
                            <td class="px-3 py-3 text-center text-sm text-white"><?= htmlspecialchars($user['email']) ?></td>
                            <td class="px-3 py-3 text-center text-sm text-white"><?= htmlspecialchars($user['role']) ?></td>
                            <td class="px-3 py-3 text-center text-sm text-[rgba(200,210,255,0.8)]"><?= date('d/m/Y', strtotime($user['date_inscription'])) ?></td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-4 py-2 rounded-full text-sm font-semibold <?= $user['actif'] ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' ?>">
                                    <?= $user['actif'] ? 'Actif' : 'Désactivé' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Liste PRODUITS -->
    <div id="liste-produits" class="mt-2">
        <h2 class="text-xl font-black text-white mb-6 flex items-center">
            <i class="fas fa-list mr-3 text-blue-400"></i>
            Liste des produits (<?= count($produits) ?>)
        </h2>
        
        <div class="overflow-x-auto shadow-xl rounded-2xl">
            <table class="w-full glass">
                <thead class="bg-[rgba(255,255,255,0.03)]">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-bold text-white rounded-tl-2xl">Produit</th>
                        <th class="px-3 py-3 text-center text-sm font-bold text-white">Prix</th>
                        <th class="px-3 py-3 text-center text-sm font-bold text-white">Stock</th>
                        <th class="px-3 py-3 text-center text-sm font-bold text-white">Catégorie</th>
                        <th class="px-3 py-3 text-center text-sm font-bold text-white">Date</th>
                        <th class="px-4 py-3 text-center text-sm font-bold text-white rounded-tr-2xl">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[rgba(255,255,255,0.08)]">
                    <?php foreach ($produits as $prod): ?>
                        <tr class="hover:bg-[rgba(255,255,255,0.02)] transition-colors group">
                            <td class="px-4 py-3 font-semibold text-sm">
                                <div class="flex items-center space-x-4">
                                    <?php 
                                    $imgs = json_decode($prod['images'] ?? '[]', true);
                                    $img = $imgs[0] ?? 'no-image.jpg';
                                    ?>
                                    <img src="/images/<?= htmlspecialchars($img) ?>" alt="" class="w-10 h-10 rounded-xl object-cover shadow-lg">
                                    <div>
                                        <div class="font-bold text-white"><?= htmlspecialchars($prod['nom']) ?></div>
                                        <div class="text-sm text-[rgba(200,210,255,0.7)]"><?= htmlspecialchars($prod['marque_nom'] ?? '') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <div class="text-base font-bold <?= $prod['prix_promo'] ? 'text-emerald-400' : 'text-white' ?>">
                                    <?php if ($prod['prix_promo']): ?>
                                        €<?= number_format($prod['prix_promo'], 2) ?><br>
                                        <span class="text-xs text-[rgba(200,210,255,0.5)] line-through">€<?= number_format($prod['prix'], 2) ?></span>
                                    <?php else: ?>
                                        €<?= number_format($prod['prix'], 2) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-bold 
                                    <?= $prod['stock'] > 10 ? 'bg-emerald-500/20 text-emerald-300' : 
                                       ($prod['stock'] > 0 ? 'bg-amber-500/20 text-amber-300' : 'bg-red-500/20 text-red-300') ?>">
                                    <?= $prod['stock'] ?>
                                </span>
                             </td>
                            <td class="px-3 py-3">
                                <span class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-xl font-semibold">
                                    <?= htmlspecialchars($prod['categorie_nom']) ?>
                                </span>
                             </td>
                            <td class="px-3 py-3 text-center text-sm text-[rgba(200,210,255,0.8)]">
                                <?= date('d/m', strtotime($prod['date_ajout'])) ?>
                             </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center space-x-3">
                                    <a href="../fiche-produit.php?id=<?= $prod['id'] ?>" 
                                       class="p-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-2xl transition-all shadow-lg group">
                                        <i class="fas fa-eye group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                    <a href="#" onclick="editProduct(<?= $prod['id'] ?>)" 
                                       class="p-3 bg-orange-500/20 hover:bg-orange-500/30 text-orange-300 rounded-2xl transition-all shadow-lg">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?= $prod['id'] ?>" 
                                       onclick="return confirm('Supprimer <?= htmlspecialchars($prod['nom']) ?> ?')"
                                       class="p-3 bg-red-500/20 hover:bg-red-500/30 text-red-300 rounded-2xl transition-all shadow-lg">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                             </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($produits)): ?>
            <div class="text-center py-12 glass">
                <i class="fas fa-box-open text-6xl text-[rgba(200,210,255,0.2)] mb-4"></i>
                <h3 class="text-lg font-bold text-white mb-2">Aucun produit</h3>
                <p class="text-sm text-[rgba(200,210,255,0.7)] mb-4">Ajoutez votre premier produit ci-dessus</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function editProduct(id) {
    alert('Édition bientôt disponible ! ID: ' + id);
}
</script>

</body>
</html>