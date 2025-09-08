<?php
$operators = ['+', '-', '*', '/'];
$hasil = "";

if (isset($_POST['hitung'])) {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op     = $_POST['operator'];

    if (in_array($op, $operators)) {
        $hasil = "Operator tersedia: $op";
    } else {
        $hasil = "Operator tidak tersedia!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Array PHP</title>
    <style>
        body { font-family: Arial; background: #eef; text-align: center; padding-top: 50px; }
        .container { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        .hasil { margin-top: 20px; font-weight: bold; color: darkblue; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Array Example</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka 1">
            <select name="operator">
                <?php foreach ($operators as $op) { echo "<option value='$op'>$op</option>"; } ?>
            </select>
            <input type="number" name="angka2" placeholder="Angka 2">
            <button type="submit" name="hitung">Cek Operator</button>
        </form>
        <?php if ($hasil !== "") echo "<div class='hasil'>$hasil</div>"; ?>
    </div>
</body>
</html>
