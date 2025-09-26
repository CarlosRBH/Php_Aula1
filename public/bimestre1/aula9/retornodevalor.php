function calcularMedia($n1, $n2, $n3) {
    return ($n1 + $n2 + $n3) / 3;
}

$mediaAluno = calcularMedia(9.0, 7.5, 8.0);
echo "A média do aluno é: " . $mediaAluno . "\n";