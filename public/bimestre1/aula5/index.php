<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Filmes</title>
</head>
<body>

    <?php include 'cabecalho.php'; ?>

    <h2>Cadastro Simples de Filme</h2>
    
    <?php
        $imagem = "filme.png"; 
    ?>
    <img src="<?php echo $imagem; ?>" alt="Imagem de um filme" width="100">

    <form action="" method="POST">
        <div>
            <label for="nome">Nome do filme:</label>
            <input type="text" id="nome" name="nome_filme" required>
        </div>
        <br>
        <div>
            <label for="genero">Gênero (ex: ação, comédia, drama...):</label>
            <input type="text" id="genero" name="genero_filme" required>
        </div>
        <br>
        <button type="submit">Enviar</button>
    </form>

    <hr>
    
    <?php
        if (isset($_POST['nome_filme'])) {
            
            // Salva os valores do formulário em variáveis PHP
            $filme = $_POST['nome_filme'];
            $genero = $_POST['genero_filme'];
            
            echo "<p>Filme cadastrado: <strong>$filme</strong> ($genero)</p>";       
          
            if (strtolower($genero) == 'terror') {
                echo '<p style="color: red;">Atenção! Filme de Terror cadastrado.</p>';
            } 
          
            elseif (strtolower($genero) == 'comédia') {
                echo '<p style="color: green;">Esse filme promete boas risadas!</p>';
            }
        }
    ?>

    <?php include 'rodape.php'; ?>

</body>
</html>