<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isLoggedIn()) {
    header('Location: connexion.php?from=profil');
    exit;
}

try {
    $stmt = $db->pdo->prepare("SELECT * FROM utilisateurs WHERE id = ? AND actif = 1");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        session_destroy();
        header('Location: connexion.php');
        exit;
    }
    
    $stmt = $db->pdo->prepare("SELECT * FROM commandes WHERE id_utilisateur = ? ORDER BY date_commande DESC LIMIT 10");
    $stmt->execute([$_SESSION['user_id']]);
    $commandes = $stmt->fetchAll();
    
    $cartCount = countCartItems($db->pdo);
    
} catch (PDOException $e) {
    $error = "Erreur chargement profil";
}

if ($_POST && isset($_POST['update_profile'])) {
    try {
        $stmt = $db->pdo->prepare("
            UPDATE utilisateurs 
            SET nom = ?, prenom = ?, telephone = ?, adresse = ? 
            WHERE id = ?
        ");
        $stmt->execute([
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['telephone'],
            $_POST['adresse'],
            $_SESSION['user_id']
        ]);
        $success = "✅ Profil mis à jour !";
    } catch (PDOException $e) {
        $error_profile = "❌ Erreur mise à jour";
    }
}

if ($_POST && isset($_POST['change_password'])) {
    if (password_verify($_POST['old_password'], $user['mot_de_passe'])) {
        if ($_POST['new_password'] === $_POST['new_password_confirm']) {
            $hashed = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $stmt = $db->pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
            $stmt->execute([$hashed, $_SESSION['user_id']]);
            $success_password = "✅ Mot de passe changé !";
        } else {
            $error_password = "❌ Nouveaux mots de passe différents";
        }
    } else {
        $error_password = "❌ Ancien mot de passe incorrect";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../index.php');
    exit;
}

$pageTitle = "Mon Profil";
include __DIR__ . '/header.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header Profil -->
    <div class="bg-gradient-to-r from-[#6C63FF] to-[#3B82F6] text-white rounded-3xl p-12 mb-16 text-center shadow-2xl">
        <div class="w-32 h-32 bg-white/20 rounded-full mx-auto mb-8 flex items-center justify-center backdrop-blur-xl shadow-2xl border-4 border-white/30">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-4xl font-bold text-[#6C63FF] shadow-xl">
                <?= strtoupper(substr($user['nom'], 0, 2)) ?>
            </div>
        </div>
        <h1 class="text-5xl font-black mb-4 drop-shadow-2xl">
            <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
        </h1>
        <p class="text-2xl opacity-90 mb-2"><?= htmlspecialchars($user['email']) ?></p>
        <p class="text-xl opacity-80">
            Membre depuis <?= date('d/m/Y', strtotime($user['date_inscription'])) ?>
        </p>
        <div class="flex justify-center items-center space-x-8 mt-8 text-2xl opacity-90">
            <div class="flex items-center space-x-2">
                <i class="fas fa-shopping-cart text-2xl"></i>
                <span><?= $cartCount ?> article<?= $cartCount>1?'s':'' ?> panier</span>
            </div>
            <div class="flex items-center space-x-2">
                <i class="fas fa-receipt text-2xl"></i>
                <span><?= count($commandes) ?> commande<?= count($commandes)>1?'s':'' ?></span>
            </div>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-8 rounded-3xl mb-12 shadow-xl text-center text-xl font-bold">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Infos personnelles -->
        <div class="glass p-12">
            <h2 class="text-3xl font-black text-white mb-10 flex items-center">
                <i class="fas fa-user mr-4 text-blue-400 text-3xl"></i>
                Mes informations
            </h2>
            
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xl font-bold text-white mb-4">Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required
                               class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl focus:ring-4 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] shadow-xl text-white">
                    </div>
                    <div>
                        <label class="block text-xl font-bold text-white mb-4">Prénom</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>"
                               class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl focus:ring-4 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] shadow-xl text-white">
                    </div>
                </div>
                
                <div>
                    <label class="block text-xl font-bold text-white mb-4">Email</label>
                    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled
                           class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.02)] border border-[rgba(255,255,255,0.08)] rounded-3xl cursor-not-allowed text-[rgba(200,210,255,0.7)]">
                </div>
                
                <div>
                    <label class="block text-xl font-bold text-white mb-4">Téléphone</label>
                    <input type="tel" name="telephone" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>"
                           class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl focus:ring-4 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] shadow-xl text-white">
                </div>
                
                <div>
                    <label class="block text-xl font-bold text-white mb-4">Adresse de livraison</label>
                    <textarea name="adresse" rows="3" 
                              class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl focus:ring-4 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] shadow-xl text-white resize-vertical"><?= htmlspecialchars($user['adresse'] ?? '') ?></textarea>
                </div>
                
                <button type="submit" name="update_profile"
                        class="w-full btn-primary justify-center py-6 text-2xl">
                    <i class="fas fa-save text-2xl"></i>
                    <span>Mettre à jour</span>
                </button>
            </form>
        </div>

        <!-- Changer mot de passe -->
        <div class="glass p-12">
            <h2 class="text-3xl font-black text-white mb-10 flex items-center">
                <i class="fas fa-lock mr-4 text-orange-400 text-3xl"></i>
                Changer mot de passe
            </h2>
            
            <?php if (isset($error_password)): ?>
                <div class="bg-red-500/10 border border-red-500/30 text-red-300 p-6 rounded-2xl mb-8">
                    <?= $error_password ?>
                </div>
            <?php elseif (isset($success_password)): ?>
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-6 rounded-2xl mb-8">
                    <?= $success_password ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-xl font-bold text-white mb-4">Ancien mot de passe</label>
                    <input type="password" name="old_password" required
                           class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl focus:ring-4 focus:ring-orange-500/30 focus:border-orange-500 shadow-xl text-white">
                </div>
                <div>
                    <label class="block text-xl font-bold text-white mb-4">Nouveau mot de passe</label>
                    <input type="password" name="new_password" required minlength="6"
                           class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl focus:ring-4 focus:ring-orange-500/30 focus:border-orange-500 shadow-xl text-white">
                </div>
                <div>
                    <label class="block text-xl font-bold text-white mb-4">Confirmer nouveau</label>
                    <input type="password" name="new_password_confirm" required minlength="6"
                           class="w-full px-6 py-4 text-xl bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-3xl focus:ring-4 focus:ring-orange-500/30 focus:border-orange-500 shadow-xl text-white">
                </div>
                <button type="submit" name="change_password"
                        class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white font-bold py-6 px-12 rounded-3xl text-2xl shadow-2xl hover:shadow-3xl hover:scale-105 transition-all flex items-center justify-center space-x-4">
                    <i class="fas fa-key text-2xl"></i>
                    <span>Changer mot de passe</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Historique commandes -->
    <?php if (!empty($commandes)): ?>
        <div class="mt-24">
            <h2 class="text-4xl font-black text-white mb-12 flex items-center">
                <i class="fas fa-history mr-4 text-purple-400 text-4xl"></i>
                Mes commandes (<?= count($commandes) ?>)
            </h2>
            <div class="glass overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-[rgba(255,255,255,0.03)]">
                            <tr>
                                <th class="px-8 py-6 text-left text-xl font-bold text-white">Commande</th>
                                <th class="px-6 py-6 text-center text-xl font-bold text-white">Date</th>
                                <th class="px-6 py-6 text-right text-xl font-bold text-white">Total</th>
                                <th class="px-6 py-6 text-center text-xl font-bold text-white">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[rgba(255,255,255,0.08)]">
                            <?php foreach ($commandes as $cmd): ?>
                                <tr class="hover:bg-[rgba(255,255,255,0.02)] transition-colors">
                                    <td class="px-8 py-6 font-bold text-xl text-white">
                                        #<?= substr($cmd['numero_commande'], 0, 12) ?>...
                                    </td>
                                    <td class="px-6 py-6 text-center text-[rgba(200,210,255,0.8)]">
                                        <?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?>
                                    </td>
                                    <td class="px-6 py-6 text-right">
                                        <span class="text-2xl font-black text-emerald-400">
                                            €<?= number_format($cmd['total_ttc'], 2) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <span class="px-6 py-3 rounded-2xl font-bold text-lg
                                            <?= $cmd['statut'] == 'payee' ? 'bg-emerald-500/20 text-emerald-300' : 
                                               ($cmd['statut'] == 'expediee' ? 'bg-blue-500/20 text-blue-300' : 'bg-slate-500/20 text-slate-300') ?>">
                                            <?= ucfirst($cmd['statut']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Actions rapides -->
    <div class="mt-20 pt-16 border-t-4 border-[rgba(255,255,255,0.08)] text-center">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <a href="produits.php" class="group p-8 rounded-3xl hover:shadow-2xl hover:scale-105 transition-all bg-[rgba(59,130,246,0.1)] border border-blue-500/20">
                <i class="fas fa-shopping-bag text-4xl text-blue-400 mb-6 group-hover:scale-110 transition-transform"></i>
                <h3 class="text-2xl font-bold text-white mb-2">Continuer achats</h3>
                <p class="text-xl text-[rgba(200,210,255,0.7)]">Voir la boutique</p>
            </a>
            <a href="panier.php" class="group p-8 rounded-3xl hover:shadow-2xl hover:scale-105 transition-all bg-[rgba(16,185,129,0.1)] border border-emerald-500/20">
                <i class="fas fa-shopping-cart text-4xl text-emerald-400 mb-6 group-hover:scale-110 transition-transform"></i>
                <h3 class="text-2xl font-bold text-white mb-2">Mon panier</h3>
                <p class="text-xl text-[rgba(200,210,255,0.7)]"><?= $cartCount ?> article<?= $cartCount>1?'s':'' ?></p>
            </a>
            <a href="?logout=1" onclick="return confirm('Déconnexion ?')" 
               class="group p-8 rounded-3xl hover:shadow-2xl hover:scale-105 transition-all bg-[rgba(100,116,139,0.1)] border border-slate-500/20">
                <i class="fas fa-sign-out-alt text-4xl text-slate-400 mb-6 group-hover:scale-110 transition-transform"></i>
                <h3 class="text-2xl font-bold text-white mb-2">Déconnexion</h3>
                <p class="text-xl text-[rgba(200,210,255,0.7)]">Quitter le compte</p>
            </a>
        </div>
        
        <?php if (isAdmin()): ?>
            <div class="bg-gradient-to-r from-orange-500 to-red-600 text-white p-8 rounded-3xl shadow-2xl">
                <h3 class="text-2xl font-bold mb-4 flex items-center justify-center">
                    <i class="fas fa-crown mr-4"></i>Mode Administrateur
                </h3>
                <a href="admin.php" class="inline-block bg-white/20 backdrop-blur-xl text-white font-bold py-4 px-12 rounded-2xl hover:bg-white/30 transition-all shadow-xl">
                    <i class="fas fa-cogs mr-3"></i>Gestion boutique
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>