<?php
$imagem = "foto.jpg"; 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exibição de Imagem</title>
</head>
<body>
    <h1>Imagem Carregada com PHP</h1>
    <img src="<?php echo $imagem; ?>" alt="Foto de Exemplo" width="300">

    <p>A imagem exibida foi: **<?php echo $imagem; ?>**</p>
</body>
</html>