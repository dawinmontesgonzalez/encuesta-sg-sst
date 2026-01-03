<?php
// No tratar advertencias como errores
sqlsrv_configure("WarningsReturnAsErrors", 0);

// 1. Conexión a SQL Server
$serverName = "DAWIN23";

$connectionOptions = array(
    "Database" => "EncuestaSantaMaria",
    "Uid"      => "encuesta_user",
    "PWD"      => "Encuesta123*"
);

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    echo "<h2>Error de conexión</h2>";
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
    exit;
}

// 2. Validar que venga la cédula
$cedula = isset($_POST["pregunta1"]) ? trim($_POST["pregunta1"]) : "";

if ($cedula === "") {
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Error en el formulario</title>
        <style>
            body { font-family: Arial, sans-serif; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
            .card { background:white; padding:30px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.15); text-align:center; max-width:400px; }
            .btn { margin-top:15px; padding:10px 18px; border:none; border-radius:5px; background:#1a73e8; color:white; cursor:pointer; text-decoration:none; }
            .btn:hover { background:#1559b5; }
        </style>
    </head>
    <body>
        <div class="card">
            <h2>Falta la cédula</h2>
            <p>Debe ingresar el número de cédula para continuar.</p>
            <a class="btn" href="index.html">Volver al formulario</a>
        </div>
    </body>
    </html>';
    exit;
}

// 3. Validar que NO se repita la cédula
$sqlCheck = "SELECT IdEncuesta FROM encuesta WHERE pregunta1 = ?";
$stmtCheck = sqlsrv_query($conn, $sqlCheck, array($cedula));

if ($stmtCheck === false) {
    echo "<h2>Error al verificar la cédula</h2>";
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
    exit;
}

if (sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC)) {
    // Ya existe un registro con esa cédula
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Cédula ya registrada</title>
        <style>
            body { font-family: Arial, sans-serif; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
            .card { background:white; padding:30px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.15); text-align:center; max-width:450px; }
            .btn { margin-top:15px; padding:10px 18px; border:none; border-radius:5px; background:#1a73e8; color:white; cursor:pointer; text-decoration:none; }
            .btn:hover { background:#1559b5; }
        </style>
    </head>
    <body>
        <div class="card">
            <h2>Cédula ya registrada</h2>
            <p>Ya existe una encuesta diligenciada con la cédula <strong>'.htmlspecialchars($cedula).'</strong>.</p>
            <p>Si considera que es un error, comuníquese con Talento Humano.</p>
            <a class="btn" href="index.html">Volver al formulario</a>
        </div>
    </body>
    </html>';
    exit;
}

// 4. Recibir datos del formulario en el arreglo $preguntas
$preguntas = [];

// Preguntas 1 a 15
for ($i = 1; $i <= 15; $i++) {
    $preguntas[$i] = isset($_POST["pregunta$i"]) ? $_POST["pregunta$i"] : null;
}

/*
    PREGUNTA 16 – NÚCLEO FAMILIAR
    En tu HTML tienes:
    - name="conyuge"
    - name="hijo1"
    - name="hijo2"
    - name="hijo3"
    - name="hijo4"
    - name="noAplicaNucleo"
*/

// 16.6 opción general
$preguntas[16] = isset($_POST["noAplicaNucleo"]) ? $_POST["noAplicaNucleo"] : null;

// 16.1 a 16.5
$preguntas["16_1"] = isset($_POST["conyuge"]) ? $_POST["conyuge"] : null;
$preguntas["16_2"] = isset($_POST["hijo1"])   ? $_POST["hijo1"]   : null;
$preguntas["16_3"] = isset($_POST["hijo2"])   ? $_POST["hijo2"]   : null;
$preguntas["16_4"] = isset($_POST["hijo3"])   ? $_POST["hijo3"]   : null;
$preguntas["16_5"] = isset($_POST["hijo4"])   ? $_POST["hijo4"]   : null;

/*
    PREGUNTAS 17, 18 y 19
    En tu HTML están así:
    - 17: name="estudiosActuales"
    - 18: name="personasCargo"
    - 19: name="tenenciaVivienda"
*/

$preguntas[17] = isset($_POST["estudiosActuales"]) ? $_POST["estudiosActuales"] : null;
$preguntas[18] = isset($_POST["personasCargo"])    ? $_POST["personasCargo"]    : null;
$preguntas[19] = isset($_POST["tenenciaVivienda"]) ? $_POST["tenenciaVivienda"] : null;

// Preguntas 20 a 52 sí siguen el patrón pregunta20, pregunta21, etc.
for ($i = 20; $i <= 52; $i++) {
    $preguntas[$i] = isset($_POST["pregunta$i"]) ? $_POST["pregunta$i"] : null;
}

// 5. Insertar datos
$sql = "INSERT INTO encuesta (
    pregunta1, pregunta2, pregunta3, pregunta4, pregunta5,
    pregunta6, pregunta7, pregunta8, pregunta9, pregunta10,
    pregunta11, pregunta12, pregunta13, pregunta14, pregunta15,
    pregunta16, pregunta16_1, pregunta16_2, pregunta16_3, pregunta16_4, pregunta16_5,
    pregunta17, pregunta18, pregunta19, pregunta20, pregunta21, pregunta22,
    pregunta23, pregunta24, pregunta25, pregunta26, pregunta27, pregunta28,
    pregunta29, pregunta30, pregunta31, pregunta32, pregunta33, pregunta34,
    pregunta35, pregunta36, pregunta37, pregunta38, pregunta39, pregunta40,
    pregunta41, pregunta42, pregunta43, pregunta44, pregunta45, pregunta46,
    pregunta47, pregunta48, pregunta49, pregunta50, pregunta51, pregunta52
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)";

// 6. Armar parámetros
$params = [];

// 1 a 15
for ($i = 1; $i <= 15; $i++) {
    $params[] = $preguntas[$i];
}

// 16 y 16_1 a 16_5
$params[] = $preguntas[16];
for ($i = 1; $i <= 5; $i++) {
    $params[] = $preguntas["16_$i"];
}

// 17 a 52
for ($i = 17; $i <= 52; $i++) {
    $params[] = isset($preguntas[$i]) ? $preguntas[$i] : null;
}

// 7. Ejecutar inserción
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    echo "<h2>Error al guardar el registro</h2>";
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
    exit;
}

// 8. Página bonita de éxito
echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta enviada</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
        .card { background:white; padding:30px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.15); text-align:center; max-width:450px; }
        .card h2 { color:#1a73e8; }
        .btn { margin-top:15px; padding:10px 18px; border:none; border-radius:5px; background:#1a73e8; color:white; cursor:pointer; text-decoration:none; }
        .btn:hover { background:#1559b5; }
    </style>
</head>
<body>
    <div class="card">
        <h2>¡Gracias por responder la encuesta!</h2>
        <p>Su información ha sido registrada correctamente.</p>
        <a class="btn" href="index.html">Volver al formulario</a>
    </div>
</body>
</html>';

