<?php
session_start();

if (!isset($_SESSION['numero'])) {
    $_SESSION['numero'] = rand(1, 100);
    $_SESSION['intentos'] = 0;
}

$mensaje = "";

if (isset($_POST['numero_usuario'])) {

    $numeroUsuario = intval($_POST['numero_usuario']);
    $_SESSION['intentos']++;

    if ($numeroUsuario < $_SESSION['numero']) {

        $mensaje = "El número es MAYOR.";

    } elseif ($numeroUsuario > $_SESSION['numero']) {

        $mensaje = "El número es MENOR.";

    } else {

        $mensaje = "Adivinaste el número en "
                    . $_SESSION['intentos'] . " intentos.";

    }
}

if (isset($_POST['reiniciar'])) {

    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego Adivina el Número</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            text-align:center;
            margin-top:50px;
        }

        .contenedor{
            width:400px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0px 0px 10px #ccc;
        }

        input{
            padding:10px;
            width:80%;
            margin-top:10px;
        }

        button{
            padding:10px 20px;
            margin-top:15px;
            cursor:pointer;
        }

        .mensaje{
            margin-top:20px;
            font-size:20px;
            color:blue;
        }
    </style>

</head>
<body>

<div class="contenedor">

    <h1>🎯 Adivina el Número</h1>

    <p>Debes adivinar un número entre 1 y 100</p>

    <form method="POST">

        <input 
            type="number" 
            name="numero_usuario"
            min="1"
            max="100"
            required
            placeholder="Ingresa un número">

        <br>

        <button type="submit">
            Intentar
        </button>

    </form>

    <div class="mensaje">
        <?php echo $mensaje; ?>
    </div>

    <p>
        Intentos: <?php echo $_SESSION['intentos']; ?>
    </p>

    <form method="POST">

        <button type="submit" name="reiniciar">
            Reiniciar Juego
        </button>

    </form>

</div>

</body>
</html>