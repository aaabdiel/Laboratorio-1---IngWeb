<!-- archivo: circunferencia.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Circunferencia</title>
    <style>
        /* ======== ESTILOS CSS ======== */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%); /* Fondo degradado */
            display: flex;
            justify-content: center; /* Centrar horizontal */
            align-items: center;     /* Centrar vertical */
            height: 100vh;           /* Ocupa toda la pantalla */
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 20px;     /* Bordes redondeados */
            box-shadow: 0 8px 20px rgba(0,0,0,0.2); /* Sombra */
            text-align: center;
            width: 380px;
        }
        h1 {
            color: #333;
            font-size: 1.6rem;
        }
        input[type="number"] {
            width: 90%;
            padding: 10px;
            margin: 15px 0;
            border: 2px solid #9face6;
            border-radius: 10px;
            font-size: 1rem;
        }
        button {
            background: #9face6;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 1rem;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #7e88d6; /* Color más oscuro al pasar el mouse */
        }
        .resultado {
            margin-top: 20px;
            font-size: 1.1rem;
            color: #333;
            background: #f0f4ff; /* Fondo claro para resultados */
            padding: 15px;
            border-radius: 10px;
            text-align: left;
        }
        .resultado b {
            color: #7e88d6; /* Resaltar en azul valores importantes */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Área y Perímetro de una Circunferencia</h1>

        <!-- FORMULARIO: pide el radio -->
        <form method="post">
            <input type="number" step="0.01" name="radio" placeholder="Ingrese el radio" required>
            <br>
            <button type="submit">Calcular</button>
        </form>

        <?php
        // ======== CÓDIGO PHP ========

        // Verificar si el formulario fue enviado con método POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Obtener el valor ingresado en "radio"
            $radio = floatval($_POST["radio"]);

            // Validar que el número sea positivo
            if ($radio > 0) {

                // Calcular el área: A = π * r²
                $area = pi() * pow($radio, 2);

                // Calcular el perímetro: P = 2 * π * r
                $perimetro = 2 * pi() * $radio;

                // Mostrar resultados en pantalla
                echo "<div class='resultado'>
                        <p> Radio ingresado: <b>" . $radio . "</b> u</p>
                        <p> Área: <b>" . round($area, 2) . "</b> u²</p>
                        <p> Perímetro: <b>" . round($perimetro, 2) . "</b> u</p>
                      </div>";
            } else {
                // Mensaje de error si el valor es negativo o cero
                echo "<div class='resultado'>⚠️ Por favor ingrese un número positivo.</div>";
            }
        }
        ?>
    </div>
</body>
</html>
