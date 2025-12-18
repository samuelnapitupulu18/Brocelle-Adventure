    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3 class="footer-logo">
                        <span class="logo-primary">BORCELLE</span> ADVENTURE
                    </h3>
                    <p class="footer-text">
                        Menyediakan peralatan outdoor berkualitas tinggi untuk petualangan Anda. 
                        Sewa peralatan camping, hiking, dan outdoor lainnya dengan mudah.
                    </p>
                </div>
                
                <div class="footer-col">
                    <h4 class="footer-title">Tautan Cepat</h4>
                    <ul class="footer-links">
                        <li><a href="/Brocelle/index.php">Beranda</a></li>
                        <li><a href="/Brocelle/index.php?category=Rekomendasi">Produk</a></li>
                        <li><a href="/Brocelle/syarat-ketentuan.php">Syarat & Ketentuan</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="/Brocelle/my-orders.php">Pesanan Saya</a></li>
                            <li><a href="/Brocelle/akun.php">Akun Saya</a></li>
                        <?php else: ?>
                            <li><a href="/Brocelle/login.php">Login</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4 class="footer-title">Kontak</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-phone"></i> +62 812-3456-7890</li>
                        <li><i class="fas fa-envelope"></i> info@borcelle.com</li>
                        <li><i class="fas fa-map-marker-alt"></i> Jl. Adventure No. 123, Yogyakarta</li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4 class="footer-title">Ikuti Kami</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Borcelle Adventure. All rights reserved. | Explore The Nature - 1991 -</p>
            </div>
        </div>
    </footer>
    
    <script src="/Brocelle/assets/js/main.js"></script>
</body>
</html>

