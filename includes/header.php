<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calcul du nombre d'articles dans le panier
$nb_panier = 0;
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/pdo.php';
    $cn = new connexion();
    $db = $cn->CNXbase();
    $stmt = $db->prepare("SELECT SUM(quantite) FROM panier WHERE id_utilisateur = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $nb_panier = $stmt->fetchColumn() ?? 0;
}

$page_actuelle = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' | GLAM Beauty' : 'GLAM Beauty – Votre Beauté, Notre Passion' ?></title>
    <link rel="stylesheet" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>index.php" class="navbar-brand">
        GLAM<span>&</span>Beauty
    </a>
    
    <ul class="navbar-nav">
        <li><a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>index.php" 
               class="<?= $page_actuelle === 'index.php' ? 'active' : '' ?>">Accueil</a></li>
        <li><a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>pages/produits.php"
               class="<?= $page_actuelle === 'produits.php' ? 'active' : '' ?>">Produits</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>pages/profil.php"
                   class="<?= $page_actuelle === 'profil.php' ? 'active' : '' ?>">Mon Profil</a></li>
            <li><a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>pages/mes_commandes.php"
                   class="<?= $page_actuelle === 'mes_commandes.php' ? 'active' : '' ?>">Mes Commandes</a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>admin/dashboard.php" style="color: var(--gold) !important;">Admin</a></li>
            <?php endif; ?>
        <?php endif; ?>
    </ul>

    <div class="navbar-actions">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>pages/panier.php" class="btn-cart">
                <i class="fas fa-shopping-bag"></i>
                Panier
                <?php if ($nb_panier > 0): ?>
                    <span class="cart-count"><?= $nb_panier ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>pages/logout.php" class="btn btn-outline btn-sm">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        <?php else: ?>
            <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>pages/login.php" class="btn btn-outline btn-sm">Connexion</a>
            <a href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>pages/inscription.php" class="btn btn-primary btn-sm">Inscription</a>
        <?php endif; ?>
    </div>
</nav>

<div class="page-wrapper">
