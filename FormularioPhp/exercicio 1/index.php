<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Primeiro Formulário</title>
</head>
<body>

<h2>Digite seu nome</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Digite seu nome">
    <button type="submit">Enviar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    echo "<p>Olá, $nome!</p>";
}
?>

</body>
</html>