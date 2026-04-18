<?php
$page_title = "Gestion des Clients";
require_once '../includes/pdo.php';
$cn = new connexion(); $db = $cn->CNXbase();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'supprimer') {
        $db->prepare("DELETE FROM utilisateurs WHERE id=? AND role='client'")->execute([(int)$_POST['id']]);
        $msg = "Client supprimé.";
    }
}

$clients = $db->query("SELECT u.*, COUNT(c.id) AS nb_commandes, COALESCE(SUM(c.total),0) AS total_depense 
                        FROM utilisateurs u 
                        LEFT JOIN commandes c ON c.id_utilisateur = u.id 
                        WHERE u.role='client' 
                        GROUP BY u.id 
                        ORDER BY u.date_inscription DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once 'header_admin.php';
?>
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="fas fa-users" style="color:var(--rose-deep);margin-right:.5rem"></i> Clients inscrits (<?= count($clients) ?>)</h3>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Inscription</th><th>Commandes</th><th>Dépenses</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $c): ?>
                    <tr>
                        <td><?= $c['id'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:.6rem;">
                                <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--rose-deep),var(--gold));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.8rem;flex-shrink:0;">
                                    <?= strtoupper(substr($c['prenom'],0,1)) ?>
                                </div>
                                <div>
                                    <div style="font-weight:600;"><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.85rem;"><?= htmlspecialchars($c['email']) ?></td>
                        <td style="font-size:.85rem;"><?= htmlspecialchars($c['telephone'] ?: '-') ?></td>
                        <td style="font-size:.82rem;color:var(--text-light);"><?= date('d/m/Y', strtotime($c['date_inscription'])) ?></td>
                        <td><span style="background:var(--rose-pale);color:var(--rose-deep);padding:.2rem .6rem;border-radius:8px;font-size:.8rem;font-weight:700;"><?= $c['nb_commandes'] ?></span></td>
                        <td style="font-weight:700;color:var(--rose-deep);"><?= number_format($c['total_depense'],2) ?> TND</td>
                        <td>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" data-confirm="Supprimer ce client et toutes ses données ?">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($clients)): ?>
                    <tr><td colspan="8" style="text-align:center;padding:3rem;color:var(--text-light);">Aucun client inscrit</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'footer_admin.php'; ?>
