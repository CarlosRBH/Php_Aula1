<?php
    $filme = "";
    $genero = "";
    $mensagem = "";
    $cor = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $filme = $_POST["filme"];
        $genero = $_POST["genero"];

        if ($genero == "terror") {
            $cor = "red";
            $mensagem = "Esse filme é de terror, cuidado!";
        } elseif ($genero == "comedia") {
            $cor = "green";
            $mensagem = "Esse filme é de comédia, boas risadas!";
        } else {
            $cor = "black";
            $mensagem = "Filme cadastrado com sucesso!";
        }
    }

    $imagem = "filme.png";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Filmes</title>
</head>
<body>

    <img src="<?php echo $imagem; ?>" alt="Imagem de filme" width="150">

    <header>
        <h1>Catálogo de Filmes</h1>
    </header>

    <form method="POST" action="">
        <label>Nome do filme:</label><br>
        <input type="text" name="filme" required><br><br>

        <label>Gênero:</label><br>
        <input type="text" name="genero" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <?php if (!empty($filme)) { ?>
        <p style="color:<?php echo $cor; ?>">
            Filme: <?php echo $filme; ?> <br>
            Gênero: <?php echo $genero; ?> <br>
            <?php echo $mensagem; ?>
        </p>
    <?php } ?>

    <footer>
        <p>Desenvolvido em PHP – <?php echo date("Y"); ?></p>
    </footer>

</body>
</html>
