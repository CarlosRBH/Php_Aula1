<?php
if (isset($_POST['numero']) && is_numeric($_POST['numero'])) {
    $numero = (int)$_POST['numero'];

    echo "<h3>Tabuada do $numero:</h3>";
    
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "$numero &times; $i = $resultado<br>";
    }
    echo "<br>";
}
?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
    <label for="numero">Digite um número para ver a tabuada (1 a 10):</label>
    <input type="number" id="numero" name="numero" required>
    <button type="submit">Gerar Tabuada</button>
</form>