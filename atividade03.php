<?php

$valores =array();
$valores[0] = 1.0;
$valores[1] = 11.0;
$valores[2] = 10.0;
$valores[3] = 4.0;
$valores[4] = 9.0;

$maior = $valores[0];

for ($i = 1; $i < count($valores); $i++) {
    if ($valores[$i] > $maior) {
        $maior = $valores[$i];
    }
}

echo "O maior valor eh: " . $maior;


?>