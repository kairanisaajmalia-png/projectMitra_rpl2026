<!-- =====================================
             DAFTAR MEREK
        ====================================== -->

        <h2 class="judul-section">
            Pilih Merek Produk
        </h2>

        <div class="grid-merek" id="daftarMerek">

            <?php if ($queryMerek && mysqli_num_rows($queryMerek) > 0) { ?>

                <?php while ($merek = mysqli_fetch_assoc($queryMerek)) { ?>

                    <?php

                    $namaMerek = strtolower(trim($merek['nama_merek']));

                    $namaFile = str_replace(' ', '-', $namaMerek);

                    if ($namaMerek == 'michelin') {
                        $ekstensi = 'jpg';
                    } else {
                        $ekstensi = 'png';
                    }

                    $logoMerek = "assets/merekLogo/" . $namaFile . "." . $ekstensi;

                    // logo hasil upload ('' artinya logo sudah dihapus)
                    if ($merek['logo'] !== null) {
                        $logoMerek = $merek['logo'] != '' ? 'assets/' . $merek['logo'] : '';
                    }

                    ?>

                    <a
                        href="katalog.php?id_merek=<?php echo $merek['id_merek']; ?>&kategori=<?php echo urlencode($idKategori); ?>&cari=<?php echo urlencode($cariMerek); ?>"
                        class="card-merek"
                        data-nama="<?php echo htmlspecialchars(strtolower($merek['nama_merek'])); ?>"
                    >

                        <?php if ($logoMerek != '') { ?>
                            <img
                            src="<?php echo htmlspecialchars($logoMerek); ?>"
                            alt="Logo <?php echo htmlspecialchars($merek['nama_merek']); ?>"
                            class="logo-merek"
                        >
                        <?php } ?>

                        <h3>
                            <?php echo htmlspecialchars($merek['nama_merek']); ?>
                        </h3>

                        <span class="link-produk">
                            Lihat Produk
                        </span>

                    </a>

                <?php } ?>

            <?php } ?>

        </div>

        <p
            id="merekTidakAda"
            class="pesan-kosong"
            style="display: none;"
        >
            Merek tidak ditemukan.
        </p>