
<?php
$valor1=$_POST["numero1"];
echo "<br>";
$valor2=$_POST["numero2"];
echo "<br>";
echo "<h3>RESULTADO DE LA OPERACIÓN:</h3>";
echo "<br>";
echo "EL NUMERO INGRESADO ES:".$valor1;
echo "<br>";
echo "EL NUMERO INGRESADO ES:".$valor2;
echo "<br>";



 if ($valor1 > $valor2) {
                        echo "<p>EL NÚMERO MAYOR ES: " .($valor1) . "</p>";
                        echo "<p>EL NÚMERO MENOR ES: " .($valor2) . "</p>";
                    } elseif ($valor2 > $valor1) {
                        echo "<p>EL NÚMERO MAYOR ES: " .($valor2) . " </p>";
                        echo "<p>EL NÚMERO MENOR ES: " .($valor1) . "  </p>";
                    } else {
                        echo "<p>AMBOS NÚMEROS SON IGUALES: " .($valor1) . "</p>";
                    }

                    $suma = $valor1 + $valor2;
                    echo "LA SUMA ES: ".$suma;
                    if ($suma % 2 == 0) {
                        echo "<p>LA SUMA DE LOS VALORES INGRESADOS ES UN NÚMERO PAR.</p>";
                    } else {
                        echo "<p>LA SUMA DE LOS VALORES INGRESADOS ES UN NÚMERO IMPAR.</p>";
                    }
                
                    

?>

