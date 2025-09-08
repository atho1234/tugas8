<?php
$hasil = "";
if (isset($_POST['cek'])) {
    $angka = $_POST['angka'];

    if ($angka > 0) {
        $hasil = "Bilangan positif";
    } else if ($angka < 0) {
        $hasil = "Bilangan negatif";
    } else {
        $hasil = "Bilangan nol";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>If Else PHP</title>
    <style>
        body { font-family: Arial; background: #ffe; text-align: center; padding-top: 50px; }
        .container { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        .hasil { margin-top: 20px; font-weight: bold; color: orange; }
    </style>
</head>
<body>
    <div class="container">
        <h2>If Else Example</h2>
        <form method="post">
            <input type="number" name="angka" placeholder="Masukkan angka">
            <button type="submit" name="cek">Cek</button>
        </form>
        <?php if ($hasil !== "") echo "<div class='hasil'>$hasil</div>"; ?>
    </div>
</body>
</html>
