<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Escolha de Cidade</title>
</head>
<body>

<h2>Formulário</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Digite seu nome"><br><br>

    <select name="cidade">
        <option value="Sapucaia">Sapucaia</option>
        <option value="Esteio">Esteio</option>
        <option value="São Leopoldo">São Leopoldo</option>
        <option value="Porto Alegre">Porto Alegre</option>
    </select>

    <br><br>
    <button type="submit">Enviar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cidade = $_POST["cidade"];

    echo "$nome mora em $cidade";
}
?>

</body>
</html>