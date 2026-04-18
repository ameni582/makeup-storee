<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Sécurité : accès admin uniquement
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../pages/login.php');
    exit;
}

$page_actuelle = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' | Admin GLAM' : 'Admin GLAM Beauty' ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="admin-body">

<!-- SIDEBAR -->
<aside class="admin-sidebar">
    <div class="admin-logo">
        <h2>GLAM<span>&</span>Beauty</h2>
        <p>Espace Administrateur</p>
    </div>

    <nav class="admin-nav">
        <div class="admin-nav-section">Principal</div>
        <a href="dashboard.php" class="<?= $page_actuelle === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Tableau de bord
        </a>

        <div class="admin-nav-section">Catalogue</div>
        <a href="produits.php" class="<?= $page_actuelle === 'produits.php' ? 'active' : '' ?>">
            <i class="fas fa-box-open"></i> Produits
        </a>
        <a href="categories.php" class="<?= $page_actuelle === 'categories.php' ? 'active' : '' ?>">
            <i class="fas fa-tags"></i> Catégories
        </a>

        <div class="admin-nav-section">Ventes</div>
        <a href="commandes.php" class="<?= $page_actuelle === 'commandes.php' ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i> Commandes
        </a>
        <a href="clients.php" class="<?= $page_actuelle === 'clients.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Clients
        </a>

        <div class="admin-nav-section">Site</div>
        <a href="../index.php" target="_blank">
            <i class="fas fa-external-link-alt"></i> Voir le site
        </a>
    </nav>

    <div class="admin-sidebar-footer">
        <div class="admin-user-info">
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['user_prenom'] ?? 'A', 0, 1)) ?></div>
            <div>
                <strong><?= htmlspecialchars(($_SESSION['user_prenom'] ?? '') . ' ' . ($_SESSION['user_nom'] ?? '')) ?></strong>
                <span><i class="fas fa-crown"></i> Administrateur</span>
            </div>
        </div>
        <a href="../pages/logout.php" class="btn btn-sm" style="width:100%; justify-content:center; background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.7); border-color:rgba(255,255,255,0.2);">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </div>
</aside>

<!-- MAIN -->
<main class="admin-main">
<div class="admin-topbar">
    <h1><?= $page_title ?? 'Administration' ?></h1>
    <div style="display:flex; align-items:center; gap:1rem;">
        <span style="font-size:0.85rem; color:var(--text-light);">
            <i class="fas fa-clock"></i> <?= date('d/m/Y H:i') ?>
        </span>
        <a href="../index.php" class="btn btn-outline btn-sm" target="_blank">
            <i class="fas fa-eye"></i> Voir le site
        </a>
    </div>
</div>
<div class="admin-content">
