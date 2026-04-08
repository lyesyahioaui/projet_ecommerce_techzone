<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$featured    = getProducts($db->pdo, 12);
$categories  = getCategories($db->pdo);
$phones      = getProducts($db->pdo, 6, 1);
$pcs         = getProducts($db->pdo, 6, 2);
$accessoires = getProducts($db->pdo, 6, 5);

// Static testimonials for homepage
$reviews = [
    [
        'prenom' => 'Marie',
        'nom' => 'Dubois',
        'note' => 5,
        'titre' => 'Excellent produit !',
        'commentaire' => 'Livraison rapide et produit conforme à la description. Je recommande vivement TechZone pour leurs smartphones de qualité.',
        'produit_nom' => 'iPhone 15 Pro Max',
        'date_avis' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    [
        'prenom' => 'Pierre',
        'nom' => 'Martin',
        'note' => 4,
        'titre' => 'Très satisfait',
        'commentaire' => 'Bon rapport qualité-prix. Le PC gaming fonctionne parfaitement pour mes sessions de jeu. Service client réactif.',
        'produit_nom' => 'PC Gaming RTX 4090',
        'date_avis' => date('Y-m-d H:i:s', strtotime('-5 days'))
    ],
    [
        'prenom' => 'Sophie',
        'nom' => 'Leroy',
        'note' => 5,
        'titre' => 'Parfait !',
        'commentaire' => 'Les écouteurs sans fil sont d\'une qualité exceptionnelle. Autonomie incroyable et son cristallin. Merci TechZone !',
        'produit_nom' => 'AirPods Pro',
        'date_avis' => date('Y-m-d H:i:s', strtotime('-1 week'))
    ],
    [
        'prenom' => 'Jean',
        'nom' => 'Garcia',
        'note' => 4,
        'titre' => 'Bon achat',
        'commentaire' => 'Tablette parfaite pour le travail et les loisirs. Écran magnifique et performances au rendez-vous.',
        'produit_nom' => 'iPad Pro 12.9"',
        'date_avis' => date('Y-m-d H:i:s', strtotime('-10 days'))
    ],
    [
        'prenom' => 'Emma',
        'nom' => 'Bernard',
        'note' => 5,
        'titre' => 'Service impeccable',
        'commentaire' => 'Très heureuse de mon achat ! Le casque gaming offre un confort exceptionnel et un son surround de qualité. Livraison express et emballage soigné.',
        'produit_nom' => 'Casque Gaming RGB',
        'date_avis' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ],
    [
        'prenom' => 'Lucas',
        'nom' => 'Dubois',
        'note' => 4,
        'titre' => 'Excellent rapport qualité-prix',
        'commentaire' => 'Le clavier mécanique est exactement ce que je cherchais. Les switches sont réactifs et le rétroéclairage RGB est personnalisable. Parfait pour le gaming !',
        'produit_nom' => 'Clavier Gaming Mécanique',
        'date_avis' => date('Y-m-d H:i:s', strtotime('-1 week'))
    ]
];
?>
<?php $pageTitle = "TechZone - Boutique HighTech"; ?>
<?php include __DIR__ . '/pages/header.php'; ?>

<div class="mesh-bg"></div>

<!-- ══════════════════════════════════════ HERO ══ -->
<section class="hero">
  <div class="hero-orb hero-orb-1"></div>
  <div class="hero-orb hero-orb-2"></div>
  <div class="hero-orb hero-orb-3"></div>

  <div style="position:relative;z-index:1;width:100%;max-width:820px;margin:0 auto;">
    <div class="hero-badge">
      <span class="pill"><i class="fas fa-bolt"></i> Boutique High-Tech #1</span>
    </div>

    <h1 class="hero-title">
      <span style="color:#6C63FF">Tech</span><span style="color:#e8ecff">Zone</span>
    </h1>

    <p class="hero-desc">
      Smartphones, PC gaming, accessoires premium — tout ce qu'il faut pour rester à la pointe, livré chez vous.
    </p>

    <div class="hero-ctas">
      <a href="produits.php" class="btn-primary">
        <i class="fas fa-rocket"></i> Découvrir la boutique
      </a>
      <a href="produits.php?categorie=1" class="btn-ghost">
        <i class="fas fa-mobile-alt"></i> Smartphones
      </a>
    </div>

    <div class="hero-stats">
      <div class="hero-stat">
        <div class="hero-stat-num g-text">50+</div>
        <div class="hero-stat-lbl">Produits</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-num g-text">20+</div>
        <div class="hero-stat-lbl">Marques</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-num" style="font-size:1.5rem">🚀</div>
        <div class="hero-stat-lbl">Livraison gratuite</div>
      </div>
    </div>
  </div>

  <div class="scroll-hint">
    <span>Scroll</span>
    <div class="scroll-dot"></div>
  </div>
</section>

<!-- ══════════════════════════════════════ PRÉSENTATION ══ -->
<div class="section">
  <div class="max-w-4xl mx-auto text-center">
    <div class="section-label mb-8">
      <span class="pill"><i class="fas fa-store"></i> À propos de TechZone</span>
    </div>
    
    <h2 class="section-title mb-8">
      Votre <span class="g-text-blue">partenaire</span> high-tech de confiance
    </h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div class="space-y-6 text-left">
        <p class="text-lg text-[rgba(200,210,255,0.8)] leading-relaxed">
          Depuis notre création, TechZone s'est imposé comme le leader de la distribution high-tech en France. 
          Nous proposons une sélection rigoureuse des meilleurs produits technologiques : smartphones dernière génération, 
          ordinateurs gaming performants, accessoires premium et composants informatiques de qualité professionnelle.
        </p>
        
        <p class="text-lg text-[rgba(200,210,255,0.8)] leading-relaxed">
          Notre équipe d'experts passionnés vous accompagne dans vos choix technologiques, que vous soyez gamer invétéré, 
          professionnel nomade ou simplement à la recherche du meilleur rapport qualité-prix. Chaque produit est testé 
          et validé par nos techniciens avant d'être proposé à la vente.
        </p>
        
        <div class="flex flex-wrap gap-4 pt-4">
          <div class="flex items-center gap-2 text-emerald-400">
            <i class="fas fa-check-circle"></i>
            <span class="font-medium text-sm">Produits certifiés</span>
          </div>
          <div class="flex items-center gap-2 text-emerald-400">
            <i class="fas fa-check-circle"></i>
            <span class="font-medium text-sm">Garantie constructeur</span>
          </div>
          <div class="flex items-center gap-2 text-emerald-400">
            <i class="fas fa-check-circle"></i>
            <span class="font-medium text-sm">Support technique</span>
          </div>
        </div>
      </div>
      
      <div class="glass p-8 rounded-2xl">
        <div class="grid grid-cols-2 gap-6">
          <div class="text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-mobile-alt text-2xl text-white"></i>
            </div>
            <h3 class="font-semibold text-white mb-2 text-sm">Smartphones</h3>
            <p class="text-sm text-[rgba(200,210,255,0.7)]">Derniers modèles iPhone, Samsung, Google</p>
          </div>
          
          <div class="text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-laptop text-2xl text-white"></i>
            </div>
            <h3 class="font-semibold text-white mb-2 text-sm">Ordinateurs</h3>
            <p class="text-sm text-[rgba(200,210,255,0.7)]">Gaming & bureautique haute performance</p>
          </div>
          
          <div class="text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-headphones text-2xl text-white"></i>
            </div>
            <h3 class="font-semibold text-white mb-2 text-sm">Accessoires</h3>
            <p class="text-sm text-[rgba(200,210,255,0.7)]">Audio, stockage, périphériques</p>
          </div>
          
          <div class="text-center">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-cogs text-2xl text-white"></i>
            </div>
            <h3 class="font-semibold text-white mb-2 text-sm">Composants</h3>
            <p class="text-sm text-[rgba(200,210,255,0.7)]">PC custom & upgrade</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════ CATÉGORIES ══ -->
<div class="section">
  <div class="section-head">
    <div>
      <div class="section-label"><span class="pill">Univers</span></div>
      <h2 class="section-title">Nos <span class="g-text-blue">catégories</span></h2>
      <p class="section-sub">Explorez nos collections premium</p>
    </div>
    <a href="produits.php" class="btn-ghost" style="flex-shrink:0;">Tout voir <i class="fas fa-arrow-right"></i></a>
  </div>

  <div class="cats-grid">
    <?php foreach (array_slice($categories, 0, 6) as $cat): ?>
      <a href="produits.php?categorie=<?= $cat['id'] ?>" class="cat-card">
        <div class="cat-icon">
          <?php
          // Mapping entre le nom de la catégorie (exactement comme en BDD) et l'URL de l'image
          $categoryImages = [
              'Accessoires'    => 'https://img.freepik.com/fotos-premium/aparatos-sanitarios_931878-164185.jpg',
              'PC Fixes'       => 'https://th.bing.com/th/id/OIP.CyTm0Jtq3b1O7yYst44NzQHaHa?w=188&h=188&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3',
              'Téléphones'     => 'https://m-cdn.phonearena.com/images/articles/366101-940/iphone12mini.jpg',
              'Composants PC'  => 'https://tse3.mm.bing.net/th/id/OIP.R_S4WZ3ikZT3uXQtnJS4WQHaHa?rs=1&pid=ImgDetMain&o=7&rm=3',
              'PC Portables'   => 'https://th.bing.com/th/id/OIP.y9YClZ9Yvrhi-5qKGwTtYgHaEK?w=314&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3',
              'Tablettes'      => 'https://www.financialexpress.com/wp-content/uploads/2024/05/APPLE-IPAD1.jpg',
          ];

          $catName = trim($cat['nom']); // ex: "Accessoires", "PC Fixes", etc.
          if (isset($categoryImages[$catName])) {
              $imgUrl = $categoryImages[$catName];
              echo '<img src="' . htmlspecialchars($imgUrl) . '" alt="' . htmlspecialchars($catName) . '" style="width:100%; height:100%; object-fit:cover; border-radius:16px;">';
          } else {
              // Fallback : icône FontAwesome d'origine
              echo '<i class="fas fa-' . strtolower($cat['icone'] ?? 'tag') . '" style="color:var(--c2)"></i>';
          }
          ?>
        </div>
        <div class="cat-name"><?= htmlspecialchars($cat['nom']) ?></div>
        <div class="cat-sub">Voir la collection</div>
        <div class="cat-arrow"><i class="fas fa-arrow-right"></i></div>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- ══════════════════════════════════════ PRODUITS VEDETTE ══ -->
<div class="section" style="padding-top:0;">
  <div class="section-head">
    <div>
      <div class="section-label"><span class="pill"><i class="fas fa-fire" style="color:#f97316"></i> En vedette</span></div>
      <h2 class="section-title">Les plus <span class="g-text">populaires</span></h2>
      <p class="section-sub">Ne passez pas à côté de ces pépites</p>
    </div>
    <a href="produits.php" class="btn-ghost" style="flex-shrink:0;">Tout voir <i class="fas fa-arrow-right"></i></a>
  </div>

  <div class="products-grid">
    <?php foreach ($featured as $product): ?>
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
              <button onclick="event.preventDefault(); addToCart(<?= $product['id'] ?>)"
                      class="btn-primary" style="width:100%;justify-content:center;padding:10px 20px;font-size:.85rem;">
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

          <?php if (isset($product['note_moyenne']) && $product['note_moyenne'] > 0): ?>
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
  </div>
</div>

<!-- ══════════════════════════════════════ CTA BANNER ══ -->
<div class="cta-banner" style="max-width:1280px;margin:0 auto 80px;">
  <div>
    <div class="pill" style="margin-bottom:18px;"><i class="fas fa-tag"></i> Offre spéciale</div>
    <h2 style="font-family:'Syne',sans-serif;font-size:clamp(1.6rem,3vw,2.4rem);font-weight:800;margin-bottom:12px;">
      Smartphones en <span class="g-text">promotion</span>
    </h2>
    <p style="color:var(--text-muted);max-width:420px;line-height:1.6;">Profitez de nos meilleures offres sur les derniers modèles. Stock limité.</p>
  </div>
  <a href="produits.php?categorie=1" class="btn-primary" style="flex-shrink:0;">
    <i class="fas fa-mobile-alt"></i> Voir les offres
  </a>
</div>

<!-- ══════════════════════════════════════ AVIS CLIENTS ══ -->
<div class="section" style="padding-top:0;">
  <div class="section-head">
    <div>
      <div class="section-label"><span class="pill"><i class="fas fa-star" style="color:#fbbf24"></i> Témoignages</span></div>
      <h2 class="section-title">Avis de nos <span class="g-text">clients</span></h2>
      <p class="section-sub">Découvrez ce que disent nos clients satisfaits</p>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($reviews as $review): ?>
      <div class="glass p-6 rounded-2xl">
        <div class="flex items-center mb-4">
          <div class="w-5 h-5 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold mr-4 text-xs">
            <?= strtoupper(substr($review['prenom'] . ' ' . $review['nom'], 0, 1)) ?>
          </div>
          <div>
            <h4 class="font-medium text-white text-sm"><?= htmlspecialchars($review['prenom'] . ' ' . $review['nom']) ?></h4>
            <p class="text-sm text-[rgba(200,210,255,0.7)]">Produit : <?= htmlspecialchars($review['produit_nom']) ?></p>
          </div>
        </div>
        <div class="mb-4">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="fas fa-star <?= $i <= $review['note'] ? 'text-yellow-400' : 'text-gray-400' ?>"></i>
          <?php endfor; ?>
        </div>
        <?php if ($review['titre']): ?>
          <h5 class="font-medium text-white mb-2 text-sm"><?= htmlspecialchars($review['titre']) ?></h5>
        <?php endif; ?>
        <p class="text-[rgba(200,210,255,0.8)] leading-relaxed line-clamp-3">
          <?= htmlspecialchars($review['commentaire']) ?>
        </p>
        <div class="mt-4 text-xs text-[rgba(200,210,255,0.6)]">
          <?= date('d/m/Y', strtotime($review['date_avis'])) ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (empty($reviews)): ?>
    <div class="text-center py-16 glass rounded-2xl">
      <i class="fas fa-comments text-6xl text-[rgba(200,210,255,0.3)] mb-6"></i>
      <h3 class="text-xl font-semibold text-white mb-4">Aucun avis pour le moment</h3>
      <p class="text-[rgba(200,210,255,0.7)]">Soyez le premier à partager votre expérience !</p>
    </div>
  <?php endif; ?>
</div>

<!-- ══════════════════════════════════════ SERVICES ══ -->
<div class="section" style="padding-bottom:120px;">
  <div class="max-w-6xl mx-auto">
    <div class="text-center mb-12">
      <div class="section-label">
        <span class="pill"><i class="fas fa-shield-alt"></i> Nos engagements</span>
      </div>
      <h2 class="section-title">Pourquoi choisir <span class="g-text">TechZone</span> ?</h2>
      <p class="section-sub">Des services conçus pour votre satisfaction</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
      <!-- Livraison gratuite -->
      <div class="service-card group">
        <div class="service-icon">
          <i class="fas fa-truck text-3xl text-emerald-400"></i>
        </div>
        <h3 class="service-title">Livraison gratuite avec TechZone Max</h3>
        <p class="service-desc">Livraison express gratuite dès 50€ d'achat avec notre service premium</p>
      </div>

      <!-- Retrait en magasin -->
      <div class="service-card group">
        <div class="service-icon">
          <i class="fas fa-store text-3xl text-blue-400"></i>
        </div>
        <h3 class="service-title">Retrait 1h en magasin</h3>
        <p class="service-desc">Commandez en ligne et retirez votre commande en magasin en 1 heure</p>
      </div>

      <!-- Service client -->
      <div class="service-card group">
        <div class="service-icon">
          <i class="fas fa-headset text-3xl text-purple-400"></i>
        </div>
        <h3 class="service-title">Service client 7j/7</h3>
        <p class="service-desc">Support technique et commercial disponible tous les jours de la semaine</p>
      </div>

      <!-- SAV -->
      <div class="service-card group">
        <div class="service-icon">
          <i class="fas fa-tools text-3xl text-orange-400"></i>
        </div>
        <h3 class="service-title">SAV en magasin et à domicile</h3>
        <p class="service-desc">Réparation et maintenance de vos équipements en magasin ou chez vous</p>
      </div>

      <!-- Paiement sécurisé -->
      <div class="service-card group">
        <div class="service-icon">
          <i class="fas fa-lock text-3xl text-red-400"></i>
        </div>
        <h3 class="service-title">Paiement sécurisé</h3>
        <p class="service-desc">Transactions 100% sécurisées avec chiffrement SSL et protection bancaire</p>
      </div>
    </div>
  </div>
</div>
