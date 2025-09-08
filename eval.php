<?php
$hasil = "";
if (isset($_POST['hitung'])) {
    $exp = $_POST['ekspresi'];
    eval("\$hasil = $exp;");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Eval PHP</title>
    <style>
        body { font-family: Arial; background: #fef; text-align: center; padding-top: 50px; }
        .container { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        .hasil { margin-top: 20px; font-weight: bold; color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Eval Example</h2>
        <form method="post">
            <input type="text" name="ekspresi" placeholder="Contoh: 2+3*4">
            <button type="submit" name="hitung">Hitung</button>
        </form>
        <?php if ($hasil !== "") echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
    </div>
</body>
</html>
