<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Escolha de Sexo</title>
</head>
<body>

<h2>Formulário</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Digite seu nome"><br><br>

    <label>
        <input type="radio" name="sexo" value="Masculino"> Masculino
    </label><br>

    <label>
        <input type="radio" name="sexo" value="Feminino"> Feminino
    </label><br>

    <label>
        <input type="radio" name="sexo" value="Outro"> Outro
    </label><br><br>

    <button type="submit">Enviar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $sexo = $_POST["sexo"];

    echo "Nome: $nome <br>";
    echo "Sexo selecionado: $sexo";
}
?>

</body>
</html>