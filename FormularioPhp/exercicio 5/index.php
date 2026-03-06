<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Número</title>
</head>
<body>

<h2>Verificar se o número é Par ou Ímpar</h2>

<form method="POST">
    <input type="number" name="numero" placeholder="Digite um número" required>
    <button type="submit">Verificar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = $_POST["numero"];

    if ($numero % 2 == 0) {
        echo "O número é Par";
    } else {
        echo "O número é Ímpar";
    }
}
?>

</body>
</html>