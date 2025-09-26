<?php

$produtos = [
    "Arroz"     => 20,
    "Feijão"    => 16,
    "Macarrão"  => 5,
    "Leite"     => 8,
    "Pão"       => 6
];

$total_compra = 0;

foreach ($produtos as $produto => $preco) {
    
    echo "Produto: $produto Preço: $preco <br>";
      
    $total_compra += $preco;
}

echo "<hr>";
echo "Valor total da compra: $total_compra";

?>