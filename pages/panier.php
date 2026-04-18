<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$page_title = "Mon Panier";
require_once '../includes/pdo.php';
$cn = new connexion();
$db = $cn->CNXbase();
$user_id = $_SESSION['user_id'];
$msg = ''; $erreur = '';

// ACTIONS PANIER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'modifier') {
        $id_panier = (int)$_POST['id_panier'];
        $quantite  = max(1, (int)$_POST['quantite']);
        $stmt = $db->prepare("UPDATE panier SET quantite = ? WHERE id = ? AND id_utilisateur = ?");
        $stmt->execute([$quantite, $id_panier, $user_id]);
        $msg = "Quantité mise à jour.";
    }

    if ($action === 'supprimer') {
        $id_panier = (int)$_POST['id_panier'];
        $stmt = $db->prepare("DELETE FROM panier WHERE id = ? AND id_utilisateur = ?");
        $stmt->execute([$id_panier, $user_id]);
        $msg = "Produit retiré du panier.";
    }

    if ($action === 'vider') {
        $db->prepare("DELETE FROM panier WHERE id_utilisateur = ?")->execute([$user_id]);
        $msg = "Panier vidé.";
    }

    if ($action === 'commander') {
        // Récupérer les items du panier
        $items_stmt = $db->prepare("SELECT pa.*, pr.prix, pr.stock, pr.nom FROM panier pa 
                                    JOIN produits pr ON pa.id_produit = pr.id 
                                    WHERE pa.id_utilisateur = ?");
        $items_stmt->execute([$user_id]);
        $items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($items)) {
            $erreur = "Votre panier est vide.";
        } else {
            $total = 0;
            foreach ($items as $item) $total += $item['prix'] * $item['quantite'];
            
            // Récupérer adresse de l'utilisateur
            $user_stmt = $db->prepare("SELECT adresse FROM utilisateurs WHERE id = ?");
            $user_stmt->execute([$user_id]);
            $user_data = $user_stmt->fetch(PDO::FETCH_ASSOC);

            // Créer la commande
            $cmd = $db->prepare("INSERT INTO commandes (id_utilisateur, total, adresse_livraison) VALUES (?,?,?)");
            $cmd->execute([$user_id, $total, $user_data['adresse'] ?? '']);
            $id_commande = $db->lastInsertId();

            // Insérer les détails
            $detail = $db->prepare("INSERT INTO commande_details (id_commande, id_produit, quantite, prix_unitaire) VALUES (?,?,?,?)");
            foreach ($items as $item) {
                $detail->execute([$id_commande, $item['id_produit'], $item['quantite'], $item['prix']]);
                // Mettre à jour le stock
                $db->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?")->execute([$item['quantite'], $item['id_produit']]);
            }

            // Vider le panier
            $db->prepare("DELETE FROM panier WHERE id_utilisateur = ?")->execute([$user_id]);
            header('Location: mes_commandes.php?commande=' . $id_commande);
            exit;
        }
    }
}

// Récupérer le panier
$stmt = $db->prepare("SELECT pa.*, pr.nom, pr.prix, pr.marque, pr.stock
                      FROM panier pa
                      JOIN produits pr ON pa.id_produit = pr.id
                      WHERE pa.id_utilisateur = ?
                      ORDER BY pa.date_ajout DESC");
$stmt->execute([$user_id]);
$panier_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($panier_items as $item) $total += $item['prix'] * $item['quantite'];

require_once '../includes/header.php';
?>

<style>
.cart-page { padding: 3rem 5%; }
.cart-layout { display: grid; grid-template-columns: 1fr 360px; gap: 2.5rem; }
.cart-items { background: white; border-radius: var(--radius); overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
.cart-item { display: grid; grid-template-columns: 80px 1fr auto; gap: 1.2rem; align-items: center; padding: 1.2rem 1.5rem; border-bottom: 1px solid #f0e6ea; }
.cart-item:last-child { border-bottom: none; }
.cart-item-img { width: 80px; height: 80px; border-radius: 10px; object-fit: cover; background: var(--rose-pale); }
.cart-item-name { font-family: 'Playfair Display', serif; font-size: 1rem; margin-bottom: 0.2rem; }
.cart-item-brand { font-size: 0.75rem; color: var(--gold); font-weight: 700; text-transform: uppercase; }
.cart-item-price { color: var(--rose-deep); font-weight: 700; }
.qty-wrap { display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; }
.qty-btn { width: 28px; height: 28px; border: 1.5px solid #e8d5db; background: white; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; color: var(--rose-deep); transition: var(--transition); }
.qty-btn:hover { background: var(--rose-deep); color: white; }
.qty-input { width: 45px; text-align: center; border: 1.5px solid #e8d5db; border-radius: 6px; padding: 0.3rem; font-weight: 700; }
.cart-summary { background: white; border-radius: var(--radius); padding: 2rem; box-shadow: 0 2px 15px rgba(0,0,0,0.05); height: fit-content; position: sticky; top: 90px; }
.summary-line { display: flex; justify-content: space-between; padding: 0.7rem 0; border-bottom: 1px solid #f0e6ea; font-size: 0.9rem; }
.summary-total { display: flex; justify-content: space-between; padding: 1rem 0 0; font-size: 1.2rem; font-weight: 700; color: var(--rose-deep); font-family: 'Playfair Display', serif; }
.empty-cart { text-align: center; padding: 5rem; }
</style>

<div class="page-hero">
    <h1><i class="fas fa-shopping-bag"></i> Mon Panier</h1>
    <p><?= count($panier_items) ?> article(s) dans votre panier</p>
</div>

<div class="cart-page">
    <?php if ($msg): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $msg ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $erreur ?></div>
    <?php endif; ?>

    <?php if (empty($panier_items)): ?>
        <div class="empty-cart">
            <div style="font-size:4rem; margin-bottom:1rem;">🛍️</div>
            <h3>Votre panier est vide</h3>
            <p style="color:var(--text-light); margin:1rem 0 2rem;">Découvrez nos magnifiques produits beauté</p>
            <a href="produits.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> Commencer mes achats
            </a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div>
                <!-- HEADER PANIER -->
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <h3 style="font-size:1.1rem;">Articles</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="vider">
                        <button type="submit" class="btn btn-sm" style="color:var(--text-light); background:none; border:1px solid #e8d5db;"
                                data-confirm="Vider tout le panier ?">
                            <i class="fas fa-trash"></i> Vider le panier
                        </button>
                    </form>
                </div>

                <div class="cart-items">
                    <?php foreach ($panier_items as $item): ?>
                        <div class="cart-item">
                            <img class="cart-item-img" 
                                 src="../assets/images/placeholder.jpg"
                                 onerror="this.src='https://picsum.photos/seed/<?= $item['id_produit'] ?>beauty/100/100'"
                                 alt="<?= htmlspecialchars($item['nom']) ?>">
                            <div>
                                <div class="cart-item-brand"><?= htmlspecialchars($item['marque']) ?></div>
                                <div class="cart-item-name"><?= htmlspecialchars($item['nom']) ?></div>
                                <div class="cart-item-price"><?= number_format($item['prix'], 2) ?> TND / unité</div>
                                <form method="POST" style="display:inline-flex; align-items:center; gap:0.5rem; margin-top:0.5rem;">
                                    <input type="hidden" name="action" value="modifier">
                                    <input type="hidden" name="id_panier" value="<?= $item['id'] ?>">
                                    <div class="qty-wrap">
                                        <button type="button" class="qty-btn" data-action="minus">−</button>
                                        <input type="number" name="quantite" class="qty-input" 
                                               value="<?= $item['quantite'] ?>" min="1" max="<?= $item['stock'] ?>">
                                        <button type="button" class="qty-btn" data-action="plus">+</button>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-outline">Mettre à jour</button>
                                </form>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-size:1.1rem; font-weight:700; color:var(--dark); margin-bottom:0.5rem;">
                                    <?= number_format($item['prix'] * $item['quantite'], 2) ?> TND
                                </div>
                                <form method="POST">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id_panier" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm="Retirer cet article ?">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- SUMMARY -->
            <div class="cart-summary">
                <h3 style="margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:2px solid var(--rose-light);">
                    Récapitulatif
                </h3>
                <div class="summary-line">
                    <span>Sous-total</span>
                    <span><?= number_format($total, 2) ?> TND</span>
                </div>
                <div class="summary-line">
                    <span>Livraison</span>
                    <span style="color:var(--rose-deep);"><?= $total >= 80 ? 'GRATUITE' : '7.00 TND' ?></span>
                </div>
                <?php if ($total < 80): ?>
                    <p style="font-size:0.78rem; color:var(--text-light); margin:0.5rem 0 1rem;">
                        <i class="fas fa-info-circle"></i> Ajoutez <?= number_format(80 - $total, 2) ?> TND pour la livraison gratuite !
                    </p>
                <?php endif; ?>
                <div class="summary-total">
                    <span>Total</span>
                    <span><?= number_format($total + ($total >= 80 ? 0 : 7), 2) ?> TND</span>
                </div>
                <form method="POST" style="margin-top:1.5rem;">
                    <input type="hidden" name="action" value="commander">
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%; justify-content:center;"
                            data-confirm="Confirmer votre commande ?">
                        <i class="fas fa-check"></i> Passer la commande
                    </button>
                </form>
                <a href="produits.php" class="btn btn-outline" style="width:100%; justify-content:center; margin-top:0.75rem;">
                    <i class="fas fa-arrow-left"></i> Continuer les achats
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
