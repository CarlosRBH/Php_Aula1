<form method="post">
  <label>Insira um número de 1 a 10:</label>
  <input name="n" type="number" min="1" max="10" required>
  <button>Ok</button>
</form>

<?php
if(isset($_POST['n'])){
  $n = (int)$_POST['n'];
  if($n < 1 || $n > 10){
    echo "Número inválido! Por favor, insira entre 1 e 10.";
  } else {
    for($i=1;$i<=10;$i++) 
      echo "$n x $i = ".($n*$i)."<br>";
  }
}
?>

