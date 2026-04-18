<?php
$page_title = "Gestion des Produits";
require_once '../includes/pdo.php';
$cn = new connexion();
$db = $cn->CNXbase();
$msg = ''; $erreur = '';

// ACTIONS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'ajouter' || $action === 'modifier') {
        $nom         = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $prix        = (float)$_POST['prix'];
        $stock       = (int)$_POST['stock'];
        $marque      = trim($_POST['marque'] ?? '');
        $id_cat      = (int)$_POST['id_categorie'];
        $image       = trim($_POST['image'] ?? '');

        if (empty($nom) || $prix <= 0) {
            $erreur = "Nom et prix sont obligatoires.";
        } elseif ($action === 'ajouter') {
            $stmt = $db->prepare("INSERT INTO produits (nom, description, prix, stock, marque, id_categorie, image) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$nom, $description, $prix, $stock, $marque, $id_cat, $image]);
            $msg = "Produit ajouté avec succès !";
        } else {
            $id = (int)$_POST['id'];
            $stmt = $db->prepare("UPDATE produits SET nom=?, description=?, prix=?, stock=?, marque=?, id_categorie=?, image=? WHERE id=?");
            $stmt->execute([$nom, $description, $prix, $stock, $marque, $id_cat, $image, $id]);
            $msg = "Produit modifié avec succès !";
        }
    }

    if ($action === 'supprimer') {
        $id = (int)$_POST['id'];
        $db->prepare("DELETE FROM produits WHERE id=?")->execute([$id]);
        $msg = "Produit supprimé.";
    }
}

// Récupérer produits
$produits = $db->query("SELECT p.*, c.nom AS cat_nom FROM produits p LEFT JOIN categories c ON p.id_categorie = c.id ORDER BY p.date_ajout DESC")->fetchAll(PDO::FETCH_ASSOC);
$categories = $db->query("SELECT * FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

// Produit à modifier
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM produits WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

require_once 'header_admin.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $erreur ?></div><?php endif; ?>

<!-- FORMULAIRE AJOUT/EDIT -->
<div class="admin-card" style="margin-bottom:2rem;">
    <div class="admin-card-header">
        <h3><?= $edit ? '<i class="fas fa-edit"></i> Modifier le produit' : '<i class="fas fa-plus-circle"></i> Ajouter un produit' ?></h3>
        <?php if ($edit): ?><a href="produits.php" class="btn btn-sm btn-outline">Annuler</a><?php endif; ?>
    </div>
    <div class="admin-card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
            <div class="admin-form-grid">
                <div class="form-group">
                    <label>Nom du produit *</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($edit['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Marque</label>
                    <input type="text" name="marque" class="form-control" value="<?= htmlspecialchars($edit['marque'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Prix (TND) *</label>
                    <input type="number" name="prix" class="form-control" step="0.01" min="0" value="<?= $edit['prix'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" class="form-control" min="0" value="<?= $edit['stock'] ?? 0 ?>">
                </div>
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="id_categorie" class="form-control">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (($edit['id_categorie'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nom de l'image (ex: rouge_levres.jpg)</label>
                    <input type="text" name="image" class="form-control" value="<?= htmlspecialchars($edit['image'] ?? '') ?>" placeholder="nom_image.jpg">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?= $edit ? 'Enregistrer les modifications' : 'Ajouter le produit' ?>
            </button>
        </form>
    </div>
</div>

<!-- LISTE DES PRODUITS -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="fas fa-list" style="color:var(--rose-deep);margin-right:.5rem"></i> Liste des produits (<?= count($produits) ?>)</h3>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th><th>Produit</th><th>Catégorie</th><th>Marque</th><th>Prix</th><th>Stock</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
                        <td><span style="background:var(--rose-pale);color:var(--rose-deep);padding:.2rem .6rem;border-radius:8px;font-size:.78rem;"><?= htmlspecialchars($p['cat_nom'] ?? '-') ?></span></td>
                        <td style="color:var(--gold);font-weight:600;font-size:.85rem;"><?= htmlspecialchars($p['marque']) ?></td>
                        <td style="font-weight:700;color:var(--rose-deep);"><?= number_format($p['prix'], 2) ?> TND</td>
                        <td>
                            <span style="<?= $p['stock'] == 0 ? 'color:#e74c3c' : ($p['stock'] <= 5 ? 'color:#e67e22' : 'color:#27ae60') ?>;font-weight:700;">
                                <?= $p['stock'] ?>
                            </span>
                        </td>
                        <td style="display:flex;gap:.5rem;flex-wrap:wrap;">
                            <a href="produits.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-gold">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" data-confirm="Supprimer ce produit ?">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer_admin.php'; ?>
