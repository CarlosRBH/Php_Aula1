<?php
$nota = 8.5; 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Situação do Aluno</title>
</head>
<body>
    <h1>Situação do Aluno</h1>
    <p>Nota do Aluno: **<?php echo $nota; ?>**</p>

    <?php
    if ($nota >= 7) {
        echo "<p style='color: green; font-weight: bold;'>Aluno aprovado </p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>Aluno reprovado </p>";
    }
    ?>
</body>
</html>