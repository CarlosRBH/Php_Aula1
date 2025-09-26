<?php

$nome_digitado = $_POST['nome'];
$email_digitado = $_POST['email'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado do Cadastro</title>
</head>
<body>
    <h1>Cadastro realizado!</h1>
    
    <p>Nome: **<?php echo $nome_digitado; ?>**</p>
    <p>E-mail: **<?php echo $email_digitado; ?>**</p>
    
    <p>Obrigado por se cadastrar.</p>
</body>
</html>