<?php
$page_title = "Tableau de Bord";
require_once '../includes/pdo.php';
$cn = new connexion();
$db = $cn->CNXbase();

// Statistiques
$nb_produits   = $db->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$nb_commandes  = $db->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$nb_clients    = $db->query("SELECT COUNT(*) FROM utilisateurs WHERE role='client'")->fetchColumn();
$ca_total      = $db->query("SELECT COALESCE(SUM(total), 0) FROM commandes WHERE statut != 'annulée'")->fetchColumn();

// Dernières commandes
$dernières_cmd = $db->query("SELECT c.*, u.nom, u.prenom FROM commandes c 
                              JOIN utilisateurs u ON c.id_utilisateur = u.id 
                              ORDER BY c.date_commande DESC LIMIT 7")->fetchAll(PDO::FETCH_ASSOC);

// Produits les plus vendus
$top_produits = $db->query("SELECT p.nom, p.marque, SUM(cd.quantite) AS total_vendu 
                             FROM commande_details cd 
                             JOIN produits p ON cd.id_produit = p.id 
                             GROUP BY p.id ORDER BY total_vendu DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Produits stock faible
$stock_faible = $db->query("SELECT * FROM produits WHERE stock <= 5 ORDER BY stock ASC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

require_once 'header_admin.php';
?>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-box-open"></i></div>
        <div class="stat-info">
            <h3><?= $nb_produits ?></h3>
            <p>Produits actifs</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-info">
            <h3><?= $nb_commandes ?></h3>
            <p>Commandes totales</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3><?= $nb_clients ?></h3>
            <p>Clients inscrits</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-coins"></i></div>
        <div class="stat-info">
            <h3><?= number_format($ca_total, 0) ?> TND</h3>
            <p>Chiffre d'affaires</p>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 380px; gap:1.5rem;">
    <!-- DERNIÈRES COMMANDES -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3><i class="fas fa-receipt" style="color:var(--rose-deep);margin-right:.5rem"></i> Dernières commandes</h3>
            <a href="commandes.php" class="btn btn-sm btn-outline">Voir tout</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dernières_cmd as $cmd): ?>
                        <?php
                        $cls_map = [
                            'en attente' => 'status-attente',
                            'confirmée' => 'status-confirmee',
                            'expédiée' => 'status-expediee',
                            'livrée' => 'status-livree',
                            'annulée' => 'status-annulee',
                        ];
                        $cls = $cls_map[$cmd['statut']] ?? 'status-attente';
                        ?>
                        <tr>
                            <td><strong>#<?= $cmd['id'] ?></strong></td>
                            <td><?= htmlspecialchars($cmd['prenom'] . ' ' . $cmd['nom']) ?></td>
                            <td style="font-size:0.82rem; color:var(--text-light);"><?= date('d/m/Y', strtotime($cmd['date_commande'])) ?></td>
                            <td style="font-weight:700; color:var(--rose-deep);"><?= number_format($cmd['total'], 2) ?> TND</td>
                            <td><span class="status-badge <?= $cls ?>"><?= htmlspecialchars($cmd['statut']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <!-- TOP PRODUITS -->
        <div class="admin-card" style="margin-bottom:1.5rem;">
            <div class="admin-card-header">
                <h3><i class="fas fa-trophy" style="color:var(--gold);margin-right:.5rem"></i> Top produits</h3>
            </div>
            <div class="admin-card-body" style="padding:1rem;">
                <?php foreach ($top_produits as $i => $p): ?>
                    <div style="display:flex; align-items:center; gap:0.75rem; padding:0.6rem 0; <?= $i < count($top_produits)-1 ? 'border-bottom:1px solid #f0e6ea;' : '' ?>">
                        <span style="width:24px; height:24px; border-radius:50%; background:var(--rose-pale); color:var(--rose-deep); font-size:0.75rem; font-weight:700; display:flex; align-items:center; justify-content:center;"><?= $i+1 ?></span>
                        <div style="flex:1;">
                            <div style="font-size:0.88rem; font-weight:600;"><?= htmlspecialchars($p['nom']) ?></div>
                            <div style="font-size:0.75rem; color:var(--gold);"><?= htmlspecialchars($p['marque']) ?></div>
                        </div>
                        <span style="font-weight:700; color:var(--rose-deep);"><?= $p['total_vendu'] ?> vendus</span>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($top_produits)): ?>
                    <p style="text-align:center; color:var(--text-light); font-size:0.85rem; padding:1rem;">Aucune vente encore</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- STOCK FAIBLE -->
        <?php if (!empty($stock_faible)): ?>
        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fas fa-exclamation-triangle" style="color:#e67e22;margin-right:.5rem"></i> Stock faible</h3>
            </div>
            <div class="admin-card-body" style="padding:1rem;">
                <?php foreach ($stock_faible as $i => $p): ?>
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:0.5rem 0; <?= $i < count($stock_faible)-1 ? 'border-bottom:1px solid #f0e6ea;' : '' ?>">
                        <span style="font-size:0.88rem;"><?= htmlspecialchars($p['nom']) ?></span>
                        <span style="background:<?= $p['stock'] == 0 ? '#f8d7da' : '#fff3cd' ?>; color:<?= $p['stock'] == 0 ? '#721c24' : '#856404' ?>; padding:0.2rem 0.6rem; border-radius:10px; font-size:0.75rem; font-weight:700;">
                            <?= $p['stock'] ?> restants
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer_admin.php'; ?>
