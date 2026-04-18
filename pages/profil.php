<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$page_title = "Mon Profil";
require_once '../includes/pdo.php';
$cn = new connexion();
$db = $cn->CNXbase();
$user_id = $_SESSION['user_id'];
$msg = ''; $erreur = '';

// Récupérer l'utilisateur
$stmt = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'modifier_profil') {
        $nom     = trim($_POST['nom'] ?? '');
        $prenom  = trim($_POST['prenom'] ?? '');
        $tel     = trim($_POST['telephone'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');

        if (empty($nom) || empty($prenom)) {
            $erreur = "Le nom et prénom sont obligatoires.";
        } else {
            $stmt = $db->prepare("UPDATE utilisateurs SET nom=?, prenom=?, telephone=?, adresse=? WHERE id=?");
            $stmt->execute([$nom, $prenom, $tel, $adresse, $user_id]);
            $_SESSION['user_nom']    = $nom;
            $_SESSION['user_prenom'] = $prenom;
            $msg = "Profil mis à jour avec succès !";
            // Rafraîchir
            $stmt2 = $db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
            $stmt2->execute([$user_id]);
            $user = $stmt2->fetch(PDO::FETCH_ASSOC);
        }
    }

    if ($action === 'changer_mdp') {
        $ancien   = $_POST['ancien_mdp'] ?? '';
        $nouveau  = $_POST['nouveau_mdp'] ?? '';
        $confirm  = $_POST['confirmer_mdp'] ?? '';

        if (!password_verify($ancien, $user['mot_de_passe'])) {
            $erreur = "Ancien mot de passe incorrect.";
        } elseif (strlen($nouveau) < 6) {
            $erreur = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        } elseif ($nouveau !== $confirm) {
            $erreur = "Les nouveaux mots de passe ne correspondent pas.";
        } else {
            $hash = password_hash($nouveau, PASSWORD_DEFAULT);
            $db->prepare("UPDATE utilisateurs SET mot_de_passe=? WHERE id=?")->execute([$hash, $user_id]);
            $msg = "Mot de passe modifié avec succès !";
        }
    }
}

require_once '../includes/header.php';
?>

<style>
.profile-page { padding: 3rem 5%; display: grid; grid-template-columns: 300px 1fr; gap: 2.5rem; }
.profile-sidebar { background: white; border-radius: var(--radius); padding: 2.5rem 2rem; text-align: center; box-shadow: 0 2px 15px rgba(0,0,0,0.05); height: fit-content; }
.avatar { width: 90px; height: 90px; border-radius: 50%; background: linear-gradient(135deg, var(--rose-deep), var(--gold)); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.2rem; font-size: 2.5rem; color: white; font-family: 'Playfair Display', serif; }
.profile-name { font-family: 'Playfair Display', serif; font-size: 1.4rem; margin-bottom: 0.3rem; }
.profile-email { color: var(--text-light); font-size: 0.85rem; }
.profile-stats { display: flex; gap: 1rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #f0e6ea; }
.ps-item { flex: 1; }
.ps-item strong { display: block; font-size: 1.4rem; color: var(--rose-deep); font-family: 'Playfair Display', serif; }
.ps-item span { font-size: 0.75rem; color: var(--text-light); }
.profile-main { display: flex; flex-direction: column; gap: 2rem; }
.profile-card { background: white; border-radius: var(--radius); padding: 2rem; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
.profile-card h3 { margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid var(--rose-light); font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
</style>

<div class="page-hero">
    <h1><i class="fas fa-user-circle"></i> Mon Profil</h1>
    <p>Gérez vos informations personnelles</p>
</div>

<div class="profile-page">
    <aside class="profile-sidebar">
        <div class="avatar"><?= strtoupper(substr($user['prenom'], 0, 1)) ?></div>
        <div class="profile-name"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></div>
        <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
        <?php if ($user['role'] === 'admin'): ?>
            <div style="margin-top:0.7rem;">
                <span class="status-badge" style="background:var(--gold-light);color:var(--gold);">
                    <i class="fas fa-crown"></i> Administrateur
                </span>
            </div>
        <?php endif; ?>
        <div class="profile-stats">
            <?php
            $nb_cmd = $db->prepare("SELECT COUNT(*) FROM commandes WHERE id_utilisateur = ?");
            $nb_cmd->execute([$user_id]);
            $total_cmd = $nb_cmd->fetchColumn();
            ?>
            <div class="ps-item">
                <strong><?= $total_cmd ?></strong>
                <span>Commandes</span>
            </div>
            <div class="ps-item">
                <strong><?= date('Y') - date('Y', strtotime($user['date_inscription'])) ?> an<?= (date('Y') - date('Y', strtotime($user['date_inscription'])) > 1) ? 's' : '' ?></strong>
                <span>Membre</span>
            </div>
        </div>
        <div style="margin-top:1.5rem;">
            <a href="mes_commandes.php" class="btn btn-outline" style="width:100%; justify-content:center;">
                <i class="fas fa-receipt"></i> Mes commandes
            </a>
        </div>
    </aside>

    <div class="profile-main">
        <?php if ($msg): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $msg ?></div>
        <?php endif; ?>
        <?php if ($erreur): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $erreur ?></div>
        <?php endif; ?>

        <!-- MODIFIER PROFIL -->
        <div class="profile-card">
            <h3><i class="fas fa-user-edit" style="color:var(--rose-deep)"></i> Informations personnelles</h3>
            <form method="POST">
                <input type="hidden" name="action" value="modifier_profil">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email <span style="color:var(--text-light);font-size:0.8rem;">(non modifiable)</span></label>
                    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f5f5f5;">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Adresse de livraison</label>
                    <textarea name="adresse" class="form-control" rows="3"><?= htmlspecialchars($user['adresse'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
            </form>
        </div>

        <!-- CHANGER MDP -->
        <div class="profile-card">
            <h3><i class="fas fa-lock" style="color:var(--rose-deep)"></i> Changer le mot de passe</h3>
            <form method="POST">
                <input type="hidden" name="action" value="changer_mdp">
                <div class="form-group">
                    <label>Ancien mot de passe</label>
                    <input type="password" name="ancien_mdp" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="nouveau_mdp" class="form-control" placeholder="Min. 6 caractères" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmer</label>
                        <input type="password" name="confirmer_mdp" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark">
                    <i class="fas fa-key"></i> Modifier le mot de passe
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
