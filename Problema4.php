<?php
        
            $numero1 =$_POST["numero1"]; 

                if ($numero1 == 0) {
                    echo "<p class='error'>No se puede dividir entre cero. Por favor, ingresa un número diferente de cero.</p>";
                } else {
                    echo "<h3>Tabla de división del " .$numero1 . "</h3>";
                    for ($i = 1; $i <= 10; $i++) {
                        $resultado = $numero1 / $i;
                        echo "<p>" .$numero1 . " / " .$i . " = " .$resultado . "</p>";
                    }
                    
                } 
?>