<?php
echo "<h3>Números Pares de 1 a 20:</h3>";

$contador = 1;

while ($contador <= 20) {
    if ($contador % 2 == 0) {
        echo "$contador<br>";
    }
    $contador++;
}
?>