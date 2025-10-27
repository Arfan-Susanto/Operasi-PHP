<html>
<head>
    <title>Uang Pecahan</title>
</head>
    <body>
        <h1>Uang Pecahan</h1>
        <?php
        $jumlahUang = 1575250; // total uang

        // pecahan Rp 100.000
        $a = ($jumlahUang - ($jumlahUang % 100000)) / 100000;
        $sisa = $jumlahUang % 100000;

        // pecahan Rp 50.000
        $b = ($sisa - ($sisa % 50000)) / 50000;
        $sisa = $sisa % 50000;

        // pecahan Rp 20.000
        $c = ($sisa - ($sisa % 20000)) / 20000;
        $sisa = $sisa % 20000;

        // pecahan Rp 5.000
        $d = ($sisa - ($sisa % 5000)) / 5000;
        $sisa = $sisa % 5000;

        // pecahan Rp 100
        $e = ($sisa - ($sisa % 100)) / 100;
        $sisa = $sisa % 100;

        // pecahan Rp 50
        $f = ($sisa - ($sisa % 50)) / 50;

        // tampilkan hasil
        echo "Jumlah Rp. 100.000 : $a <br />";
        echo "Jumlah Rp. 50.000  : $b <br />";
        echo "Jumlah Rp. 20.000  : $c <br />";
        echo "Jumlah Rp. 5.000   : $d <br />";
        echo "Jumlah Rp. 100     : $e <br />";
        echo "Jumlah Rp. 50      : $f <br />";
        ?>
    </body>
</html>