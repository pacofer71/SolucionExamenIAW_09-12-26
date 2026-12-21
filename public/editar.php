<?php
session_start();
$id = filter_input(INPUT_GET, 'cod', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location:index.php");
    exit;
}
require __DIR__ . "/../bd/conexion.php";
$q = "select nombre, descripcion, tipo from amenazas where id=?";
$stmt = mysqli_prepare($llave, $q);
$nombre = "";
$descripcion = "";
$tipo = "";
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $nombre, $descripcion, $tipo);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    if (!$nombre) {
        mysqli_close($llave);
        header("Location:index.php");
        exit;
    }
}

require __DIR__ . "/../utils/datos.php";
require __DIR__ . "/../utils/validaciones.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = sanearCampos($_POST['nombre']);
    $descripcion = sanearCampos($_POST['descripcion']);
    $tipo = sanearCampos($_POST['tipo']);
    $errores = false;
    if (!longitudCadenaValida('nombre', $nombre, 3, 100)) {
        $errores = true;
    } else {
        if (existeNombre($llave, $nombre, $id)) {
            $errores = true;
        }
    }
    if (!longitudCadenaValida('descripcion', $descripcion, 15, 250)) {
        $errores = true;
    }
    if (!tipoValido($tipo)) {
        $errores = true;
    }
    if (!$errores) {
        $q = "update amenazas set nombre=?, descripcion=?, tipo=? where id=?";
        $stmt = mysqli_prepare($llave, $q);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sssi', $nombre, $descripcion, $tipo, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($llave);
            $_SESSION['mensaje'] = "Amenza modificada correctamente";
            header("Location:index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN Tailwind css -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CDN Iconos de FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <!-- CDN Sweetalert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Editar Amenaza</title>
</head>

<body class="bg-orange-100">
    <h2 class="text-center text-2xl text-orange-600 mt-4 font-bold">EDITAR AMENAZA</h2>
    <div class="px-48 py-12 mx-auto">
        <form action="<?= $_SERVER['PHP_SELF']."?cod=$id" ?>" method="POST" class="space-y-5 p-2 border-slate-200 rounded-lg shadow-xl border-2 p-8 bg-blue-50">

            <!-- Nombre -->
            <div>
                <label for="nombre"
                    class="mb-2 block text-sm font-medium text-gray-700">
                    Nombre
                </label>

                <input type="text"
                    name="nombre"
                    id="nombre"
                    value="<?= $nombre ?>"
                    placeholder="Ej. SQL Injection"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                          text-sm text-gray-800 outline-none
                          focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                <?php pintarError('err_nombre'); ?>
            </div>

            <!-- Descripción -->
            <div>
                <label for="descripcion"
                    class="mb-2 block text-sm font-medium text-gray-700">
                    Descripción
                </label>

                <textarea name="descripcion"
                    id="descripcion"
                    rows="4"
                    placeholder="Describe la amenaza informática..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                             text-sm text-gray-800 outline-none resize-y
                             focus:border-blue-500 focus:ring-2 focus:ring-blue-100"><?= $descripcion ?></textarea>
                <?php pintarError('err_descripcion'); ?>
            </div>

            <!-- Tipo -->
            <div>
                <label for="tipo"
                    class="mb-2 block text-sm font-medium text-gray-700">
                    Tipo de amenaza
                </label>

                <select name="tipo"
                    id="tipo"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           text-sm text-gray-800 outline-none
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    <option value="">Selecciona un tipo</option>
                    <?php foreach ($tipos as $k => $v):
                        $selected = ($k == $tipo) ? "selected" : "";
                    ?>
                        <option <?= $selected ?>><?= $k; ?></option>
                    <?php endforeach; ?>

                </select>
                <?php pintarError('err_tipo'); ?>
            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">

                <a href="index.php"
                    class="inline-flex items-center gap-2 rounded-lg
                      border border-gray-300 px-4 py-2.5 text-sm
                      font-medium text-gray-700 hover:bg-gray-100 transition">
                    <i class="fa-solid fa-xmark"></i>
                    Cancelar
                </a>

                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg
                           bg-blue-600 px-4 py-2.5 text-sm font-medium
                           text-white hover:bg-blue-700 transition">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Guardar amenaza
                </button>

            </div>

        </form>
    </div>
</body>

</html>