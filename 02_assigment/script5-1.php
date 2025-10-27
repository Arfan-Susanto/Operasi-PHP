<html>
    <head>
        <title>Menghitung Komisi Salesmen</title>
    </head>
    <body>
        <h1>Menghitung Komisi Salesmen</h1>
        <?php
        /*
        Script ini akan menghitung komisi salesmen berdasarkan nilai penjualan
        yang dicapainya yaitu sebesar Rp 1.500.000,-
        Ketentuan komisinya adalah 5% dari nilai penjualan yang dicapai.
        */
        $nilaiJual = 1500000; // Nilai penjualan yang didapat salesmen
        $komisi = 0.05 * $nilaiJual; // Menghitung komisi yaitu 5% dari nilai penjualan
        echo "<p>Nilai penjualan salesmen : Rp. ".$nilaiJual."</p>";
        echo "<p>Komisi yang didapat salesmen adalah Rp.".$komisi."</p>";
        // Menampilkan yang didapat perhitungan komisi
        ?>
    </body>
</html>