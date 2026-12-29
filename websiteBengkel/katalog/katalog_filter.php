<!-- =====================================
         FILTER KATALOG
    ====================================== -->

    <?php if ($idMerekDipilih == '') { ?>

        <form method="GET" class="filter-katalog" id="formFilter">

            <!-- PENCARIAN MEREK -->

            <input
                type="text"
                name="cari"
                id="cariMerek"
                placeholder="Cari merek produk..."
                value="<?php echo htmlspecialchars($cariMerek); ?>"
            >

            <!-- DROPDOWN KATEGORI -->

            <select name="kategori" id="filterKategori">

                <option value="">Semua Kategori</option>

                <?php while ($kategori = mysqli_fetch_assoc($queryKategori)) { ?>

                    <option
                        value="<?php echo $kategori['id_kategori']; ?>"
                        <?php
                        echo ($idKategori == $kategori['id_kategori'])
                            ? 'selected'
                            : '';
                        ?>
                    >
                        <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                    </option>

                <?php } ?>

            </select>

            <button type="submit">
                Cari
            </button>

        </form>

    <?php } else { ?>

        <!-- =====================================
             PENCARIAN DAN PENGURUTAN DETAIL PRODUK
        ====================================== -->

        <form method="GET" class="filter-detail-produk">

            <input
                type="hidden"
                name="id_merek"
                value="<?php echo htmlspecialchars($idMerekDipilih); ?>"
            >

            <input
                type="hidden"
                name="kategori"
                value="<?php echo htmlspecialchars($idKategori); ?>"
            >

            <input
                type="hidden"
                name="cari"
                value="<?php echo htmlspecialchars($cariMerek); ?>"
            >

            <!-- PENCARIAN PRODUK 70% -->

            <input
                type="text"
                name="cari_produk"
                id="cariProduk"
                class="input-cari-produk"
                placeholder="Cari nama produk..."
                value="<?php echo htmlspecialchars($cariProduk); ?>"
            >

            <!-- PENGURUTAN 30% -->

            <select
                name="urut"
                id="urutProduk"
                class="select-urut-produk"
                onchange="this.form.submit()"
            >

                <?php foreach ($daftarUrutan as $nilai => $label) { ?>

                    <option
                        value="<?php echo $nilai; ?>"
                        <?php echo ($urut == $nilai) ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars($label); ?>
                    </option>

                <?php } ?>

            </select>

        </form>

    <?php } ?>