<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
$page_title = "Connexion";
$erreur = '';
$succes = '';

require_once '../includes/pdo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $cn = new connexion();
        $db = $cn->CNXbase();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../index.php');
            }
            exit;
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
}
require_once '../includes/header.php';
?>

<style>
.auth-page {
    min-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--rose-pale) 0%, #fff 100%);
    padding: 3rem 1rem;
}

.auth-card {
    background: white;
    border-radius: 20px;
    padding: 3rem;
    width: 100%;
    max-width: 460px;
    box-shadow: 0 20px 60px rgba(201,99,122,0.12);
    border: 1px solid rgba(201,99,122,0.1);
    animation: cardIn 0.5s ease-out;
}

@keyframes cardIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.auth-logo {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-logo h2 {
    font-size: 2.2rem;
    color: var(--dark);
}

.auth-logo h2 span { color: var(--rose-deep); }

.auth-logo p { color: var(--text-light); font-size: 0.9rem; margin-top: 0.3rem; }

.auth-divider {
    text-align: center;
    margin: 1.5rem 0;
    color: var(--text-light);
    font-size: 0.85rem;
    position: relative;
}

.auth-divider::before, .auth-divider::after {
    content: '';
    position: absolute;
    top: 50%;
    width: 40%;
    height: 1px;
    background: #e8d5db;
}

.auth-divider::before { left: 0; }
.auth-divider::after { right: 0; }
</style>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <h2>GLAM<span>&</span>Beauty</h2>
            <p>Bienvenue ! Connectez-vous à votre compte</p>
        </div>

        <?php if ($erreur): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $erreur ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['inscrit'])): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Compte créé avec succès ! Connectez-vous maintenant.</div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope" style="color:var(--rose-deep);margin-right:.4rem"></i> Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       placeholder="votre@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="mot_de_passe"><i class="fas fa-lock" style="color:var(--rose-deep);margin-right:.4rem"></i> Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:0.5rem; padding:1rem;">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>

        <div class="auth-divider">ou</div>

        <div style="text-align:center;">
            <p style="color:var(--text-mid); font-size:0.9rem;">
                Pas encore de compte ? 
                <a href="inscription.php" style="color:var(--rose-deep); font-weight:700;">Créer un compte</a>
            </p>
        </div>

        <div style="margin-top:1.5rem; background:var(--gold-light); border-radius:8px; padding:1rem; font-size:0.8rem; color:var(--text-mid);">
            <strong>Compte admin test :</strong> admin@glam.com / admin123
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
