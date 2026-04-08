<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$pageTitle = "Nos Produits - TechZone";
$categorie_id = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;
$recherche    = isset($_GET['search']) ? trim($_GET['search']) : null;
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 12;
$offset       = ($page - 1) * $perPage;

// ---------- Construction de la requête COUNT ----------
$countSql = "SELECT COUNT(*) as total FROM produits p WHERE p.actif = 1";
$countParams = [];

if ($categorie_id) {
    $countSql .= " AND p.categorie_id = ?";
    $countParams[] = $categorie_id;
}
if ($recherche) {
    $countSql .= " AND (p.nom LIKE ? OR p.description LIKE ?)";
    $countParams[] = "%$recherche%";
    $countParams[] = "%$recherche%";
}

$stmt = $db->pdo->prepare($countSql);
$stmt->execute($countParams);
$totalProduits = $stmt->fetchColumn();
$totalPages = ceil($totalProduits / $perPage);

// ---------- Récupération des produits (avec jointures) ----------
$sql = "SELECT p.*, 
               c.nom as categorienom, 
               m.nom as marquenom,
               (SELECT AVG(note) FROM avis WHERE id_produit = p.id AND approuve = 1) as note_moyenne,
               (SELECT COUNT(*) FROM avis WHERE id_produit = p.id AND approuve = 1) as nbavis
        FROM produits p
        LEFT JOIN categories c ON p.categorie_id = c.id
        LEFT JOIN marques m ON p.marque_id = m.id
        WHERE p.actif = 1";

$params = [];
if ($categorie_id) {
    $sql .= " AND p.categorie_id = ?";
    $params[] = $categorie_id;
}
if ($recherche) {
    $sql .= " AND (p.nom LIKE ? OR p.description LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

$sql .= " ORDER BY p.date_ajout DESC LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;

$stmt = $db->pdo->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ---------- Récupération des catégories pour le filtre ----------
$categories = getCategories($db->pdo);

// Inclusion de l'en-tête (header.php est dans /pages/)
include __DIR__ . '/pages/header.php';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- ========== BARRE FILTRE COMPACTE ========== -->
    <div class="filter-bar glass mb-8">

        <!-- Ligne 1 : Recherche + bouton -->
        <form method="GET" class="filter-search-row">
            <input type="hidden" name="categorie" value="<?= htmlspecialchars($categorie_id ?? '') ?>">
            <div class="filter-search-wrap">
                <i class="fas fa-search filter-search-icon"></i>
                <input type="text" name="search"
                       value="<?= htmlspecialchars($recherche ?? '') ?>"
                       placeholder="iPhone 15, RTX 4090, MX Master..."
                       class="filter-search-input">
                <?php if ($recherche): ?>
                    <a href="?categorie=<?= urlencode($categorie_id ?? '') ?>" class="filter-clear-x" title="Effacer la recherche">
                        <i class="fas fa-times"></i>
                    </a>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn-primary filter-submit-btn">
                <i class="fas fa-search"></i>
                <span>Rechercher</span>
            </button>
            <?php if ($categorie_id || $recherche): ?>
                <a href="produits.php" class="filter-reset-btn" title="Réinitialiser tout">
                    <i class="fas fa-times"></i>
                </a>
            <?php endif; ?>
        </form>

        <!-- Ligne 2 : Tags catégories -->
        <div class="filter-tags-row">
            <a href="produits.php<?= $recherche ? '?search='.urlencode($recherche) : '' ?>"
               class="filter-tag <?= !$categorie_id ? 'filter-tag--active' : '' ?>">
                <i class="fas fa-th-large"></i> Tout
            </a>
            <?php foreach ($categories as $cat): ?>
                <?php
                    $catIcons = ['📱','💻','🖥️','📲','🛠️','⚙️'];
                    $idx = array_search($cat['id'], array_column($categories, 'id'));
                    $icon = $catIcons[$idx] ?? '📦';
                    $url = '?categorie=' . $cat['id'] . ($recherche ? '&search='.urlencode($recherche) : '');
                ?>
                <a href="<?= $url ?>"
                   class="filter-tag <?= ($categorie_id == $cat['id']) ? 'filter-tag--active' : '' ?>">
                    <span><?= $icon ?></span> <?= htmlspecialchars($cat['nom']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Résultats + filtres actifs -->
        <?php if ($categorie_id || $recherche): ?>
            <div class="filter-active-row">
                <span class="filter-result-count">
                    <i class="fas fa-box-open"></i>
                    <?= $totalProduits ?> produit<?= $totalProduits > 1 ? 's' : '' ?> trouvé<?= $totalProduits > 1 ? 's' : '' ?>
                </span>
                <?php if ($categorie_id):
                    $catNom = '';
                    foreach ($categories as $c) if ($c['id'] == $categorie_id) $catNom = $c['nom'];
                ?>
                    <span class="filter-active-tag">
                        <i class="fas fa-folder"></i>
                        <?= htmlspecialchars($catNom) ?>
                        <a href="?search=<?= urlencode($recherche ?? '') ?>" class="filter-active-tag__remove">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                <?php endif; ?>
                <?php if ($recherche): ?>
                    <span class="filter-active-tag">
                        <i class="fas fa-search"></i>
                        "<?= htmlspecialchars($recherche) ?>"
                        <a href="?categorie=<?= urlencode($categorie_id ?? '') ?>" class="filter-active-tag__remove">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <!-- Grille produits -->
    <div class="products-grid mb-20">
        <?php foreach ($produits as $product): ?>
            <?php
                $images    = json_decode($product['images'] ?? '[]', true);
                $mainImage = $images[0] ?? 'no-image.jpg';
                $isPromo   = $product['prix_promo'] > 0;
            ?>
            <a href="fiche-produit.php?id=<?= $product['id'] ?>" class="prod-card">
                <div class="prod-img-wrap">
                    <img src="/images/<?= htmlspecialchars($mainImage) ?>"
                         alt="<?= htmlspecialchars($product['nom']) ?>"
                         class="prod-img">
                    <?php if ($isPromo): ?>
                        <div class="prod-badge-promo">-<?= round((1 - $product['prix_promo']/$product['prix'])*100) ?>%</div>
                    <?php elseif ($product['stock'] == 0): ?>
                        <div class="prod-badge-rupture"><i class="fas fa-ban"></i> Rupture</div>
                    <?php elseif ($product['stock'] < 5): ?>
                        <div class="prod-badge-low">Peu en stock</div>
                    <?php endif; ?>
                    <div class="prod-actions">
                        <?php if ($product['stock'] > 0): ?>
                            <button onclick="event.preventDefault(); addToCart(<?= $product['id'] ?>)" class="btn-primary" style="width:100%;justify-content:center;padding:10px 20px;font-size:.85rem;">
                                <i class="fas fa-shopping-cart"></i> Ajouter au panier
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="prod-body">
                    <div class="prod-meta">
                        <?= htmlspecialchars($product['categorienom'] ?? 'Non classé') ?>
                        <?php if ($product['marquenom']): ?> · <?= htmlspecialchars($product['marquenom']) ?><?php endif; ?>
                    </div>
                    <h3 class="prod-name"><?= htmlspecialchars($product['nom']) ?></h3>
                    <?php if ($product['note_moyenne'] > 0): ?>
                        <div class="prod-stars">
                            <?= str_repeat('★', round($product['note_moyenne'])) ?><?= str_repeat('☆', 5 - round($product['note_moyenne'])) ?>
                            <span style="color:var(--text-muted);font-size:.72rem;margin-left:6px"><?= number_format($product['note_moyenne'],1) ?> (<?= $product['nbavis'] ?? 0 ?>)</span>
                        </div>
                    <?php endif; ?>
                    <div class="prod-price">
                        <?php if ($isPromo): ?>
                            <span class="prod-price-main promo">€<?= number_format($product['prix_promo'],2) ?></span>
                            <span class="prod-price-old">€<?= number_format($product['prix'],2) ?></span>
                        <?php else: ?>
                            <span class="prod-price-main">€<?= number_format($product['prix'],2) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>

        <?php if (empty($produits)): ?>
            <div class="col-span-full text-center py-32 glass border border-dashed border-[rgba(255,255,255,0.2)]">
                <i class="fas fa-search text-9xl text-[rgba(200,210,255,0.2)] mb-12"></i>
                <h3 class="text-5xl font-black text-white mb-6">Aucun résultat</h3>
                <p class="text-2xl text-[rgba(200,210,255,0.7)] mb-12">
                    Essayez une recherche différente ou 
                    <a href="produits.php" class="underline hover:text-[#A78BFA] font-semibold">voir tous les produits</a>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <!-- PAGINATION -->
    <?php if ($totalPages > 1): ?>
        <div class="flex items-center justify-center space-x-2 mb-20">
            <?php
                $baseUrl = "?categorie=" . urlencode($categorie_id ?? '') . "&search=" . urlencode($recherche ?? '');
            ?>
            <a href="<?= $baseUrl ?>&page=<?= max(1, $page-1) ?>" 
               class="group p-4 rounded-3xl shadow-xl transition-all duration-300 <?= $page <= 1 ? 'opacity-50 cursor-not-allowed bg-[rgba(255,255,255,0.05)] text-[rgba(200,210,255,0.5)]' : 'btn-primary' ?>">
                <i class="fas fa-chevron-left text-2xl"></i>
            </a>
            <?php 
            $start = max(1, $page - 2);
            $end = min($totalPages, $page + 2);
            if ($start > 1): ?>
                <a href="<?= $baseUrl ?>&page=1" class="px-6 py-4 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl hover:bg-[rgba(255,255,255,0.1)] transition-all font-bold text-lg text-white">1</a>
                <?php if ($start > 2): ?><span class="px-4 py-4 text-[rgba(200,210,255,0.5)] font-bold">...</span><?php endif; ?>
            <?php endif; ?>
            <?php for ($i = $start; $i <= $end; $i++): ?>
                <a href="<?= $baseUrl ?>&page=<?= $i ?>" 
                   class="px-6 py-4 <?= $i == $page ? 'btn-primary scale-105 font-black text-lg' : 'bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl hover:bg-[rgba(255,255,255,0.1)] transition-all font-bold text-lg text-white' ?> rounded-3xl"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($end < $totalPages): ?>
                <?php if ($end < $totalPages-1): ?><span class="px-4 py-4 text-[rgba(200,210,255,0.5)] font-bold">...</span><?php endif; ?>
                <a href="<?= $baseUrl ?>&page=<?= $totalPages ?>" class="px-6 py-4 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl hover:bg-[rgba(255,255,255,0.1)] transition-all font-bold text-lg text-white"><?= $totalPages ?></a>
            <?php endif; ?>
            <a href="<?= $baseUrl ?>&page=<?= min($totalPages, $page+1) ?>" 
               class="group p-4 rounded-3xl shadow-xl transition-all duration-300 <?= $page >= $totalPages ? 'opacity-50 cursor-not-allowed bg-[rgba(255,255,255,0.05)] text-[rgba(200,210,255,0.5)]' : 'btn-primary' ?>">
                <i class="fas fa-chevron-right text-2xl"></i>
            </a>
        </div>
        <div class="text-center pb-20 text-[rgba(200,210,255,0.7)]">
            <p class="text-xl"><?= $totalProduits ?> produit<?= $totalProduits > 1 ? 's' : '' ?> au total</p>
        </div>
    <?php endif; ?>
</div>

<script>
function addToCart(productId) {
    window.location.href = 'pages/panier.php?add=' + productId;
}
</script>