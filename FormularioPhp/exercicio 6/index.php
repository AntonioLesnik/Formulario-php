<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>

<h2>Formulário de Cadastro</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Digite seu nome"><br><br>
    <input type="email" name="email" placeholder="Digite seu email"><br><br>
    <input type="number" name="idade" placeholder="Digite sua idade"><br><br>
    <button type="submit">Cadastrar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $idade = $_POST["idade"];

    if (empty($nome) || empty($email) || empty($idade)) {
        echo "Preencha todos os campos";
    } else {
        echo "<h3>Cadastro realizado com sucesso!</h3>";
        echo "Nome: $nome <br>";
        echo "Email: $email <br>";
        echo "Idade: $idade";
    }
}
?>

</body>
</html>