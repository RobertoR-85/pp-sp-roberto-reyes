 <?php
        $numero1 = $_POST["numero1"];

            // Valida que el número esté entre 1 y 12
            if ($numero1 >= 1 && $numero1 <= 12) {
                // Utiliza la estructura switch para determinar el mes
                switch ($numero1) {
                    case 1:
                        $mes = "Enero";
                        break;
                    case 2:
                        $mes = "Febrero";
                        break;
                    case 3:
                        $mes = "Marzo";
                        break;
                    case 4:
                        $mes = "Abril";
                        break;
                    case 5:
                        $mes = "Mayo";
                        break;
                    case 6:
                        $mes = "Junio";
                        break;
                    case 7:
                        $mes = "Julio";
                        break;
                    case 8:
                        $mes = "Agosto";
                        break;
                    case 9:
                        $mes = "Septiembre";
                        break;
                    case 10:
                        $mes = "Octubre";
                        break;
                    case 11:
                        $mes = "Noviembre";
                        break;
                    case 12:
                        $mes = "Diciembre";
                        break;
                }
                echo "<div class='result'>El número " . $numero1 . " corresponde al mes de:" . $mes. "</div>";
            } else {
                $error = "Por favor, ingresa un número válido entre 1 y 12.";
                echo "<div class='error'>" .$error . "</div>";
            }
        ?>