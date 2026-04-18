<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$page_title = "Mes Commandes";
require_once '../includes/pdo.php';
$cn = new connexion();
$db = $cn->CNXbase();
$user_id = $_SESSION['user_id'];

// Récupérer les commandes
$stmt = $db->prepare("SELECT * FROM commandes WHERE id_utilisateur = ? ORDER BY date_commande DESC");
$stmt->execute([$user_id]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Commande en vue détail
$detail_id = (int)($_GET['commande'] ?? 0);
$details_commande = [];
if ($detail_id) {
    $d = $db->prepare("SELECT cd.*, p.nom, p.marque, p.image FROM commande_details cd 
                       JOIN produits p ON cd.id_produit = p.id 
                       WHERE cd.id_commande = ?");
    $d->execute([$detail_id]);
    $details_commande = $d->fetchAll(PDO::FETCH_ASSOC);
}

require_once '../includes/header.php';
?>

<style>
.orders-page { padding: 3rem 5%; }
.order-card { background: white; border-radius: var(--radius); margin-bottom: 1.2rem; box-shadow: 0 2px 15px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid rgba(201,99,122,0.08); }
.order-header { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 1.5rem; background: var(--rose-pale); }
.order-id { font-weight: 700; color: var(--dark); }
.order-date { color: var(--text-light); font-size: 0.85rem; }
.order-body { padding: 1.5rem; }
.order-meta { display: flex; gap: 3rem; }
.order-meta-item label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-light); display: block; margin-bottom: 0.2rem; }
.order-meta-item span { font-weight: 600; color: var(--dark); }
.details-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
.details-table th { background: #f8f0f3; padding: 0.7rem 1rem; text-align: left; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-mid); }
.details-table td { padding: 0.8rem 1rem; border-bottom: 1px solid #f0e6ea; font-size: 0.9rem; }
.detail-card { background: white; border-radius: var(--radius); padding: 2rem; margin-bottom: 2rem; box-shadow: 0 4px 25px rgba(201,99,122,0.12); border-left: 4px solid var(--rose-deep); }
</style>

<div class="page-hero">
    <h1><i class="fas fa-receipt"></i> Mes Commandes</h1>
    <p>Suivez l'état de vos commandes en temps réel</p>
</div>

<div class="orders-page">
    <?php if (isset($_GET['commande'])): ?>
        <div class="detail-card">
            <h3 style="color:var(--rose-deep); margin-bottom:0.5rem;">
                <i class="fas fa-check-circle"></i> Commande #<?= $detail_id ?> passée avec succès !
            </h3>
            <p style="color:var(--text-mid); margin-bottom:1.5rem;">Merci pour votre achat ! Votre commande est en cours de traitement.</p>
            
            <?php if ($details_commande): ?>
                <table class="details-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Marque</th>
                            <th>Qté</th>
                            <th>Prix unitaire</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($details_commande as $d): ?>
                            <tr>
                                <td><?= htmlspecialchars($d['nom']) ?></td>
                                <td style="color:var(--gold);font-weight:700;"><?= htmlspecialchars($d['marque']) ?></td>
                                <td><?= $d['quantite'] ?></td>
                                <td><?= number_format($d['prix_unitaire'], 2) ?> TND</td>
                                <td style="font-weight:700;color:var(--rose-deep);"><?= number_format($d['prix_unitaire'] * $d['quantite'], 2) ?> TND</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($commandes)): ?>
        <div style="text-align:center; padding:5rem;">
            <div style="font-size:4rem; margin-bottom:1rem;">📦</div>
            <h3>Aucune commande pour l'instant</h3>
            <p style="color:var(--text-light); margin:1rem 0 2rem;">Vous n'avez pas encore passé de commande.</p>
            <a href="produits.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> Découvrir nos produits
            </a>
        </div>
    <?php else: ?>
        <?php foreach ($commandes as $cmd): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-id">Commande #<?= $cmd['id'] ?></div>
                        <div class="order-date"><?= date('d/m/Y à H:i', strtotime($cmd['date_commande'])) ?></div>
                    </div>
                    <?php
                    $statut_class = [
                        'en attente'  => 'status-attente',
                        'confirmée'   => 'status-confirmee',
                        'expédiée'    => 'status-expediee',
                        'livrée'      => 'status-livree',
                        'annulée'     => 'status-annulee',
                    ];
                    $cls = $statut_class[$cmd['statut']] ?? 'status-attente';
                    ?>
                    <span class="status-badge <?= $cls ?>">
                        <?= htmlspecialchars($cmd['statut']) ?>
                    </span>
                </div>
                <div class="order-body">
                    <div class="order-meta">
                        <div class="order-meta-item">
                            <label>Total</label>
                            <span style="color:var(--rose-deep); font-size:1.2rem;"><?= number_format($cmd['total'], 2) ?> TND</span>
                        </div>
                        <div class="order-meta-item">
                            <label>Adresse de livraison</label>
                            <span><?= htmlspecialchars($cmd['adresse_livraison'] ?: 'Non renseignée') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
