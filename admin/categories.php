<?php
$page_title = "Gestion des Catégories";
require_once '../includes/pdo.php';
$cn = new connexion(); $db = $cn->CNXbase();
$msg = ''; $erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'ajouter' || $action === 'modifier') {
        $nom  = trim($_POST['nom'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if (empty($nom)) { $erreur = "Le nom est obligatoire."; }
        elseif ($action === 'ajouter') {
            $db->prepare("INSERT INTO categories (nom, description) VALUES (?,?)")->execute([$nom, $desc]);
            $msg = "Catégorie ajoutée !";
        } else {
            $db->prepare("UPDATE categories SET nom=?, description=? WHERE id=?")->execute([$nom, $desc, (int)$_POST['id']]);
            $msg = "Catégorie modifiée !";
        }
    }
    if ($action === 'supprimer') {
        $db->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = "Catégorie supprimée.";
    }
}

$categories = $db->query("SELECT c.*, COUNT(p.id) AS nb_produits FROM categories c LEFT JOIN produits p ON p.id_categorie = c.id GROUP BY c.id ORDER BY c.nom")->fetchAll(PDO::FETCH_ASSOC);
$edit = null;
if (isset($_GET['edit'])) { $s = $db->prepare("SELECT * FROM categories WHERE id=?"); $s->execute([(int)$_GET['edit']]); $edit = $s->fetch(PDO::FETCH_ASSOC); }

require_once 'header_admin.php';
?>
<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-error"><?= $erreur ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:380px 1fr;gap:1.5rem;">
    <div class="admin-card" style="height:fit-content;">
        <div class="admin-card-header">
            <h3><?= $edit ? '<i class="fas fa-edit"></i> Modifier' : '<i class="fas fa-plus"></i> Ajouter' ?></h3>
            <?php if ($edit): ?><a href="categories.php" class="btn btn-sm btn-outline">Annuler</a><?php endif; ?>
        </div>
        <div class="admin-card-body">
            <form method="POST">
                <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
                <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
                <div class="form-group">
                    <label>Nom de la catégorie *</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($edit['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><h3>Liste des catégories (<?= count($categories) ?>)</h3></div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>#</th><th>Nom</th><th>Description</th><th>Produits</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><strong><?= htmlspecialchars($c['nom']) ?></strong></td>
                            <td style="font-size:.85rem;color:var(--text-light);"><?= htmlspecialchars(substr($c['description'] ?? '', 0, 50)) ?>...</td>
                            <td><span style="background:var(--rose-pale);color:var(--rose-deep);padding:.2rem .6rem;border-radius:8px;font-size:.8rem;font-weight:700;"><?= $c['nb_produits'] ?></span></td>
                            <td style="display:flex;gap:.5rem;">
                                <a href="categories.php?edit=<?= $c['id'] ?>" class="btn btn-sm btn-gold"><i class="fas fa-edit"></i></a>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Supprimer cette catégorie ?"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once 'footer_admin.php'; ?>
