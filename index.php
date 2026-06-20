<?php
// =========================
//  FUNCIONES PARA LOS VOTOS
// =========================

function leerVotos() {
    if (!file_exists("votos.txt")) {
        file_put_contents("votos.txt", "0\n0\n0");
    }
    $v = file("votos.txt", FILE_IGNORE_NEW_LINES);
    return [intval($v[0]), intval($v[1]), intval($v[2])];
}

function guardarVotos($v1, $v2, $v3) {
    file_put_contents("votos.txt", "$v1\n$v2\n$v3");
}

// =================================================
//  PROCESAR VOTO – PANTALLA DE VOTACIÓN
// =================================================

list($v1, $v2, $v3) = leerVotos();

if (isset($_POST["voto"])) {
    $voto = intval($_POST["voto"]);

    if ($voto == 1) $v1++;
    if ($voto == 2) $v2++;
    if ($voto == 3) $v3++;

    guardarVotos($v1, $v2, $v3);

    // Pantalla de bloqueo
    echo "
    <html><head>
    <meta charset='UTF-8'>
    <title>Registrando voto...</title>
    <style>
        body { 
            background:#000; 
            color:#0f0; 
            font-family:Arial; 
            text-align:center; 
            margin-top:150px;
        }
    </style>
    </head><body>
    <h1>Voto registrado correctamente</h1>
    <h2>Espere 5 segundos...</h2>
    </body></html>
    ";

    echo "<script>
        setTimeout(function(){
            window.location.href='index.php';
        }, 5000);
    </script>";
    exit();
}

// =====================================
//  RESETEO CON CLAVE 1234
// =====================================

if (isset($_POST["clave_reset"])) {
    if ($_POST["clave_reset"] === "1234") {
        guardarVotos(0, 0, 0);
        header("Location: ?pagina=resultados&msg=reset_ok&auth=1234");
        exit();
    } else {
        header("Location: ?pagina=resultados&msg=error_clave&auth=fail");
        exit();
    }
}

// =====================================
//   VER RESULTADOS → AHORA CON CLAVE
// =====================================

if (isset($_POST["clave_ver_resultados"])) {
    if ($_POST["clave_ver_resultados"] === "1234") {
        header("Location: ?pagina=resultados&auth=1234");
        exit();
    } else {
        header("Location: ?pagina=clave_incorrecta");
        exit();
    }
}

// =====================================
//  PANTALLA SI LA CLAVE ES INCORRECTA
// =====================================
if (isset($_GET["pagina"]) && $_GET["pagina"] === "clave_incorrecta") {
?>
<!DOCTYPE html>
<html>
<head>
<title>Clave Incorrecta</title>
<style>
body { text-align:center; font-family:Arial; margin-top:80px; color:red; }
button { padding:10px 20px; }
</style>
</head>
<body>
<h1>CLAVE INCORRECTA</h1>
<p>Intente nuevamente</p>

<a href="index.php">
    <button>VOLVER</button>
</a>
</body>
</html>
<?php
exit();
}


// =========================================================
//  MOSTRAR RESULTADOS SOLO SI auth=1234
// =========================================================

if (isset($_GET["pagina"]) && $_GET["pagina"] === "resultados") {

    if (!isset($_GET["auth"]) || $_GET["auth"] !== "1234") {
        header("Location: index.php");
        exit();
    }

    list($v1, $v2, $v3) = leerVotos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultados</title>
<style>
    body { font-family: Arial; background:#eef; text-align:center; margin-top:40px; }
    .box { background:white; padding:25px; display:inline-block; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.3); }
    button { padding:10px 20px; margin-top:15px; cursor:pointer; }
</style>
</head>
<body>

<h1>RESULTADOS DE LA VOTACIÓN</h1>

<div class="box">
    <p><strong>LISTA 1:</strong> <?php echo $v1; ?> votos</p>
    <p><strong>LISTA 2:</strong> <?php echo $v2; ?> votos</p>
    <p><strong>LISTA 3:</strong> <?php echo $v3; ?> votos</p>

    <h3>Resetear votos (requiere clave)</h3>

    <?php
    if (isset($_GET["msg"])) {
        if ($_GET["msg"] == "reset_ok") echo "<p style='color:green;'>Votos reiniciados correctamente.</p>";
        if ($_GET["msg"] == "error_clave") echo "<p style='color:red;'>Clave incorrecta.</p>";
    }
    ?>

    <form method="POST">
        <input type="password" name="clave_reset" placeholder="Ingrese clave">
        <button type="submit" style="background:red; color:white;">RESETEAR</button>
    </form>

    <br>
    <a href="index.php">
        <button>VOLVER A VOTAR</button>
    </a>
</div>

</body>
</html>

<?php
exit();
}
?>

<!-- ============================
     PANTALLA PRINCIPAL (INICIO)
=============================== -->

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Elección de Candidatos</title>
<style>
    body { font-family: Arial; text-align:center; background:#f4f4f4; }
    .contenedor { display:flex; justify-content:center; gap:20px; margin-top:40px; }
    .item { background:white; padding:20px; border-radius:10px; width:250px; box-shadow:0 0 10px rgba(0,0,0,0.2); }
    img { width:100%; border-radius:10px; }
    button { padding:10px; margin-top:10px; width:100%; background:#1976D2; color:white; border:none; border-radius:5px; cursor:pointer; }
</style>
</head>
<body>

<h1>ELECCIÓN DE CANDIDATOS</h1>

<div class="contenedor">

    <div class="item">
        <img src="lista1.jpg" alt="Lista 1">
        <form method="POST">
            <input type="hidden" name="voto" value="1">
            <button type="submit">VOTAR LISTA 1</button>
        </form>
    </div>

    <div class="item">
        <img src="lista2.jpg" alt="Lista 2">
        <form method="POST">
            <input type="hidden" name="voto" value="2">
            <button type="submit">VOTAR LISTA 2</button>
        </form>
    </div>

    <div class="item">
        <img src="lista3.jpg" alt="Lista 3">
        <form method="POST">
            <input type="hidden" name="voto" value="3">
            <button type="submit">VOTAR LISTA 3</button>
        </form>
    </div>

</div>

<!-- Botón para solicitar clave y ver resultados -->
<br><br>
<div style="margin-top:20px;">
    <form method="POST">
        <input type="password" name="clave_ver_resultados" placeholder="Clave para ver resultados">
        <button type="submit" style="width:200px; background:#444; color:white;">VER RESULTADOS</button>
    </form>
</div>

</body>
</html>
