<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$error   = '';
$success = '';

if ($_POST) {
    $nom              = trim($_POST['nom']);
    $prenom           = trim($_POST['prenom']);
    $email            = trim($_POST['email']);
    $telephone        = trim($_POST['telephone']);
    $adresse          = trim($_POST['adresse']);
    $password         = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if (empty($nom)) {
        $error = '⚠️ Le nom est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '❌ Email invalide.';
    } elseif (strlen($password) < 6) {
        $error = '❌ Le mot de passe doit faire au moins 6 caractères.';
    } elseif ($password !== $password_confirm) {
        $error = '❌ Les mots de passe ne correspondent pas.';
    } else {
        try {
            $stmt = $db->pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = '❌ Cet email est déjà utilisé.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->pdo->prepare("
                    INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, adresse, role)
                    VALUES (?, ?, ?, ?, ?, ?, 'client')
                ");
                $stmt->execute([$nom, $prenom, $email, $hashed_password, $telephone, $adresse]);

                $success = '✅ Compte créé ! Vous pouvez maintenant vous connecter.';
                $_POST = [];
            }
        } catch (PDOException $e) {
            $error = '❌ Erreur lors de l\'inscription.';
        }
    }
}

$pageTitle = "Inscription";
include __DIR__ . '/header.php';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="max-w-lg mx-auto">
        <div class="glass p-8 md:p-10">
            <div class="text-center mb-10">
                <div class="w-24 h-24 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl mx-auto flex items-center justify-center shadow-xl mb-6">
                    <i class="fas fa-user-plus text-2xl text-white"></i>
                </div>
                <h1 class="text-4xl font-black bg-gradient-to-r from-white via-[#A78BFA] to-[#0EA5E9] bg-clip-text text-transparent mb-2">
                    Créer un compte
                </h1>
                <p class="text-[rgba(200,210,255,0.7)]">Rejoignez TechZone en 1 minute</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/30 text-red-300 px-6 py-4 rounded-2xl mb-6">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 px-6 py-4 rounded-2xl mb-6 text-center">
                    <?= htmlspecialchars($success) ?>
                    <div class="mt-4">
                        <a href="connexion.php" class="inline-block btn-primary py-2 px-6">
                            Se connecter maintenant →
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!$success): ?>
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#c8d4ff] mb-2">Nom *</label>
                        <input type="text" name="nom" required
                               class="w-full px-4 py-3 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all text-white"
                               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#c8d4ff] mb-2">Prénom</label>
                        <input type="text" name="prenom"
                               class="w-full px-4 py-3 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all text-white"
                               value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#c8d4ff] mb-2">Email *</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all text-white"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#c8d4ff] mb-2">Téléphone</label>
                        <input type="tel" name="telephone"
                               class="w-full px-4 py-3 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all text-white"
                               value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#c8d4ff] mb-2">Mot de passe *</label>
                        <div class="relative">
                            <input type="password" name="password" id="password-field" required minlength="6"
                                   class="w-full px-4 py-3 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all text-white pr-10">
                            <i class="fas fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-[rgba(200,210,255,0.55)] hover:text-[#A78BFA] cursor-pointer"
                               onclick="togglePassword('password-field', this)"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#c8d4ff] mb-2">Adresse</label>
                    <textarea name="adresse" rows="2"
                              class="w-full px-4 py-3 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all text-white resize-vertical"><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#c8d4ff] mb-2">Confirmer mot de passe *</label>
                    <div class="relative">
                        <input type="password" name="password_confirm" id="password-confirm-field" required
                               class="w-full px-4 py-3 bg-[rgba(255,255,255,0.05)] border border-[rgba(255,255,255,0.08)] rounded-xl focus:ring-2 focus:ring-[#6C63FF]/30 focus:border-[#6C63FF] transition-all text-white pr-10">
                        <i class="fas fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-[rgba(200,210,255,0.55)] hover:text-[#A78BFA] cursor-pointer"
                           onclick="togglePassword('password-confirm-field', this)"></i>
                    </div>
                </div>

                <button type="submit"
                        class="w-full btn-primary justify-center text-lg py-4">
                    <i class="fas fa-user-plus mr-2"></i>
                    Créer mon compte
                </button>
            </form>
            <?php endif; ?>

            <div class="mt-8 pt-8 border-t border-[rgba(255,255,255,0.08)] text-center">
                <p class="text-sm text-[rgba(200,210,255,0.7)] mb-3">Déjà inscrit ?</p>
                <a href="connexion.php" class="inline-block btn-ghost">
                    Me connecter
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId, icon) {
    const field = document.getElementById(fieldId);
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