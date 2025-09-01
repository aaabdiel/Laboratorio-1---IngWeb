<!-- archivo: calculadora.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Básica</title>
    <style>
        /* ======== ESTILOS CSS ======== */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); /* Fondo degradado */
            display: flex;
            justify-content: center;  /* Centra el contenido horizontal */
            align-items: center;      /* Centra el contenido vertical */
            height: 100vh;            /* Ocupa toda la pantalla */
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 20px;      /* Bordes redondeados */
            box-shadow: 0 8px 20px rgba(0,0,0,0.2); /* Sombra para efecto flotante */
            text-align: center;
            width: 380px;
        }
        h1 {
            color: #333;
            font-size: 1.6rem;
        }
        input[type="number"], select {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #fda085;
            border-radius: 10px;
            font-size: 1rem;
        }
        button {
            background: #fda085;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 1rem;
            color: white;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        button:hover {
            background: #ff7e5f; /* Color más fuerte al pasar el mouse */
        }
        .resultado {
            margin-top: 20px;
            font-size: 1.2rem;
            color: #333;
            background: #fff7f0; /* Fondo suave para resaltar resultado */
            padding: 15px;
            border-radius: 10px;
        }
        .resultado b {
            color: #ff7e5f; /* Destaca el valor del resultado */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Calculadora Básica</h1>

        <!-- Formulario para ingresar datos -->
        <form method="post">
            <!-- Primer número -->
            <input type="number" step="0.01" name="num1" placeholder="Ingrese el primer número" required>
            <!-- Segundo número (puede no usarse en redondeo) -->
            <input type="number" step="0.01" name="num2" placeholder="Ingrese el segundo número (si aplica)">
            
            <!-- Menú desplegable para elegir operación -->
            <select name="operacion" required>
                <option value="suma"> Sumar</option>
                <option value="resta"> Restar</option>
                <option value="multiplicar"> Multiplicar</option>
                <option value="redondear"> Redondear</option>
            </select>

            <br>
            <!-- Botón para enviar los datos -->
            <button type="submit">Calcular</button>
        </form>

        <?php
        // Verificar si el formulario fue enviado
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Guardar valores ingresados en variables
            $num1 = floatval($_POST["num1"]);
            $num2 = isset($_POST["num2"]) ? floatval($_POST["num2"]) : 0; // Si no hay num2, se pone 0
            $operacion = $_POST["operacion"];
            $resultado = "";

            // Según la operación seleccionada, se hace el cálculo
            switch ($operacion) {
                case "suma":
                    $resultado = $num1 + $num2; // Sumar
                    echo "<div class='resultado'>Resultado de la suma: <b>$resultado</b></div>";
                    break;
                case "resta":
                    $resultado = $num1 - $num2; // Restar
                    echo "<div class='resultado'>Resultado de la resta: <b>$resultado</b></div>";
                    break;
                case "multiplicar":
                    $resultado = $num1 * $num2; // Multiplicar
                    echo "<div class='resultado'>Resultado de la multiplicación: <b>$resultado</b></div>";
                    break;
                case "redondear":
                    $resultado = round($num1); // Redondear solo el primer número
                    echo "<div class='resultado'>Número <b>$num1</b> redondeado: <b>$resultado</b></div>";
                    break;
                default:
                    // Si no se elige nada válido
                    echo "<div class='resultado'> Seleccione una operación válida.</div>";
            }
        }
        ?>
    </div>
</body>
</html>
