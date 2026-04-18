<?php
session_start();
if (isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit; }
$page_title = "Inscription";
$erreur = '';

require_once '../includes/pdo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom'] ?? '');
    $prenom    = trim($_POST['prenom'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $tel       = trim($_POST['telephone'] ?? '');
    $adresse   = trim($_POST['adresse'] ?? '');
    $mdp       = $_POST['mot_de_passe'] ?? '';
    $mdp_conf  = $_POST['mot_de_passe_confirm'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($mdp !== $mdp_conf) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        $cn = new connexion();
        $db = $cn->CNXbase();

        // Vérifier si email déjà utilisé
        $check = $db->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, adresse) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$nom, $prenom, $email, $hash, $tel, $adresse]);
            header('Location: login.php?inscrit=1');
            exit;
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
    max-width: 520px;
    box-shadow: 0 20px 60px rgba(201,99,122,0.12);
    border: 1px solid rgba(201,99,122,0.1);
}
.auth-logo { text-align: center; margin-bottom: 2rem; }
.auth-logo h2 { font-size: 2rem; color: var(--dark); }
.auth-logo h2 span { color: var(--rose-deep); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
</style>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <h2>GLAM<span>&</span>Beauty</h2>
            <p style="color:var(--text-light); font-size:0.9rem; margin-top:0.3rem;">Créez votre compte beauté gratuitement</p>
        </div>

        <?php if ($erreur): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $erreur ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Nom <span style="color:red">*</span></label>
                    <input type="text" name="nom" class="form-control" placeholder="Votre nom"
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom <span style="color:red">*</span></label>
                    <input type="text" name="prenom" class="form-control" placeholder="Votre prénom"
                           value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Email <span style="color:red">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="votre@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" class="form-control" placeholder="+216 XX XXX XXX"
                       value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Adresse de livraison</label>
                <textarea name="adresse" class="form-control" placeholder="Votre adresse complète..." rows="2"><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Mot de passe <span style="color:red">*</span></label>
                    <input type="password" name="mot_de_passe" class="form-control" placeholder="Min. 6 caractères" required>
                </div>
                <div class="form-group">
                    <label>Confirmer <span style="color:red">*</span></label>
                    <input type="password" name="mot_de_passe_confirm" class="form-control" placeholder="Répéter..." required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:1rem; margin-top:0.5rem;">
                <i class="fas fa-user-plus"></i> Créer mon compte
            </button>
        </form>

        <div style="text-align:center; margin-top:1.5rem;">
            <p style="color:var(--text-mid); font-size:0.9rem;">
                Déjà un compte ? 
                <a href="login.php" style="color:var(--rose-deep); font-weight:700;">Se connecter</a>
            </p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
