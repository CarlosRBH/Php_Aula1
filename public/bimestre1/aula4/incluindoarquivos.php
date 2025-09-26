<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estrutura de Site com Include</title>
    <style>
        header, footer { background-color: #eee; padding: 10px; text-align: center; }
    </style>
</head>
<body>
    <header>
        <h1>Meu Super Site PHP</h1>
    </header>
    <main style="padding: 20px;">

    </main>
    <footer>
        <p>Desenvolvido em **<?php echo date("Y"); ?>**</p>
    </footer>
</body>
</html>

<?php
include 'cabecalho.php';
?>

<p>Conteúdo principal da página.</p>
<p>Aqui está o corpo da página, entre o cabeçalho e o rodapé.</p>

<?php
include 'rodape.php';
?>