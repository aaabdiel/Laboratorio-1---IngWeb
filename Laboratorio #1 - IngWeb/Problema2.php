<!-- archivo: pulgadas.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Pulgadas a Centímetros</title>
    <style>
        /* ======== ESTILOS CSS ======== */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); /* Fondo degradado */
            display: flex;
            justify-content: center;  /* Centra el contenido horizontal */
            align-items: center;      /* Centra el contenido vertical */
            height: 100vh;            /* Ocupa toda la altura de la ventana */
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 20px;      /* Bordes redondeados */
            box-shadow: 0 8px 20px rgba(0,0,0,0.2); /* Sombra */
            text-align: center;
            width: 380px;
        }
        h1 {
            color: #333;
            font-size: 1.5rem;
        }
        input[type="number"] {
            width: 90%;
            padding: 10px;
            margin: 15px 0;
            border: 2px solid #fcb69f; /* Color del borde */
            border-radius: 10px;
            font-size: 1rem;
        }
        button {
            background: #fcb69f;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 1rem;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #ff9966; /* Color al pasar el mouse */
        }
        .resultado {
            margin-top: 20px;
            font-size: 1.2rem;
            color: #333;
            background: #fff4ec; /* Fondo para destacar resultado */
            padding: 15px;
            border-radius: 10px;
        }
        .resultado b {
            color: #ff9966; /* Resaltar el número */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Conversor de Pulgadas a Centímetros</h1>

        <!-- Formulario donde el usuario ingresa las pulgadas -->
        <form method="post">
            <!-- step="0.01" permite decimales -->
            <input type="number" step="0.01" name="pulgadas" placeholder="Ingrese las pulgadas" required>
            <br>
            <button type="submit">Convertir</button>
        </form>

        <?php
        // Verificar si el formulario fue enviado
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // Guardar lo ingresado en la variable $pulgadas
            $pulgadas = floatval($_POST["pulgadas"]);

            // Validar que el número sea positivo
            if ($pulgadas > 0) {
                // Fórmula de conversión: 1 pulgada = 2.54 centímetros
                $centimetros = $pulgadas * 2.54;

                // Imprimir el resultado
                echo "<div class='resultado'>
                        <p> Pulgadas ingresadas: <b>" . $pulgadas . "</b></p>
                        <p> Equivalen a: <b>" . round($centimetros, 2) . " cm</b></p>
                      </div>";
            } else {
                // Mensaje de error si el valor no es válido
                echo "<div class='resultado'> Ingrese un número válido mayor que 0.</div>";
            }
        }
        ?>
    </div>
</body>
</html>
