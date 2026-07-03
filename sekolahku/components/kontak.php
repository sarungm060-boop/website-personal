<?php
include __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($conn, "
SELECT * FROM kontak
LIMIT 1
");

$kontak = mysqli_fetch_assoc($query);
?>

<section class="kontak-section">

    <div class="kontak-container" data-aos="fade-up">

        <!-- CARD KIRI -->
        <div class="kontak-card">

            <h2>Informasi Kontak</h2>

            <!-- ALAMAT -->
            <div class="kontak-item">

                <div class="icon">📍</div>

                <div>
                    <h4>Alamat</h4>

                    <p>
                        <?= nl2br($kontak['alamat_kontak']); ?>
                    </p>
                </div>

            </div>

            <!-- TELEPON -->
            <div class="kontak-item">

                <div class="icon">📞</div>

                <div>

                    <h4>Telepon</h4>

                    <p>
                        <a href="tel:<?= $kontak['telepon']; ?>">
                            <?= $kontak['telepon']; ?>
                        </a>
                    </p>

                </div>

            </div>

            <!-- EMAIL -->
            <div class="kontak-item">

                <div class="icon">✉️</div>

                <div>

                    <h4>Email</h4>

                    <p>
                        <a href="mailto:<?= $kontak['email']; ?>">
                            <?= $kontak['email']; ?>
                        </a>
                    </p>

                </div>

            </div>

            <!-- BUTTON MAPS -->
            <a href="<?= $kontak['maps']; ?>" target="_blank" class="maps-btn">

                Lihat di Google Maps

            </a>

        </div>

        <!-- MAPS -->
        <div class="maps-box">

            <?= $kontak['maps_embed']; ?>

        </div>

    </div>

</section>