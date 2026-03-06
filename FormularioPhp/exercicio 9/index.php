<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Linguagens</title>
</head>
<body>

<h2>Escolha as linguagens que você conhece</h2>

<form method="POST">

<label>
<input type="checkbox" name="linguagens[]" value="HTML"> HTML
</label><br>

<label>
<input type="checkbox" name="linguagens[]" value="CSS"> CSS
</label><br>

<label>
<input type="checkbox" name="linguagens[]" value="JavaScript"> JavaScript
</label><br>

<label>
<input type="checkbox" name="linguagens[]" value="PHP"> PHP
</label><br>

<label>
<input type="checkbox" name="linguagens[]" value="Java"> Java
</label><br><br>

<button type="submit">Enviar</button>

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["linguagens"])) {

        $linguagens = $_POST["linguagens"];

        echo "<h3>Linguagens escolhidas:</h3>";

        foreach ($linguagens as $linguagem) {
            echo $linguagem . "<br>";
        }

    } else {
        echo "Nenhuma linguagem selecionada";
    }

}

?>

</body>
</html>