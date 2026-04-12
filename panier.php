<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Gestion de l'ajout au panier depuis l'URL
if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    $qty = 1; // Quantité par défaut
    if (isLoggedIn()) {
        if (addToCart($db->pdo, $product_id, $qty)) {
            header('Location: panier.php?success=added');
            exit;
        } else {
            header('Location: produits.php?error=cart');
            exit;
        }
    } else {
        header('Location: connexion.php?from=panier&add=' . $product_id);
        exit;
    }
}

if (!isLoggedIn()) {
    header('Location: connexion.php?from=panier');
    exit;
}

$total = 0;
$cartItems = [];

try {
    $stmt = $db->pdo->prepare("
        SELECT p.*, pan.quantite, pan.prix_unitaire, 
               pan.quantite * pan.prix_unitaire as total_ligne,
               c.nom as categorie_nom
        FROM panier pan 
        JOIN produits p ON pan.id_produit = p.id 
        LEFT JOIN categories c ON p.categorie_id = c.id
        WHERE pan.id_utilisateur = ? AND p.actif = 1
        ORDER BY pan.date_ajout DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $cartItems = $stmt->fetchAll();
    
    foreach ($cartItems as $item) {
        $total += $item['total_ligne'];
    }
} catch (PDOException $e) {
    $error = "Erreur panier : " . $e->getMessage();
}

if ($_POST) {
    if (isset($_POST['remove'])) {
        $stmt = $db->pdo->prepare("DELETE FROM panier WHERE id_utilisateur = ? AND id_produit = ?");
        $stmt->execute([$_SESSION['user_id'], $_POST['product_id']]);
        header('Location: panier.php');
        exit;
    }
    
    if (isset($_POST['update'])) {
        $product_id = $_POST['product_id'];
        $quantity = max(1, (int)$_POST['quantity']);
        
        $stmt = $db->pdo->prepare("SELECT stock FROM produits WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
        
        if ($quantity <= $product['stock']) {
            $stmt = $db->pdo->prepare("
                UPDATE panier 
                SET quantite = ? 
                WHERE id_utilisateur = ? AND id_produit = ?
            ");
            $stmt->execute([$quantity, $_SESSION['user_id'], $product_id]);
        }
        header('Location: panier.php');
        exit;
    }
    
    if (isset($_POST['passer_commande'])) {
        $numero = 'CMD-' . date('Ymd-His');
        $stmt = $db->pdo->prepare("
            INSERT INTO commandes (id_utilisateur, numero_commande, total_ttc, statut) 
            VALUES (?, ?, ?, 'payee')
        ");
        $stmt->execute([$_SESSION['user_id'], $numero, $total]);
        
        $stmt = $db->pdo->prepare("DELETE FROM panier WHERE id_utilisateur = ?");
        $stmt->execute([$_SESSION['user_id']]);
        
        $success = "✅ Commande #$numero passée ! (Simulation sans paiement)";
    }
}

// Gestion du message de succès pour ajout au panier
if (isset($_GET['success']) && $_GET['success'] === 'added') {
    $success = "✅ Produit ajouté au panier !";
}

$pageTitle = "Mon Panier";
include __DIR__ . '/header.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-16">
        <div class="w-24 h-24 bg-gradient-to-br from-[#6C63FF] to-[#3B82F6] rounded-3xl mx-auto flex items-center justify-center mb-8 shadow-2xl">
            <i class="fas fa-shopping-cart text-3xl text-white"></i>
        </div>
        <h1 class="text-4xl md:text-5xl font-black bg-gradient-to-r from-white via-[#A78BFA] to-[#0EA5E9] bg-clip-text text-transparent mb-4">
            Mon Panier
        </h1>
        <p class="text-xl text-[rgba(200,210,255,0.7)]">
            <?= count($cartItems) ?> article<?= count($cartItems)>1 ? 's' : '' ?>
        </p>
    </div>

    <?php if (isset($success)): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-8 rounded-3xl mb-12 text-center">
            <?= $success ?>
            <a href="../produits.php" class="inline-block mt-4 btn-primary py-3 px-8">
                Continuer mes achats
            </a>
        </div>
    <?php endif; ?>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-32">
            <i class="fas fa-shopping-basket text-6xl text-[rgba(200,210,255,0.2)] mb-8"></i>
            <h2 class="text-3xl font-bold text-white mb-4">Votre panier est vide</h2>
            <p class="text-xl text-[rgba(200,210,255,0.7)] mb-12">Ajoutez des produits depuis la boutique</p>
            <a href="../produits.php" class="inline-block btn-primary py-4 px-12 text-xl">
                <i class="fas fa-arrow-left mr-2"></i>Commencer mes achats
            </a>
        </div>
    <?php else: ?>
        
        <!-- Tableau panier -->
        <div class="glass overflow-hidden mb-12">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[rgba(255,255,255,0.03)]">
                        <tr>
                            <th class="px-8 py-6 text-left text-xl font-bold text-white">Produit</th>
                            <th class="px-6 py-6 text-center text-lg font-semibold text-[rgba(200,210,255,0.8)]">Quantité</th>
                            <th class="px-6 py-6 text-right text-lg font-semibold text-[rgba(200,210,255,0.8)]">Prix unitaire</th>
                            <th class="px-6 py-6 text-right text-lg font-semibold text-[rgba(200,210,255,0.8)]">Total</th>
                            <th class="px-6 py-6 text-center"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[rgba(255,255,255,0.08)]">
                        <?php foreach ($cartItems as $item): ?>
                            <tr class="hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                <td class="px-8 py-8">
                                    <div class="flex items-center space-x-4">
                                        <?php 
                                        $images = json_decode($item['images'] ?? '[]', true);
                                        $img = $images[0] ?? 'no-image.jpg';
                                        ?>
                                        <img src="/images/<?= htmlspecialchars($img) ?>" 
                                             alt="<?= htmlspecialchars($item['nom']) ?>" 
                                             class="w-20 h-20 rounded-2xl object-cover shadow-lg">
                                        <div>
                                            <h3 class="font-bold text-lg text-white mb-1 line-clamp-2">
                                                <?= htmlspecialchars($item['nom']) ?>
                                            </h3>
                                            <p class="text-sm text-[rgba(200,210,255,0.7)]"><?= htmlspecialchars($item['categorie_nom']) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-8 text-center">
                                    <form method="POST" class="inline-flex items-center space-x-2">
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="update" class="w-12 h-12 bg-[rgba(255,255,255,0.05)] hover:bg-[rgba(255,255,255,0.1)] rounded-xl flex items-center justify-center text-white transition-all">
                                            <i class="fas fa-minus text-sm"></i>
                                        </button>
                                        <input type="number" name="quantity" value="<?= $item['quantite'] ?>" 
                                               min="1" max="<?= $item['stock'] ?>" 
                                               class="w-20 h-12 text-center text-xl font-bold bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/50 focus:border-[#6C63FF] text-white">
                                        <button type="submit" name="update" class="w-12 h-12 bg-[rgba(255,255,255,0.05)] hover:bg-[rgba(255,255,255,0.1)] rounded-xl flex items-center justify-center text-white transition-all">
                                            <i class="fas fa-plus text-sm"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-8 text-right">
                                    <span class="text-2xl font-bold text-emerald-400">
                                        €<?= number_format($item['prix_unitaire'], 2) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-8 text-right">
                                    <span class="text-2xl font-bold text-white">
                                        €<?= number_format($item['total_ligne'], 2) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-8 text-center">
                                    <form method="POST" class="inline" onsubmit="return confirm('Supprimer <?= htmlspecialchars($item['nom']) ?> ?')">
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="remove" 
                                                class="w-12 h-12 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-xl flex items-center justify-center transition-all">
                                            <i class="fas fa-trash text-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Résumé + commande -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div class="glass p-10">
                <h3 class="text-3xl font-black text-white mb-8 flex items-center">
                    <i class="fas fa-receipt mr-4 text-emerald-400 text-3xl"></i>
                    Résumé
                </h3>
                <div class="space-y-4 mb-8 text-2xl">
                    <div class="flex justify-between py-3 border-b border-[rgba(255,255,255,0.08)]">
                        <span class="text-[rgba(200,210,255,0.8)]">Sous-total (<?= count($cartItems) ?> article<?= count($cartItems)>1?'s':'' ?>)</span>
                        <span class="text-white">€<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-[rgba(255,255,255,0.08)]">
                        <span class="text-[rgba(200,210,255,0.8)]">Livraison</span>
                        <span class="text-emerald-400 font-bold">Gratuite</span>
                    </div>
                    <div class="flex justify-between pt-6 border-t-2 border-emerald-500/50 text-3xl font-black">
                        <span class="text-white">Total</span>
                        <span class="text-emerald-400">€<?= number_format($total, 2) ?></span>
                    </div>
                </div>
            </div>
            
            <div class="glass p-10">
                <div class="space-y-4">
                    <a href="../produits.php" class="block w-full btn-ghost justify-center text-center py-4">
                        <i class="fas fa-plus mr-3"></i>Continuer mes achats
                    </a>
                    <button form="checkout-form" 
                            class="w-full btn-primary justify-center text-2xl py-6">
                        <i class="fas fa-credit-card text-2xl"></i>
                        <span>Passer la commande (Simulation)</span>
                    </button>
                </div>
                <form id="checkout-form" method="POST" class="mt-8 pt-8 border-t border-[rgba(255,255,255,0.08)]">
                    <button type="submit" name="passer_commande" 
                            class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-4 px-8 rounded-2xl text-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all">
                        <i class="fas fa-check-double mr-3"></i>Commander (Gratuit)
                    </button>
                </form>
                <div class="mt-8 p-6 bg-[rgba(16,185,129,0.1)] rounded-2xl text-center border border-emerald-500/20">
                    <i class="fas fa-shield-alt text-emerald-400 text-2xl mb-3"></i>
                    <p class="font-semibold text-white mb-1">✅ Livraison gratuite</p>
                    <p class="text-sm text-[rgba(200,210,255,0.7)]">Dès 50€ d'achat</p>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>
</body>
</html>