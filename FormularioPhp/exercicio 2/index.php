<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Formulário Nome e Idade</title>
</head>
<body>

<h2>Digite seus dados</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Digite seu nome"><br><br>
    <input type="number" name="idade" placeholder="Digite sua idade"><br><br>
    <button type="submit">Enviar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $idade = $_POST["idade"];

    echo "Nome: $nome <br>";
    echo "Idade: $idade anos <br>";

    if ($idade >= 18) {
        echo "Você é maior de idade";
    } else {
        echo "Você é menor de idade";
    }
}
?>

</body>
</html>