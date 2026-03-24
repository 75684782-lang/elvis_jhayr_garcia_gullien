<?php
// Definimos el número para calcular su factorial
$numero = 5;
$factorial = 1;

// Bucle para calcular el factorial
for ($i = 1; $i <= $numero; $i++) {
    $factorial *= $i;
}

// Mostramos el resultado
echo "<h1>Cálculo de Factorial</h1>";
echo "El factorial de $numero es: <strong>$factorial</strong>";
?>