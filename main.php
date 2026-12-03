<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplicación de Dos Números</title>
</head>
<body>
    <h1>Multiplication two numbers</h1>
    
    <?php
        // Verificar si el formulario fue enviado
        {
            // Obtener los números ingresados por el usuario
            $numero1 = 2;
            $numero2 = 6;
            
            // Calcular el resultado de la multiplicación
            $resultado = $numero1 * $numero2;

            // Mostrar el resultado
            echo "<h2>Result:</h2>";
            echo "<p>The result  $numero1 x $numero2 is: $resultado</p>";
        }
    ?>
</body>
</html>