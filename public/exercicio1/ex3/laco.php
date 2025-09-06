<?php
echo "<h2 style='color:blue'>Exercício 1</h2>";

$i = 1;
while ($i <= 50) {
    if ($i % 5 == 0) {
        echo "<p style='color:green'>$i</p>";
    }
    $i++;
}

$produtos = [
    "Arroz" => 20,
    "Feijao" => 10,
    "Macarrao" => 8,
    "Oleo" => 12,
    "Acucar" => 15
];

echo "<h2 style='color:blue'>Exercício 2</h2>";
$total = 0;
foreach ($produtos as $nome => $preco) {
    echo "<p style='color:purple'>Produto: $nome | Preço: R$ $preco</p>";
    $total += $preco;
}
echo "<p style='color:red'>Total: R$ $total</p>";
?>
