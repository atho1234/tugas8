<?php
function hitung($a, $b, $op) {
    switch ($op) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/': return ($b != 0) ? $a / $b : "Error: Bagi 0";
        default: return "Operator tidak valid";
    }
}

$hasil = "";
if (isset($_POST['hitung'])) {
    $hasil = hitung($_POST['angka1'], $_POST['angka2'], $_POST['operator']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Function PHP</title>
    <style>
        body { font-family: Arial; background: #efe; text-align: center; padding-top: 50px; }
        .container { background: white; padding: 20px; border-radius: 10px; display: inline-block; }
        .hasil { margin-top: 20px; font-weight: bold; color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Function Example</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka 1">
            <select name="operator">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
            <input type="number" name="angka2" placeholder="Angka 2">
            <button type="submit" name="hitung">Hitung</button>
        </form>
        <?php if ($hasil !== "") echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
    </div>
</body>
</html>
