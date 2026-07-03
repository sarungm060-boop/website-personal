<?php
include __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($conn, "
SELECT * FROM kontak
LIMIT 1
");

$kontak = mysqli_fetch_assoc($query);
?>

<section class="footer" id="footer">

    <div class="footer-container">

        <!-- KOLOM 1 -->
        <div class="footer-col" data-aos="fade-up">

            <div class="footer-logo">

                <img src="/sekolahku/assets/images/<?= $kontak['logo']; ?>" alt="<?= $kontak['nama_sekolah']; ?>">

                <h2>
                    <?= $kontak['nama_sekolah']; ?>
                </h2>

            </div>

            <p class="footer-desc">
                <?= $kontak['tagline']; ?>
            </p>

            <!-- SOCIAL MEDIA -->
            <div class="social-media">

                <?php if (!empty($kontak['facebook'])): ?>
                    <a href="<?= $kontak['facebook']; ?>" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($kontak['instagram'])): ?>
                    <a href="<?= $kontak['instagram']; ?>" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($kontak['tiktok'])): ?>
                    <a href="<?= $kontak['tiktok']; ?>" target="_blank">
                        <i class="fab fa-tiktok"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($kontak['youtube'])): ?>
                    <a href="<?= $kontak['youtube']; ?>" target="_blank">
                        <i class="fab fa-youtube"></i>
                    </a>
                <?php endif; ?>

            </div>

        </div>

        <!-- KOLOM 2 -->
        <div class="footer-col" data-aos="fade-up" data-aos-delay="200">

            <h3>Menu Cepat</h3>

            <ul class="footer-menu">

                <li>
                    <a href="/sekolahku/index.php">
                        <i class="fa-solid fa-house"></i>
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="/sekolahku/profil.php">
                        <i class="fa-solid fa-school"></i>
                        Profil Sekolah
                    </a>
                </li>

                <li>
                    <a href="/sekolahku/berita.php">
                        <i class="fa-solid fa-newspaper"></i>
                        Berita & Artikel
                    </a>
                </li>

                <li>
                    <a href="/sekolahku/ppdb.php">
                        <i class="fa-solid fa-download"></i>
                        PPDB Online
                    </a>
                </li>

            </ul>

        </div>

        <!-- KOLOM 3 -->
        <div class="footer-col" data-aos="fade-up" data-aos-delay="400">

            <h3>Kontak Kami</h3>

            <div class="footer-contact">

                <?php if (!empty($kontak['alamat_footer'])): ?>
                    <div class="contact-item">

                        <i class="fa-solid fa-location-dot"></i>

                        <div>
                            <?= nl2br($kontak['alamat_footer']); ?>
                        </div>

                    </div>
                <?php endif; ?>

                <?php if (!empty($kontak['email'])): ?>
                    <div class="contact-item">

                        <i class="fa-solid fa-envelope"></i>

                        <div>
                            <a href="mailto:<?= $kontak['email']; ?>">
                                <?= $kontak['email']; ?>
                            </a>
                        </div>

                    </div>
                <?php endif; ?>

                <?php if (!empty($kontak['telepon'])): ?>
                    <div class="contact-item">

                        <i class="fa-solid fa-phone"></i>

                        <div>
                            <a href="tel:<?= $kontak['telepon']; ?>">
                                <?= $kontak['telepon']; ?>
                            </a>
                        </div>

                    </div>
                <?php endif; ?>

            </div>

        </div>


        <!-- KOLOM 4 -->
        <div class="footer-col" data-aos="fade-up" data-aos-delay="600">

            <h3>Newsletter</h3>

            <p class="newsletter-text">
                Dapatkan update terbaru langsung
                ke email Anda
            </p>

            <form class="newsletter-form">

                <input type="email" placeholder="Alamat email Anda">

                <button type="submit">
                    Subscribe
                </button>

            </form>

        </div>


        <div class="admin-login">
            <a href="/sekolahku/auth/login.php">
                <i class="fa-solid fa-user-shield"></i>
                Login Admin
            </a>
        </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="copyright">
        © 2026 SD Negeri Kedungrejo —
        Dibuat dengan ❤️
    </div>

</section>