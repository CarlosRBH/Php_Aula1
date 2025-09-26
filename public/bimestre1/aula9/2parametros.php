<?php
function soma_exibir($a, $b) {
    echo "A soma (exibida) é: " . ($a + $b) . "\n";
}

function soma_retornar($a, $b) {

    return $a + $b; 
}

soma_exibir(10, 5);

$resultado = soma_retornar(20, 4);
echo "A soma (retornada) é: " . $resultado . "\n";

?>