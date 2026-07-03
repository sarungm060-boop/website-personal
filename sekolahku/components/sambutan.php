<?php
include __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($conn, "
    SELECT * FROM sambutan
    WHERE id = 1
");

$data = mysqli_fetch_assoc($query);
?>

<section class="sambutan">

    <!-- TITLE -->
    <div class="sambutan-title">
        <h2 data-aos="fade-up">Sambutan Kepala Sekolah</h2>
    </div>

    <!-- CARD -->
    <div class="sambutan-card" data-aos="fade-up">

        <!-- FOTO -->
        <div class="kepsek-img">

            <img src="/sekolahku/assets/images/<?= $data['foto_kepsek']; ?>" alt="<?= $data['nama_kepsek']; ?>">

        </div>

        <!-- ISI -->
        <div class="sambutan-content" data-aos="fade-up" data-aos-delay="400">

            <p>
                <?= nl2br($data['sambutan']); ?>
            </p>

            <h3>
                <?= $data['nama_kepsek']; ?>
            </h3>

            <span>Kepala Sekolah</span>

        </div>

        <!-- QUOTE -->
        <div class="quote-icon">❞</div>

    </div>

</section>