<?php
$page_title = "Gestion des Commandes";
require_once '../includes/pdo.php';
$cn = new connexion(); $db = $cn->CNXbase();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['statut'])) {
    $db->prepare("UPDATE commandes SET statut=? WHERE id=?")->execute([$_POST['statut'], (int)$_POST['id']]);
    $msg = "Statut mis à jour !";
}

$filtre = $_GET['statut'] ?? '';
$where  = $filtre ? "WHERE c.statut = '$filtre'" : '';
$commandes = $db->query("SELECT c.*, u.nom, u.prenom, u.email FROM commandes c JOIN utilisateurs u ON c.id_utilisateur = u.id $where ORDER BY c.date_commande DESC")->fetchAll(PDO::FETCH_ASSOC);

// Détail commande
$detail_cmd = null; $detail_items = [];
if (isset($_GET['voir'])) {
    $s = $db->prepare("SELECT * FROM commandes WHERE id=?"); $s->execute([(int)$_GET['voir']]); $detail_cmd = $s->fetch(PDO::FETCH_ASSOC);
    $d = $db->prepare("SELECT cd.*, p.nom, p.marque FROM commande_details cd JOIN produits p ON cd.id_produit = p.id WHERE cd.id_commande=?");
    $d->execute([(int)$_GET['voir']]); $detail_items = $d->fetchAll(PDO::FETCH_ASSOC);
}

require_once 'header_admin.php';
?>
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>

<!-- FILTRE STATUT -->
<div style="display:flex;gap:.5rem;margin-bottom:1.5rem;flex-wrap:wrap;">
    <?php foreach (['', 'en attente', 'confirmée', 'expédiée', 'livrée', 'annulée'] as $s): ?>
        <a href="commandes.php<?= $s ? '?statut='.urlencode($s) : '' ?>" 
           class="btn btn-sm <?= $filtre === $s ? 'btn-primary' : 'btn-outline' ?>">
            <?= $s ?: 'Toutes' ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($detail_cmd): ?>
<div class="admin-card" style="margin-bottom:2rem;border-left:4px solid var(--rose-deep);">
    <div class="admin-card-header">
        <h3>Détail commande #<?= $detail_cmd['id'] ?></h3>
        <a href="commandes.php" class="btn btn-sm btn-outline">Fermer</a>
    </div>
    <div class="admin-card-body">
        <table class="admin-table">
            <thead><tr><th>Produit</th><th>Marque</th><th>Qté</th><th>Prix unit.</th><th>Sous-total</th></tr></thead>
            <tbody>
                <?php foreach ($detail_items as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nom']) ?></td>
                        <td style="color:var(--gold);font-weight:600;"><?= htmlspecialchars($d['marque']) ?></td>
                        <td><?= $d['quantite'] ?></td>
                        <td><?= number_format($d['prix_unitaire'], 2) ?> TND</td>
                        <td style="font-weight:700;color:var(--rose-deep);"><?= number_format($d['prix_unitaire']*$d['quantite'], 2) ?> TND</td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4" style="text-align:right;font-weight:700;">TOTAL</td>
                    <td style="font-weight:700;color:var(--rose-deep);font-size:1.1rem;"><?= number_format($detail_cmd['total'], 2) ?> TND</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header"><h3>Commandes (<?= count($commandes) ?>)</h3></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>#</th><th>Client</th><th>Email</th><th>Date</th><th>Total</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($commandes as $cmd): ?>
                    <?php $cls_map = ['en attente'=>'status-attente','confirmée'=>'status-confirmee','expédiée'=>'status-expediee','livrée'=>'status-livree','annulée'=>'status-annulee']; ?>
                    <tr>
                        <td><strong>#<?= $cmd['id'] ?></strong></td>
                        <td><?= htmlspecialchars($cmd['prenom'].' '.$cmd['nom']) ?></td>
                        <td style="font-size:.82rem;color:var(--text-light);"><?= htmlspecialchars($cmd['email']) ?></td>
                        <td style="font-size:.82rem;"><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                        <td style="font-weight:700;color:var(--rose-deep);"><?= number_format($cmd['total'],2) ?> TND</td>
                        <td>
                            <form method="POST" style="display:inline-flex;gap:.5rem;align-items:center;">
                                <input type="hidden" name="id" value="<?= $cmd['id'] ?>">
                                <select name="statut" class="form-control" style="padding:.3rem .6rem;font-size:.8rem;border-radius:6px;" onchange="this.form.submit()">
                                    <?php foreach (['en attente','confirmée','expédiée','livrée','annulée'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $cmd['statut'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="commandes.php?voir=<?= $cmd['id'] ?>" class="btn btn-sm btn-dark"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'footer_admin.php'; ?>
