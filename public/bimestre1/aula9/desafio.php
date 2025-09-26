function calcularMedia($n1, $n2, $n3) {
    return ($n1 + $n2 + $n3) / 3;
}

function verificarSituacao($media) {
    return $media >= 7 ? "Aprovado" : "Reprovado";
}

$n1_aluno1 = 8;
$n2_aluno1 = 6;
$n3_aluno1 = 7;

$media_aluno1 = calcularMedia($n1_aluno1, $n2_aluno1, $n3_aluno1);
$situacao_aluno1 = verificarSituacao($media_aluno1);

echo "--- Aluno 1 ---\n";
echo "Notas: $n1_aluno1, $n2_aluno1, $n3_aluno1\n";
echo "Média: " . number_format($media_aluno1, 2) . "\n";
echo "Situação: $situacao_aluno1\n"; 

echo "\n";
$n1_aluno2 = 5.5;
$n2_aluno2 = 6.0;
$n3_aluno2 = 6.5;

$media_aluno2 = calcularMedia($n1_aluno2, $n2_aluno2, $n3_aluno2);
$situacao_aluno2 = verificarSituacao($media_aluno2);

echo "--- Aluno 2 ---\n";
echo "Notas: $n1_aluno2, $n2_aluno2, $n3_aluno2\n";
echo "Média: " . number_format($media_aluno2, 2) . "\n";
echo "Situação: $situacao_aluno2\n";