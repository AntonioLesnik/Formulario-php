<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Simples</title>
</head>
<body>

<h2>Calculadora</h2>

<form method="POST">
    <input type="number" name="num1" placeholder="Número 1" required><br><br>
    <input type="number" name="num2" placeholder="Número 2" required><br><br>

    <select name="operacao">
        <option value="somar">Somar</option>
        <option value="subtrair">Subtrair</option>
        <option value="multiplicar">Multiplicar</option>
        <option value="dividir">Dividir</option>
    </select>

    <br><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $operacao = $_POST["operacao"];

    if ($operacao == "somar") {
        $resultado = $num1 + $num2;
    } elseif ($operacao == "subtrair") {
        $resultado = $num1 - $num2;
    } elseif ($operacao == "multiplicar") {
        $resultado = $num1 * $num2;
    } elseif ($operacao == "dividir") {
        $resultado = $num2 != 0 ? $num1 / $num2 : "Erro: divisão por zero";
    }

    echo "<p>Resultado: $resultado</p>";
}
?>

</body>
</html>