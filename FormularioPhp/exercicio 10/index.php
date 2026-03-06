<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro Completo</title>
</head>
<body>

<h2>Formulário de Cadastro</h2>

<form method="POST">

<input type="text" name="nome" placeholder="Nome"><br><br>

<input type="email" name="email" placeholder="Email"><br><br>

<input type="password" name="senha" placeholder="Senha"><br><br>

<input type="number" name="idade" placeholder="Idade"><br><br>

Sexo:<br>
<label><input type="radio" name="sexo" value="Masculino"> Masculino</label><br>
<label><input type="radio" name="sexo" value="Feminino"> Feminino</label><br>
<label><input type="radio" name="sexo" value="Outro"> Outro</label><br><br>

Cidade:<br>
<select name="cidade">
<option value="">Selecione</option>
<option value="Sapucaia">Sapucaia</option>
<option value="Esteio">Esteio</option>
<option value="São Leopoldo">São Leopoldo</option>
<option value="Porto Alegre">Porto Alegre</option>
</select>

<br><br>

Linguagens favoritas:<br>

<label><input type="checkbox" name="linguagens[]" value="HTML"> HTML</label><br>
<label><input type="checkbox" name="linguagens[]" value="CSS"> CSS</label><br>
<label><input type="checkbox" name="linguagens[]" value="JavaScript"> JavaScript</label><br>
<label><input type="checkbox" name="linguagens[]" value="PHP"> PHP</label><br>
<label><input type="checkbox" name="linguagens[]" value="Java"> Java</label><br><br>

<button type="submit">Cadastrar</button>

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$nome = htmlspecialchars($_POST["nome"] ?? '');
$email = htmlspecialchars($_POST["email"] ?? '');
$senha = htmlspecialchars($_POST["senha"] ?? '');
$idade = htmlspecialchars($_POST["idade"] ?? '');
$cidade = htmlspecialchars($_POST["cidade"] ?? '');
$sexo = htmlspecialchars($_POST["sexo"] ?? '');

if(empty($nome) || empty($email) || empty($senha) || empty($idade) || empty($sexo) || empty($cidade)){

echo "Preencha todos os campos obrigatórios.";

}else{

echo "<h3>Cadastro realizado com sucesso</h3>";

echo "Nome: $nome <br>";
echo "Email: $email <br>";
echo "Idade: $idade <br>";
echo "Sexo: $sexo <br>";
echo "Cidade: $cidade <br>";

echo "<br><b>Linguagens favoritas:</b><br>";

if(isset($_POST["linguagens"])){

foreach($_POST["linguagens"] as $linguagem){

echo htmlspecialchars($linguagem) . "<br>";

}

}else{

echo "Nenhuma linguagem selecionada";

}

}

}

?>

</body>
</html>