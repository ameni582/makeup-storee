    <!-- FIN PAGE WRAPPER -->
    </div>

    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <h3>GLAM<span>&</span>Beauty</h3>
                <p>Votre destination beauté en ligne. Des produits sélectionnés avec soin pour sublimer votre beauté naturelle.</p>
                <div style="margin-top:1.5rem; display:flex; gap:1rem;">
                    <a href="#" style="color:var(--gold);font-size:1.2rem;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color:var(--gold);font-size:1.2rem;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="color:var(--gold);font-size:1.2rem;"><i class="fab fa-tiktok"></i></a>
                    <a href="#" style="color:var(--gold);font-size:1.2rem;"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="../index.php">Accueil</a></li>
                    <li><a href="../pages/produits.php">Produits</a></li>
                    <li><a href="../pages/inscription.php">Inscription</a></li>
                    <li><a href="../pages/login.php">Connexion</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Catégories</h4>
                <ul>
                    <li><a href="../pages/produits.php?categorie=1">Lèvres</a></li>
                    <li><a href="../pages/produits.php?categorie=2">Yeux</a></li>
                    <li><a href="../pages/produits.php?categorie=3">Teint</a></li>
                    <li><a href="../pages/produits.php?categorie=4">Soins</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><i class="fas fa-envelope" style="color:var(--gold);margin-right:.5rem"></i> contact@glambeauty.tn</li>
                    <li><i class="fas fa-phone" style="color:var(--gold);margin-right:.5rem"></i> +216 70 000 000</li>
                    <li><i class="fas fa-map-marker-alt" style="color:var(--gold);margin-right:.5rem"></i> Tunis, Tunisie</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> GLAM&Beauty. Tous droits réservés. — Fait avec <i class="fas fa-heart" style="color:var(--rose-deep)"></i> à Tunis</p>
        </div>
    </footer>

    <script src="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2) ?>assets/js/main.js"></script>
</body>
</html>
