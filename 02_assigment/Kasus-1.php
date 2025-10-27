<html>
<head>
    <title>Menghitung saldo awal dari awal bulan sampai 11 bulan</title>
</head>
    <body>
        <h1>Menghitung saldo awal dari awal bulan sampai 11 bulan</h1>
        <?php
        $saldoAwal = 1000000; // saldo awal Rp 1.000.000
        $bunga = 0.0025;      // bunga 0,25% per bulan
        $bulan = 11;          // selama 11 bulan

        // Karena bunga akan dihitung dari saldo awal setiap bulan sampai 11 bulan selesai:
        $saldoAkhir = $saldoAwal + ($saldoAwal * $bunga * $bulan);
        // Menampilkan saldo akhir selama 11 bulan
        echo "Saldo akhir setelah " . $bulan . " bulan adalah : Rp. " . $saldoAkhir . " ,-";
        ?>
    </body>
</html>
