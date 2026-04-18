<?php
session_start();
$page_title = "Nos Produits";
require_once '../includes/pdo.php';
$cn = new connexion();
$db = $cn->CNXbase();

// Filtres
$cat_id    = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;
$recherche = trim($_GET['q'] ?? '');
$tri       = $_GET['tri'] ?? 'date_ajout';

// Construire la requête
$where = "WHERE 1=1";
$params = [];

if ($cat_id > 0) {
    $where .= " AND p.id_categorie = ?";
    $params[] = $cat_id;
}

if (!empty($recherche)) {
    $where .= " AND (p.nom LIKE ? OR p.marque LIKE ? OR p.description LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

$order_map = [
    'prix_asc'    => 'p.prix ASC',
    'prix_desc'   => 'p.prix DESC',
    'nom'         => 'p.nom ASC',
    'date_ajout'  => 'p.date_ajout DESC',
];
$order = $order_map[$tri] ?? 'p.date_ajout DESC';

$sql = "SELECT p.*, c.nom AS categorie_nom 
        FROM produits p 
        LEFT JOIN categories c ON p.id_categorie = c.id 
        $where ORDER BY $order";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Catégories pour le filtre
$cats = $db->query("SELECT * FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

// Message ajout panier
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    if ($_POST['action'] === 'ajouter') {
        $id_produit = (int)$_POST['id_produit'];
        // Vérifier si déjà dans le panier
        $check = $db->prepare("SELECT id, quantite FROM panier WHERE id_utilisateur = ? AND id_produit = ?");
        $check->execute([$_SESSION['user_id'], $id_produit]);
        $exist = $check->fetch();
        if ($exist) {
            $upd = $db->prepare("UPDATE panier SET quantite = quantite + 1 WHERE id = ?");
            $upd->execute([$exist['id']]);
        } else {
            $ins = $db->prepare("INSERT INTO panier (id_utilisateur, id_produit, quantite) VALUES (?,?,1)");
            $ins->execute([$_SESSION['user_id'], $id_produit]);
        }
        $msg = "Produit ajouté au panier !";
    }
}

require_once '../includes/header.php';
?>

<style>
.products-page { padding: 0; }

.page-hero { padding: 3rem 5%; margin-bottom: 0; }

.products-layout {
    display: grid;
    grid-template-columns: 270px 1fr;
    gap: 2.5rem;
    padding: 3rem 5%;
}

.sidebar {
    background: white;
    border-radius: var(--radius);
    padding: 2rem;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    height: fit-content;
    position: sticky;
    top: 90px;
    border: 1px solid rgba(201,99,122,0.1);
}

.sidebar h3 {
    font-size: 1rem;
    margin-bottom: 1rem;
    color: var(--dark);
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--rose-light);
}

.filter-list { list-style: none; }
.filter-list li { margin-bottom: 0.4rem; }
.filter-list li a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.6rem 0.8rem;
    border-radius: 8px;
    font-size: 0.9rem;
    color: var(--text-mid);
    transition: var(--transition);
}
.filter-list li a:hover,
.filter-list li a.active {
    background: var(--rose-pale);
    color: var(--rose-deep);
    font-weight: 600;
}

.products-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 2rem;
}

.results-count { color: var(--text-light); font-size: 0.9rem; }
.results-count strong { color: var(--dark); }

.search-bar-wrap {
    display: flex;
    gap: 0;
}

.search-bar-wrap input {
    border-radius: 30px 0 0 30px;
    border-right: none;
    width: 260px;
}

.search-bar-wrap button {
    background: var(--rose-deep);
    color: white;
    border: none;
    padding: 0.8rem 1.2rem;
    border-radius: 0 30px 30px 0;
    cursor: pointer;
    transition: var(--transition);
}

.search-bar-wrap button:hover { background: #b5556c; }

.empty-state {
    text-align: center;
    padding: 5rem 2rem;
    grid-column: 1 / -1;
}

.empty-state .emoji { font-size: 4rem; margin-bottom: 1rem; }
</style>

<div class="page-hero">
    <h1>Nos Produits Beauté</h1>
    <p>Explorez notre collection complète de maquillage et soins</p>
</div>

<div class="products-page">
    <?php if ($msg): ?>
        <div class="alert alert-success" style="margin: 1rem 5%;"><i class="fas fa-check-circle"></i> <?= $msg ?></div>
    <?php endif; ?>

    <div class="products-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <h3>🔍 Rechercher</h3>
            <form method="GET">
                <div class="search-bar-wrap" style="margin-bottom:1.5rem;">
                    <input type="text" name="q" class="form-control" placeholder="Rechercher..." value="<?= htmlspecialchars($recherche) ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </div>
                <?php if ($cat_id): ?>
                    <input type="hidden" name="categorie" value="<?= $cat_id ?>">
                <?php endif; ?>
            </form>

            <h3>📂 Catégories</h3>
            <ul class="filter-list">
                <li>
                    <a href="produits.php<?= $recherche ? '?q='.urlencode($recherche) : '' ?>" 
                       class="<?= $cat_id === 0 ? 'active' : '' ?>">
                        Tous les produits
                        <span style="background:var(--rose-light);color:var(--rose-deep);padding:0.1rem 0.5rem;border-radius:10px;font-size:0.75rem;"><?= count($produits) ?></span>
                    </a>
                </li>
                <?php foreach ($cats as $cat): ?>
                    <li>
                        <a href="produits.php?categorie=<?= $cat['id'] ?><?= $recherche ? '&q='.urlencode($recherche) : '' ?>"
                           class="<?= $cat_id === $cat['id'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($cat['nom']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <h3 style="margin-top:1.5rem;">⚙️ Trier par</h3>
            <form method="GET">
                <?php if ($cat_id): ?><input type="hidden" name="categorie" value="<?= $cat_id ?>"><?php endif; ?>
                <?php if ($recherche): ?><input type="hidden" name="q" value="<?= htmlspecialchars($recherche) ?>"><?php endif; ?>
                <select name="tri" class="form-control" onchange="this.form.submit()">
                    <option value="date_ajout" <?= $tri === 'date_ajout' ? 'selected' : '' ?>>Plus récents</option>
                    <option value="prix_asc" <?= $tri === 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
                    <option value="prix_desc" <?= $tri === 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                    <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Nom A-Z</option>
                </select>
            </form>
        </aside>

        <!-- PRODUCTS GRID -->
        <div>
            <div class="products-top">
                <p class="results-count"><strong><?= count($produits) ?></strong> produit(s) trouvé(s)</p>
            </div>

            <?php if (empty($produits)): ?>
                <div class="empty-state">
                    <div class="emoji">🔍</div>
                    <h3>Aucun produit trouvé</h3>
                    <p style="color:var(--text-light); margin:1rem 0;">Essayez d'autres mots-clés ou explorez nos catégories</p>
                    <a href="produits.php" class="btn btn-primary">Voir tous les produits</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($produits as $p): ?>
                        <div class="product-card">
                            <div class="product-img-wrap">
                                <img src="../assets/images/placeholder_product.jpg"
                                     alt="<?= htmlspecialchars($p['nom']) ?>"
                                     onerror="this.src='https://picsum.photos/seed/<?= $p['id'] ?>beauty/400/300'">
                                <?php if ($p['stock'] <= 5 && $p['stock'] > 0): ?>
                                    <span class="product-badge" style="background:var(--gold);">Presque épuisé</span>
                                <?php elseif ($p['stock'] == 0): ?>
                                    <span class="product-badge" style="background:#999;">Épuisé</span>
                                <?php else: ?>
                                    <span class="product-badge"><?= htmlspecialchars($p['categorie_nom'] ?? '') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <div class="product-brand"><?= htmlspecialchars($p['marque']) ?></div>
                                <h3 class="product-name"><?= htmlspecialchars($p['nom']) ?></h3>
                                <p class="product-desc"><?= htmlspecialchars($p['description']) ?></p>
                                <div class="product-footer">
                                    <span class="product-price"><?= number_format($p['prix'], 2) ?> TND</span>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <?php if ($p['stock'] > 0): ?>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="ajouter">
                                                <input type="hidden" name="id_produit" value="<?= $p['id'] ?>">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-cart-plus"></i> Ajouter
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="btn btn-sm" style="background:#eee;color:#999;cursor:default;">Épuisé</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-outline btn-sm">
                                            <i class="fas fa-sign-in-alt"></i> Connexion
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
