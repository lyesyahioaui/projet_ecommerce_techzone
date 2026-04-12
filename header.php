<?php
// header.php est dans pages/ donc config/ est un niveau au-dessus
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Déterminer le chemin de base selon l'emplacement de la page appelante
// Si on est dans pages/, les liens doivent pointer vers ../
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$isInPages = strpos($scriptPath, '/pages/') !== false;
$base = $isInPages ? '../' : '';
?>
<!DOCTYPE html>
<html lang="fr">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - TechZone' : 'TechZone - HighTech & Informatique'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base; ?>css/style-modern.css?v=1.5">
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] } } }
        }
    </script>
</head>
<body class="font-inter antialiased">

    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-xl shadow-lg border-b border-slate-200/50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <a href="<?php echo $base; ?>index.php" class="flex items-center space-x-1 group ml-0">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-all duration-300">
                        <i class="fas fa-bolt text-white text-base"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-black bg-gradient-to-r from-gray-900 via-blue-900 to-purple-900 bg-clip-text text-transparent">TechZone</h1>
                        <span class="text-xs text-slate-500 font-medium">HighTech & Informatique</span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <div class="hidden lg:flex items-center space-x-2">

                    <!-- Accueil -->
                    <a href="<?php echo $base; ?>index.php"
                       class="flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-300 text-sm">
                        
                        <span>🏠</span>
                        <span>Accueil</span>
                    </a>
                    

                    <?php
                    $categories = getCategories($db->pdo);
                    foreach (array_slice($categories, 0, 5) as $cat):
                    ?>
                        <a href="<?php echo $base; ?>produits.php?categorie=<?php echo $cat['id']; ?>"
                           class="px-3 py-2 text-slate-700 font-semibold rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 flex items-center space-x-1 group text-sm">
                            <i class="fas fa-<?php echo strtolower($cat['icone'] ?? 'tag'); ?> text-sm"></i>
                            <span><?php echo htmlspecialchars($cat['nom']); ?></span>
                        </a>
                    <?php endforeach; ?>

                    <!-- Panier -->
                    <?php $cartCount = countCartItems($db->pdo); ?>
                    <a href="<?php echo $base; ?>pages/panier.php" class="nav-cart" title="Mon panier">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="nav-cart-badge"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>

                    <!-- User -->
                    <div class="relative">
                        <?php if (isLoggedIn()): ?>
                            <div class="flex items-center space-x-3 p-2 hover:bg-slate-100 rounded-xl cursor-pointer group" onclick="toggleUserMenu()">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center text-white font-semibold shadow-lg">
                                    <?php echo strtoupper(substr($_SESSION['nom'] ?? 'U', 0, 1)); ?>
                                </div>
                                <span class="font-semibold text-slate-800 hidden sm:inline"><?php echo htmlspecialchars($_SESSION['nom'] ?? 'User'); ?></span>
                                <i class="fas fa-chevron-down text-slate-400 ml-1 transition-transform duration-200"></i>
                            </div>
                            <div id="user-menu" class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 hidden z-50">
                                <a href="<?php echo $base; ?>pages/profil.php" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-50 rounded-xl mx-2 my-1 transition-all">
                                    <i class="fas fa-user w-5 mr-3"></i><span>Mon profil</span>
                                </a>
                                <a href="<?php echo $base; ?>pages/panier.php" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-50 rounded-xl mx-2 my-1 transition-all">
                                    <i class="fas fa-shopping-bag w-5 mr-3"></i><span>Mes commandes</span>
                                </a>
                                <?php if (isAdmin()): ?>
                                    <div class="border-t border-slate-100 mx-2 my-2"></div>
                                    <a href="<?php echo $base; ?>admin/" class="flex items-center px-6 py-3 text-orange-600 font-semibold hover:bg-orange-50 rounded-xl mx-2 my-1 transition-all">
                                        <i class="fas fa-crown w-5 mr-3"></i><span>Administration</span>
                                    </a>
                                <?php endif; ?>
                                <div class="border-t border-slate-100 mx-2 my-2"></div>
                                <a href="<?php echo $base; ?>pages/connexion.php?logout=1" class="flex items-center px-6 py-3 text-red-600 hover:bg-red-50 rounded-xl mx-2 my-1 transition-all">
                                    <i class="fas fa-sign-out-alt w-5 mr-3"></i><span>Déconnexion</span>
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="flex space-x-2">
                                <a href="<?php echo $base; ?>pages/connexion.php" class="px-4 py-2 text-slate-700 font-semibold border border-slate-200 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all duration-200 text-sm">
                                    Connexion
                                </a>
                                <a href="<?php echo $base; ?>pages/inscription.php" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-300 text-sm">
                                    S'inscrire
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-xl hover:bg-slate-100">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </nav>

        <!-- Mobile Search -->
        <div id="mobile-search" class="lg:hidden px-4 pb-6 bg-slate-50 border-t border-slate-200 hidden">
            <div class="relative search-wrapper">
                <form method="GET" action="<?php echo $base; ?>produits.php" class="relative">
                    <input type="text" name="search" placeholder="Rechercher un produit..."
                           class="search-input w-full pl-12 pr-6 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/30 focus:border-blue-500 text-lg text-black placeholder:text-gray-600 shadow-sm">
                    <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-600">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <script>
    function toggleUserMenu() {
        document.getElementById('user-menu').classList.toggle('hidden');
    }
    // Fermer le menu user en cliquant ailleurs
    document.addEventListener('click', function(e) {
        const menu = document.getElementById('user-menu');
        if (menu && !menu.classList.contains('hidden')) {
            if (!e.target.closest('[onclick="toggleUserMenu()"]') && !e.target.closest('#user-menu')) {
                menu.classList.add('hidden');
            }
        }
    });
    document.getElementById('mobile-menu-btn').onclick = () => {
        document.getElementById('mobile-search').classList.toggle('hidden');
    };

    function addToCart(productId) {
        window.location.href = '<?php echo $base; ?>pages/panier.php?add=' + productId;
    }

    function updateSearchIcons() {
        document.querySelectorAll('.search-input').forEach(input => {
            const icon = input.parentElement.querySelector('.search-icon');
            if (!icon) return;
            const hasValue = input.value.trim().length > 0;
            icon.style.opacity = hasValue || input === document.activeElement ? '0' : '1';
        });
    }

    document.querySelectorAll('.search-input').forEach(input => {
        input.addEventListener('input', updateSearchIcons);
        input.addEventListener('focus', updateSearchIcons);
        input.addEventListener('blur', updateSearchIcons);
    });

    updateSearchIcons();
    </script>