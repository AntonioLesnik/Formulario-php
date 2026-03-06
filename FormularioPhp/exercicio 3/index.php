<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Soma de Dois Números</title>
</head>
<body>

<h2>Somar dois números</h2>

<form method="POST">
    <input type="number" name="num1" placeholder="Número 1"><br><br>
    <input type="number" name="num2" placeholder="Número 2"><br><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];

    $soma = $num1 + $num2;

    echo "Resultado da soma: $soma";
}
?>

</body>
</html>