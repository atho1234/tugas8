<?php
$hasil = "";
if (isset($_POST['cekHari'])) {
    $hari = $_POST['hari'];

    switch ($hari) {
        case "1": $hasil = "Senin"; break;
        case "2": $hasil = "Selasa"; break;
        case "3": $hasil = "Rabu"; break;
        case "4": $hasil = "Kamis"; break;
        case "5": $hasil = "Jumat"; break;
        case "6": $hasil = "Sabtu"; break;
        case "7": $hasil = "Minggu"; break;
        default: $hasil = "Input salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Switch PHP</title>
    <style>
        body { font-family: Arial; background: #eef5ff; text-align: center; padding-top: 50px; }
        .container { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        .hasil { margin-top: 20px; font-weight: bold; color: blue; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Switch Example</h2>
        <form method="post">
            <input type="number" name="hari" placeholder="Masukkan angka 1-7">
            <button type="submit" name="cekHari">Cek Hari</button>
        </form>
        <?php if ($hasil !== "") echo "<div class='hasil'>$hasil</div>"; ?>
    </div>
</body>
</html>
