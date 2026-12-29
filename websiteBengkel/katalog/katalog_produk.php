<!-- =====================================
             DETAIL PRODUK MEREK
        ====================================== -->

        <a
            href="katalog.php?kategori=<?php echo urlencode($idKategori); ?>&cari=<?php echo urlencode($cariMerek); ?>"
            class="btn-kembali-produk"
        >
            Kembali
        </a>


        <h2 class="judul-section">
            Daftar Produk
        </h2>


        <!-- =====================================
             KARTU PRODUK
        ====================================== -->

        <div class="grid-produk">

            <?php if ($queryProduk && mysqli_num_rows($queryProduk) > 0) { ?>

                <?php while ($produk = mysqli_fetch_assoc($queryProduk)) { ?>

                    <div class="card-produk">

                        <!-- FOTO PRODUK -->

                        <div class="foto-produk">

                            <?php if (!empty($produk['gambar'])) { ?>

                                <img
                                    src="assets/<?php echo htmlspecialchars($produk['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                                >

                            <?php } else { ?>

                                <div class="tanpa-gambar">
                                    Foto Produk
                                </div>

                            <?php } ?>

                        </div>


                        <!-- DETAIL PRODUK -->

                        <div class="detail-produk">

                            <h3>
                                <?php echo htmlspecialchars($produk['nama_produk']); ?>
                            </h3>

                            <p class="kategori">
                                <?php echo htmlspecialchars($produk['nama_kategori']); ?>
                            </p>


                            <!-- HARGA DAN TOMBOL PLUS -->

                            <div class="baris-harga">

                                <p class="harga">
                                    Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                                </p>

                                <button
                                    type="button"
                                    class="btn-tambah"
                                    data-id="<?php echo $produk['id_barang']; ?>"
                                    data-stok="<?php echo $produk['stok']; ?>"
                                    title="Tambah ke keranjang"
                                    <?php echo ((int) $produk['stok'] <= 0) ? 'disabled' : ''; ?>
                                >
                                    <span class="ikon-plus"></span>
                                </button>

                            </div>


                            <p class="stok">
                                Stok:
                                <?php echo htmlspecialchars($produk['stok']); ?>
                            </p>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="pesan-kosong">
                    <?php
                    echo ($cariProduk != '')
                        ? 'Produk tidak ditemukan.'
                        : 'Belum ada produk untuk merek ini.';
                    ?>
                </p>

            <?php } ?>

        </div>