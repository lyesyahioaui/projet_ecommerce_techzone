<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: produits.php');
    exit;
}

$product_id = (int)$_GET['id'];

try {
    $product = getProductById($db->pdo, $product_id);
    if (!$product) {
        header('Location: produits.php');
        exit;
    }

    // Récupération des avis approuvés
    $stmt = $db->pdo->prepare("
        SELECT a.*, u.nom, u.prenom, AVG(a.note) as moyenne 
        FROM avis a 
        JOIN utilisateurs u ON a.id_utilisateur = u.id 
        WHERE a.id_produit = ? AND a.approuve = 1 
        GROUP BY a.id 
        ORDER BY a.date_avis DESC 
        LIMIT 5
    ");
    $stmt->execute([$product_id]);
    $avis = $stmt->fetchAll();

    // Statistiques des notes
    $stmt = $db->pdo->prepare("SELECT AVG(note) as moyenne, COUNT(*) as total FROM avis WHERE id_produit = ? AND approuve = 1");
    $stmt->execute([$product_id]);
    $stats = $stmt->fetch();

    // Produits similaires (même catégorie)
    $stmt = $db->pdo->prepare("
        SELECT * FROM produits 
        WHERE categorie_id = ? AND id != ? AND actif = 1 
        ORDER BY RAND() LIMIT 4
    ");
    $stmt->execute([$product['categorie_id'], $product_id]);
    $similaires = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = "Erreur chargement produit";
}

// Traitement du formulaire d'avis
$avis_success = $avis_error = '';
if ($_POST && isset($_POST['submit_avis']) && isLoggedIn()) {
    $note = (int)$_POST['note'];
    $titre = trim($_POST['titre']);
    $commentaire = trim($_POST['commentaire']);

    if ($note >= 1 && $note <= 5 && strlen($titre) >= 3 && strlen($commentaire) >= 10) {
        try {
            $stmt = $db->pdo->prepare("
                INSERT INTO avis (id_utilisateur, id_produit, note, titre, commentaire, approuve) 
                VALUES (?, ?, ?, ?, ?, 1)
            ");
            if ($stmt->execute([$_SESSION['user_id'], $product_id, $note, $titre, $commentaire])) {
                $avis_success = "✅ Avis envoyé et publié !";
            } else {
                $avis_error = "Erreur lors de l'enregistrement de l'avis.";
            }
        } catch (PDOException $e) {
            $avis_error = "Erreur base de données : " . $e->getMessage();
        }
    } else {
        $avis_error = "⚠️ Note (1-5), titre (3+), commentaire (10+ caractères)";
    }
}

// Ajout au panier
if ($_POST && isset($_POST['add_to_cart'])) {
    $qty = max(1, min($product['stock'], (int)($_POST['quantity'] ?? 1)));
    if (addToCart($db->pdo, $product_id, $qty)) {
        $cart_success = "✅ $qty ajouté(s) au panier !";
    }
}

$pageTitle = htmlspecialchars($product['nom'] ?? "Produit");
include __DIR__ . '/pages/header.php';
?>

<div class="section">
    <?php if (isset($error)): ?>
        <div class="text-center py-32 glass">
            <i class="fas fa-exclamation-triangle" style="font-size: 6rem; color: var(--c2); margin-bottom: 1rem;"></i>
            <h1 class="hero-title" style="font-size: 3rem;">Produit introuvable</h1>
            <a href="produits.php" class="btn-primary mt-8">← Retour à la boutique</a>
        </div>
    <?php else: ?>

    <!-- ========== GALERIE + INFOS ========== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start mb-24">
        <!-- Colonne images -->
        <div class="space-y-6">
            <?php $images = json_decode($product['images'] ?? '[]', true); ?>
            <?php if (empty($images)) $images = ['no-image.jpg']; ?>
            <div class="relative overflow-hidden rounded-3xl shadow-2xl bg-[#131629] h-[500px] lg:h-[600px]">
                <img src="/images/<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($product['nom']) ?>" class="w-full h-full object-cover">
                <?php if ($product['prix_promo']): ?>
                    <div class="prod-badge-promo" style="top: 20px; left: 20px; font-size: 1rem;">
                        -<?= round((1 - $product['prix_promo']/$product['prix'])*100) ?>%
                    </div>
                <?php endif; ?>
                <?php if ($product['stock'] == 0): ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-red-600/95 to-red-500/90 flex items-center justify-center backdrop-blur-md">
                        <div class="text-center text-white">
                            <i class="fas fa-ban text-6xl mb-4"></i>
                            <div class="text-3xl font-black">Rupture</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (count($images) > 1): ?>
                <div class="flex gap-4 overflow-x-auto pb-2">
                    <?php foreach (array_slice($images, 0, 6) as $i => $img): ?>
                        <div class="w-24 h-24 rounded-2xl overflow-hidden border-2 <?= $i===0 ? 'border-[#6C63FF]' : 'border-transparent' ?>">
                            <img src="/images/<?= htmlspecialchars($img) ?>" class="w-full h-full object-cover">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Colonne infos + achat -->
        <div class="space-y-8">
            <div class="flex flex-wrap gap-4">
                <span class="pill"><?= htmlspecialchars($product['categorienom'] ?? 'Non classé') ?></span>
                <?php if ($product['marquenom']): ?>
                    <span class="pill" style="background: rgba(167,139,250,0.2);"><?= htmlspecialchars($product['marquenom']) ?></span>
                <?php endif; ?>
            </div>
            <h1 class="section-title" style="font-size: 3rem;"><?= htmlspecialchars($product['nom']) ?></h1>

            <?php if ($stats['moyenne'] > 0): ?>
                <div class="glass p-6 flex items-center gap-6">
                    <div class="text-yellow-500 text-2xl">
                        <?= str_repeat('★', round($stats['moyenne'])) . str_repeat('☆', 5 - round($stats['moyenne'])) ?>
                    </div>
                    <div class="text-3xl font-black text-white"><?= number_format($stats['moyenne'], 1) ?></div>
                    <div class="text-muted">(<?= $stats['total'] ?> avis)</div>
                </div>
            <?php endif; ?>

            <div class="glass p-8 space-y-6">
                <div class="flex items-baseline gap-4">
                    <?php if ($product['prix_promo']): ?>
                        <span class="text-5xl font-black text-emerald-400">€<?= number_format($product['prix_promo'], 2) ?></span>
                        <span class="text-2xl line-through text-muted">€<?= number_format($product['prix'], 2) ?></span>
                    <?php else: ?>
                        <span class="text-5xl font-black text-white">€<?= number_format($product['prix'], 2) ?></span>
                    <?php endif; ?>
                </div>
                <div class="flex items-center gap-8 text-lg">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-boxes text-emerald-400"></i>
                        <span class="<?= $product['stock'] > 20 ? 'text-emerald-400' : ($product['stock'] > 5 ? 'text-amber-400' : 'text-red-400') ?>">
                            <?= number_format($product['stock']) ?> en stock
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-shipping-fast text-blue-400"></i>
                        <span class="text-blue-400 font-semibold">Livraison gratuite</span>
                    </div>
                </div>
            </div>

            <?php if ($product['stock'] > 0): ?>
                <form method="POST" class="glass p-8 space-y-6">
                    <div class="flex flex-wrap items-center gap-6">
                        <label class="font-bold text-white">Quantité :</label>
                        <div class="flex items-center gap-4">
                            <button type="button" onclick="updateQty(-1)" class="btn-ghost w-12 h-12 p-0 justify-center">-</button>
                            <input type="number" id="qty-input" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="w-24 text-center text-2xl font-black bg-transparent border border-glass-border rounded-xl text-white">
                            <button type="button" onclick="updateQty(1)" class="btn-ghost w-12 h-12 p-0 justify-center">+</button>
                        </div>
                        <span class="text-muted">(Max <?= number_format($product['stock']) ?>)</span>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn-primary w-full justify-center">
                        <i class="fas fa-cart-plus"></i> Ajouter au panier
                    </button>
                    <?php if (isset($cart_success)): ?>
                        <div class="text-emerald-300 text-center font-bold"><?= $cart_success ?></div>
                    <?php endif; ?>
                </form>
            <?php endif; ?>

            <?php if ($product['poids'] || $product['ean'] || $product['modele']): ?>
                <div class="glass p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <?php if ($product['modele']): ?>
                        <div><i class="fas fa-barcode text-blue-400"></i> <?= htmlspecialchars($product['modele']) ?></div>
                    <?php endif; ?>
                    <?php if ($product['poids']): ?>
                        <div><i class="fas fa-weight-hanging text-emerald-400"></i> <?= $product['poids'] ?> kg</div>
                    <?php endif; ?>
                    <?php if ($product['ean']): ?>
                        <div><i class="fas fa-hashtag text-purple-400"></i> <?= htmlspecialchars($product['ean']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ========== DESCRIPTION + SPÉCIFICATIONS ========== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-24">
        <div class="lg:col-span-2">
            <h2 class="section-title">Description détaillée</h2>
            <div class="glass p-8 leading-relaxed">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </div>
        </div>
        <div>
            <h2 class="section-title">Spécifications</h2>
            <?php $specs = json_decode($product['specifications'] ?? '{}', true); ?>
            <?php if ($specs && !empty($specs)): ?>
                <div class="glass p-6 space-y-4">
                    <?php foreach ($specs as $key => $value): ?>
                        <div class="flex justify-between border-b border-glass-border py-3">
                            <span class="font-semibold"><?= str_replace('_', ' ', ucfirst($key)) ?></span>
                            <span class="font-mono font-bold"><?= htmlspecialchars($value) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="glass p-12 text-center text-muted">
                    <i class="fas fa-cogs text-4xl mb-4"></i>
                    <p>Spécifications disponibles prochainement</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ========== AVIS CLIENTS ========== -->
    <section class="mb-24">
        <div class="flex items-center justify-between mb-12">
            <h2 class="section-title">Avis clients</h2>
            <?php if ($stats['moyenne']): ?>
                <div class="text-right">
                    <div class="text-yellow-500 text-2xl"><?= str_repeat('★', round($stats['moyenne'])) . str_repeat('☆', 5 - round($stats['moyenne'])) ?></div>
                    <div class="text-2xl font-black text-white"><?= number_format($stats['moyenne'], 1) ?></div>
                    <div class="text-muted"><?= $stats['total'] ?> avis</div>
                </div>
            <?php endif; ?>
            <?php if (isLoggedIn()): ?>
                <a href="#review-form" id="add-review-btn" class="btn-primary">Ajouter un avis</a>
            <?php else: ?>
                <a href="#review-form" id="add-review-btn" class="btn-primary">Ajouter un avis</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($avis)): ?>
            <div class="products-grid mb-16">
                <?php foreach ($avis as $avi): ?>
                    <div class="glass p-6 hover:shadow-2xl transition-all">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="text-yellow-500 text-xl"><?= str_repeat('★', $avi['note']) . str_repeat('☆', 5 - $avi['note']) ?></div>
                            <div class="font-black text-white"><?= $avi['note'] ?>/5</div>
                        </div>
                        <h4 class="font-bold text-xl text-white mb-2"><?= htmlspecialchars($avi['titre']) ?></h4>
                        <p class="text-muted mb-4"><?= htmlspecialchars($avi['commentaire']) ?></p>
                        <div class="text-sm text-muted border-t pt-4">
                            <?= htmlspecialchars($avi['prenom'] . ' ' . substr($avi['nom'], 0, 1) . '.') ?> • <?= date('d/m/Y', strtotime($avi['date_avis'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="glass p-16 text-center">
                <i class="fas fa-comment-dots text-6xl text-muted mb-4"></i>
                <h3 class="text-2xl font-bold">Aucun avis pour le moment</h3>
                <p class="text-muted">Soyez le premier à donner votre avis !</p>
            </div>
        <?php endif; ?>

        <?php if (isLoggedIn()): ?>
            <div id="review-form" class="glass p-8 mt-12 review-form-highlight">
                <h3 class="section-title text-center">Votre avis compte</h3>
                <?php if (!empty($avis_success)): ?>
                    <div class="text-emerald-300 text-center font-bold p-4"><?= $avis_success ?></div>
                    <div class="flex gap-4 justify-center mt-6">
                        <a href="pages/profil.php" class="btn-primary">Mon profil</a>
                        <a href="produits.php" class="btn-ghost">Boutique</a>
                    </div>
                <?php else: ?>
                <?php if (!empty($avis_error)): ?>
                    <div class="text-red-300 text-center p-4"><?= $avis_error ?></div>
                <?php endif; ?>
                    <form method="POST" class="max-w-3xl mx-auto space-y-6">
                        <div class="flex justify-center gap-2 text-3xl">
                            <?php for ($i=5; $i>=1; $i--): ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="note" value="<?= $i ?>" required class="hidden peer">
                                    <i class="far fa-star peer-checked:text-yellow-500 hover:text-yellow-500 transition-colors text-3xl"></i>
                                </label>
                            <?php endfor; ?>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#c8d4ff] mb-3">Titre de votre avis *</label>
                            <input type="text" name="titre" placeholder="Titre de votre avis" required class="w-full px-4 py-3 rounded-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white placeholder:text-[rgba(200,210,255,0.55)]">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-[#c8d4ff] mb-3">Votre commentaire *</label>
                            <textarea name="commentaire" rows="5" placeholder="Votre expérience..." required class="w-full px-4 py-3 rounded-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] focus:ring-2 focus:ring-[#6C63FF]/30 text-white placeholder:text-[rgba(200,210,255,0.55)] resize-vertical"></textarea>
                        </div>
                        <button type="submit" name="submit_avis" class="btn-primary w-full justify-center">
                            <i class="fas fa-paper-plane"></i> Envoyer mon avis
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div id="review-form" class="glass p-8 mt-12 review-form-highlight">
                <h3 class="section-title text-center">Votre avis compte</h3>
                <div class="max-w-3xl mx-auto text-center space-y-6">
                    <i class="fas fa-user-lock text-5xl text-muted mb-4"></i>
                    <h4 class="text-2xl font-bold text-white">Connectez-vous pour laisser un avis</h4>
                    <p class="text-muted">Partagez votre expérience avec la communauté TechZone</p>
                    <div class="flex gap-4 justify-center mt-6">
                        <a href="pages/connexion.php" class="btn-primary">Se connecter</a>
                        <a href="pages/inscription.php" class="btn-ghost">Créer un compte</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- ========== PRODUITS SIMILAIRES ========== -->
    <?php if (!empty($similaires)): ?>
        <section>
            <h2 class="section-title text-center">Vous pourriez aimer</h2>
            <div class="products-grid">
                <?php foreach ($similaires as $sim): ?>
                    <?php $sim_img = json_decode($sim['images'] ?? '[]', true)[0] ?? 'no-image.jpg'; ?>
                    <a href="fiche-produit.php?id=<?= $sim['id'] ?>" class="prod-card">
                        <div class="prod-img-wrap">
                            <img src="/images/<?= htmlspecialchars($sim_img) ?>" class="prod-img">
                        </div>
                        <div class="prod-body">
                            <h3 class="prod-name"><?= htmlspecialchars($sim['nom']) ?></h3>
                            <div class="prod-price">
                                <?php if ($sim['prix_promo']): ?>
                                    <span class="prod-price-main promo">€<?= number_format($sim['prix_promo'], 2) ?></span>
                                    <span class="prod-price-old">€<?= number_format($sim['prix'], 2) ?></span>
                                <?php else: ?>
                                    <span class="prod-price-main">€<?= number_format($sim['prix'], 2) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php endif; ?>
</div>

<script>
let currentQty = 1;
function updateQty(change) {
    const input = document.getElementById('qty-input');
    const max = parseInt(input.max);
    currentQty = Math.max(1, Math.min(max, currentQty + change));
    input.value = currentQty;
}

// Gestion du scroll vers le formulaire d'avis
document.addEventListener('DOMContentLoaded', function() {
    const addReviewBtn = document.getElementById('add-review-btn');
    if (addReviewBtn) {
        addReviewBtn.addEventListener('click', function(event) {
            event.preventDefault();
            const reviewForm = document.getElementById('review-form');
            if (reviewForm) {
                reviewForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                // Petit délai pour s'assurer que le scroll est terminé avant de mettre le focus
                setTimeout(() => {
                    reviewForm.focus();
                }, 500);
            }
        });
    }
});
</script>