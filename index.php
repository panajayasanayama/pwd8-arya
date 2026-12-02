<?php
    require_once 'code.php';
    $K = new Kucing();
    $K->setNama("Mujair");
    $K->setUmur(2);
    
    $A = new Anjing();
    $A->setNama("Hideng");
    $A->setUmur(4);
    
    echo "<h3>Data Kucing</h3>";
    echo "Nama : " . $K->getNama() . "<br>";
    echo "Umur : " . $K->getUmur() . " Tahun<br>";
    echo "Jenis : Kucing<br>";
    echo "Suara : " . $K->getSuara() . "<br><br>";
    echo "==============================<br><br>";
    
    echo "<h3>Data Anjing</h3>";
    echo "Nama : " . $A->getNama() . "<br>";
    echo "Umur : " . $A->getUmur() . " Tahun<br>";
    echo "Jenis : Anjing<br>";
    echo "Suara : " . $A->getSuara() . "<br>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan</title>
</head>
<body>

</body>
</html>
