<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
    header('Location: ../index.php');
    exit;
}

// Déjà connecté → redirection
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin.php');
    } else {
        header('Location: ../index.php');
    }
    exit;
}

$error = '';
$success = '';

if ($_POST) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        try {
            $stmt = $db->pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND actif = 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['mot_de_passe'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom']     = $user['nom'];
                $_SESSION['role']    = $user['role'];
                $_SESSION['email']   = $user['email'];

                $stmt = $db->pdo->prepare("UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);

                // Redirection après connexion
                if ($user['role'] === 'admin') {
                    $redirect = 'admin.php';
                } else {
                    $redirect = '../index.php';
                    if (isset($_GET['from'])) {
                        if ($_GET['from'] === 'panier') {
                            $redirect = 'panier.php';
                            if (isset($_GET['add'])) {
                                $redirect .= '?add=' . (int)$_GET['add'];
                            }
                        } elseif ($_GET['from'] === 'profil') {
                            $redirect = 'profil.php';
                        } elseif ($_GET['from'] === 'admin') {
                            $redirect = 'admin.php';
                        }
                    }
                }
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = '❌ Email ou mot de passe incorrect.';
            }
        } catch (PDOException $e) {
            $error = '❌ Erreur serveur.';
        }
    } else {
        $error = '⚠️ Veuillez remplir tous les champs.';
    }
}

$pageTitle = "Connexion";
include __DIR__ . '/header.php';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="max-w-md mx-auto">
        <!-- Carte glassmorphique -->
        <div class="glass p-8 md:p-10">
            <div class="text-center mb-10">
                <div class="w-24 h-24 bg-gradient-to-br from-[#6C63FF] to-[#3B82F6] rounded-3xl mx-auto flex items-center justify-center shadow-xl mb-6">
                    <i class="fas fa-lock text-2xl text-white"></i>
                </div>
                <h1 class="text-4xl font-black bg-gradient-to-r from-white via-[#A78BFA] to-[#0EA5E9] bg-clip-text text-transparent mb-2">
                    Connexion
                </h1>
                <p class="text-[rgba(200,210,255,0.7)]">Accédez à votre compte TechZone</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/30 text-red-300 px-6 py-4 rounded-2xl mb-6">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-[#c8d4ff] mb-3">Email</label>
                    <input type="email" name="email" required
                           class="w-full px-5 py-4 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-2xl focus:ring-4 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all duration-300 text-lg text-white placeholder:text-[rgba(200,210,255,0.55)]"
                           placeholder="votre@email.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#c8d4ff] mb-3">Mot de passe</label>
                    <div class="relative">
                        <input type="password" name="password" id="password-field" required
                               class="w-full px-5 py-4 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-2xl focus:ring-4 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all duration-300 text-lg text-white placeholder:text-[rgba(200,210,255,0.55)] pr-14"
                               placeholder="••••••••">
                        <i class="fas fa-eye absolute right-5 top-1/2 -translate-y-1/2 text-[rgba(200,210,255,0.55)] hover:text-[#A78BFA] cursor-pointer"
                           onclick="togglePassword()"></i>
                    </div>
                </div>

                <button type="submit"
                        class="w-full btn-primary justify-center text-lg py-4">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Se connecter
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-[rgba(255,255,255,0.08)] text-center">
                <p class="text-sm text-[rgba(200,210,255,0.7)] mb-4">Pas de compte ?</p>
                <a href="inscription.php" class="inline-block btn-ghost">
                    Créer un compte gratuit
                </a>
            </div>

            <div class="mt-8 p-4 bg-[rgba(108,99,255,0.1)] rounded-2xl border border-[rgba(108,99,255,0.2)]">
                <p class="text-xs text-[rgba(200,210,255,0.7)] text-center mb-2">👑 Compte Admin démo :</p>
                <p class="text-xs font-mono bg-[rgba(0,0,0,0.3)] px-3 py-1 rounded-xl text-center text-[#A78BFA]">
                    admin@techzone.com / password
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const field = document.getElementById('password-field');
    const icon = field.nextElementSibling;
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

</body>
</html>