<?php
session_start();
$page_title = "Accueil";
require_once 'includes/pdo.php';
$cn = new connexion();
$db = $cn->CNXbase();

// Récupérer les produits en vedette (8 derniers)
$stmt = $db->query("SELECT p.*, c.nom AS categorie_nom 
                    FROM produits p 
                    LEFT JOIN categories c ON p.id_categorie = c.id 
                    ORDER BY p.date_ajout DESC LIMIT 8");
$produits_vedette = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les catégories
$stmt_cats = $db->query("SELECT * FROM categories");
$categories = $stmt_cats->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<style>
/* HERO SECTION */
.hero {
    background: linear-gradient(135deg, #1a1118 0%, #2d1f2a 50%, #3d1f2e 100%);
    min-height: 85vh;
    display: flex;
    align-items: center;
    padding: 0 5%;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    top: -20%;
    right: -5%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(201,99,122,0.25) 0%, transparent 65%);
    border-radius: 50%;
}

.hero::after {
    content: '';
    position: absolute;
    bottom: -10%;
    left: 30%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(212,168,83,0.12) 0%, transparent 65%);
    border-radius: 50%;
}

.hero-content {
    max-width: 600px;
    position: relative;
    z-index: 2;
    animation: heroFadeIn 1s ease-out;
}

@keyframes heroFadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.hero-eyebrow {
    color: var(--gold);
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 3px;
    margin-bottom: 1.2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.hero-eyebrow::before {
    content: '';
    width: 40px;
    height: 2px;
    background: var(--gold);
    display: block;
}

.hero h1 {
    font-size: 4rem;
    color: white;
    line-height: 1.1;
    margin-bottom: 1.5rem;
}

.hero h1 em {
    color: var(--rose-deep);
    font-style: italic;
}

.hero p {
    color: rgba(255,255,255,0.7);
    font-size: 1.05rem;
    margin-bottom: 2.5rem;
    line-height: 1.8;
}

.hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }

.hero-stats {
    display: flex;
    gap: 3rem;
    margin-top: 4rem;
    padding-top: 3rem;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.stat-item h3 {
    font-size: 2rem;
    color: var(--gold);
    font-family: 'Playfair Display', serif;
    margin-bottom: 0.2rem;
}

.stat-item p { color: rgba(255,255,255,0.5); font-size: 0.85rem; }

/* CATEGORIES */
.categories-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 1.5rem;
}

.cat-card {
    background: var(--rose-pale);
    border-radius: var(--radius);
    padding: 2rem 1.5rem;
    text-align: center;
    border: 2px solid transparent;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    color: inherit;
    display: block;
}

.cat-card:hover {
    border-color: var(--rose-deep);
    background: white;
    transform: translateY(-4px);
    box-shadow: var(--shadow);
}

.cat-icon {
    font-size: 2.2rem;
    margin-bottom: 1rem;
    display: block;
}

.cat-card h4 {
    font-size: 1rem;
    margin-bottom: 0.3rem;
    color: var(--dark);
}

.cat-card span {
    font-size: 0.8rem;
    color: var(--text-light);
}

/* FEATURED BANNER */
.banner-strip {
    background: linear-gradient(90deg, var(--rose-deep), var(--dark-mid));
    padding: 2rem 5%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-radius: var(--radius);
    margin: 0 5%;
}

.banner-strip h3 { color: white; font-size: 1.6rem; }
.banner-strip p { color: rgba(255,255,255,0.8); margin-top: 0.3rem; }

/* WHY US */
.features-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
}

.feature-item {
    text-align: center;
    padding: 2rem;
}

.feature-icon {
    width: 70px;
    height: 70px;
    background: var(--rose-pale);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.2rem;
    font-size: 1.6rem;
    color: var(--rose-deep);
    border: 2px solid var(--rose-light);
}

.feature-item h4 { margin-bottom: 0.5rem; font-size: 1rem; }
.feature-item p { font-size: 0.85rem; color: var(--text-light); }
</style>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-eyebrow">Nouvelle Collection 2025</div>
        <h1>Révélez votre<br><em>Beauté Naturelle</em></h1>
        <p>Découvrez notre sélection de produits de maquillage et de soins haut de gamme. Des formules innovantes pour sublimer chaque beauté.</p>
        <div class="hero-btns">
            <a href="pages/produits.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> Découvrir la Collection
            </a>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="pages/inscription.php" class="btn btn-gold btn-lg">
                    <i class="fas fa-user-plus"></i> Rejoindre GLAM
                </a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <h3>500+</h3>
                <p>Produits de beauté</p>
            </div>
            <div class="stat-item">
                <h3>50+</h3>
                <p>Marques premium</p>
            </div>
            <div class="stat-item">
                <h3>10K+</h3>
                <p>Clientes satisfaites</p>
            </div>
        </div>
    </div>
</section>

<!-- CATÉGORIES -->
<section class="section" style="background: var(--rose-pale);">
    <div class="section-title">
        <h2>Explorez par Catégorie</h2>
        <div class="title-divider"></div>
        <p>Toute la beauté organisée pour vous</p>
    </div>
    <div class="container">
        <div class="categories-grid">
            <?php
            $icons = ['💋', '👁️', '✨', '🌿', '🖌️'];
            $i = 0;
            foreach ($categories as $cat): ?>
                <a href="pages/produits.php?categorie=<?= $cat['id'] ?>" class="cat-card">
                    <span class="cat-icon"><?= $icons[$i % count($icons)] ?></span>
                    <h4><?= htmlspecialchars($cat['nom']) ?></h4>
                    <span><?= htmlspecialchars(substr($cat['description'], 0, 40)) ?>...</span>
                </a>
            <?php $i++; endforeach; ?>
        </div>
    </div>
</section>

<!-- PRODUITS EN VEDETTE -->
<section class="section">
    <div class="section-title">
        <h2>Nos Produits Vedettes</h2>
        <div class="title-divider"></div>
        <p>Les coups de cœur de la saison</p>
    </div>
    <div class="container">
        <div class="products-grid">
            <?php foreach ($produits_vedette as $p): ?>
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="assets/images/placeholder_product.jpg" 
                             alt="<?= htmlspecialchars($p['nom']) ?>"
                             onerror="this.src='https://picsum.photos/seed/<?= $p['id'] ?>makeup/400/300'">
                        <span class="product-badge"><?= htmlspecialchars($p['categorie_nom'] ?? 'Nouveau') ?></span>
                    </div>
                    <div class="product-info">
                        <div class="product-brand"><?= htmlspecialchars($p['marque']) ?></div>
                        <h3 class="product-name"><?= htmlspecialchars($p['nom']) ?></h3>
                        <p class="product-desc"><?= htmlspecialchars($p['description']) ?></p>
                        <div class="product-footer">
                            <span class="product-price"><?= number_format($p['prix'], 2) ?> TND</span>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <form method="POST" action="pages/panier.php" style="display:inline">
                                    <input type="hidden" name="action" value="ajouter">
                                    <input type="hidden" name="id_produit" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Ajouter
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="pages/login.php" class="btn btn-outline btn-sm">Voir</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center; margin-top:3rem;">
            <a href="pages/produits.php" class="btn btn-dark btn-lg">
                <i class="fas fa-th-large"></i> Voir tous les produits
            </a>
        </div>
    </div>
</section>

<!-- BANNER PROMO -->
<div class="banner-strip">
    <div>
        <h3>🎁 Livraison gratuite dès 80 TND d'achat</h3>
        <p>Commandez maintenant et recevez vos produits en 48h</p>
    </div>
    <a href="pages/produits.php" class="btn btn-gold btn-lg">J'en profite !</a>
</div>

<!-- POURQUOI NOUS -->
<section class="section">
    <div class="section-title">
        <h2>Pourquoi choisir GLAM&Beauty ?</h2>
        <div class="title-divider"></div>
    </div>
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                <h4>Produits Authentiques</h4>
                <p>100% produits originaux provenant de marques certifiées</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-shipping-fast"></i></div>
                <h4>Livraison Rapide</h4>
                <p>Livraison en 24 à 48h partout en Tunisie</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-undo"></i></div>
                <h4>Retours Faciles</h4>
                <p>Retours gratuits sous 30 jours sans conditions</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h4>Support 7j/7</h4>
                <p>Notre équipe beauté vous accompagne à tout moment</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
