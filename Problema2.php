<?php
$valor1=$_POST["numero1"];
echo "<br>";
$valor2=$_POST["numero2"];
echo "<br>";
$valor3=$_POST["numero3"];
echo "<br>";
echo "<h3>RESULTADO DE LA OPERACIÓN:</h3>";
echo "<br>";
echo "EL NUMERO INGRESADO ES:".$valor1;
echo "<br>";
echo "EL NUMERO INGRESADO ES:".$valor2;
echo "<br>";
echo "EL NUMERO INGRESADO ES:".$valor3;
echo "<br>";

$resultado = $valor1 + $valor2 + $valor3;
 if ($resultado >= 0 && $resultado <= 59) {
    echo "El Alumno Reprobo con:".$resultado;
 }
 elseif($resultado >= 60 && $resultado <= 74){
    echo "El alumno aprobo:".$resultado;
 }
 elseif($resultado >= 75 && $resultado <= 89){
    echo "El alumno esta Muy Bien:".$resultado;
 }elseif($resultado >= 90 && $resultado <= 100){
    echo "El alumno obtuvo calificación excelente:".$resultado;

 }




?>