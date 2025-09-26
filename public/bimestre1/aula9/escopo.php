<?php

$curso = "PHP"; 

function mostrarCurso_erro() {
    echo "Tentativa sem 'global': ";
    if (isset($curso)) {
        echo $curso . "\n";
    } else {
        echo "Erro: Variável \$curso não pode ser acessada (Escopo Local).\n";
    }
}
function mostrarCurso_sucesso() {
    global $curso; 
    echo "Acesso com 'global': " . $curso . "\n"; 
}

echo "Variável global definida: \$curso = 'PHP'\n\n";

mostrarCurso_erro();
mostrarCurso_sucesso();

?>