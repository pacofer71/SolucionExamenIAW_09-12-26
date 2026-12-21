<?php
function sanearCampos(string $cad): string
{
    return htmlspecialchars(trim($cad));
}
function longitudCadenaValida(string $nc, string $vc, int $min, int $max): bool
{
    if (mb_strlen($vc) < $min || mb_strlen($vc) > $max) {
        $_SESSION["err_$nc"] = "*** Error, se esperaban entre $min y $max caracteres";
        return false;
    }
    return true;
}
function tipoValido(string $tipo): bool
{
    global $tipos;
    if (!in_array($tipo, array_keys($tipos))) {
        $_SESSION['err_tipo'] = "*** Error, tipo no seleccionado o inválido";
        return false;
    }
    return true;
}

function existeNombre(mysqli $llave, string $nombre, int $id = -23): bool
{
    $q = "select id from amenazas where nombre=? AND id <> ?";
    $stmt = mysqli_prepare($llave, $q);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'si', $nombre, $id);
        mysqli_stmt_execute($stmt);
        //para poder contar las filas guardo el resultado
        mysqli_stmt_store_result($stmt);
        $filas = mysqli_stmt_num_rows($stmt); // sera 1 o 0
        mysqli_stmt_close($stmt);
        if ($filas == 1) {
            $_SESSION['err_nombre'] = "*** Error, $nombre ya está registrado";
            return true;
        }
    }
    return false;
}

function pintarError(string $nomError)
{
    if (isset($_SESSION[$nomError])) {
        echo "<p class='italic text-sm text-red-600'>{$_SESSION[$nomError]}</p>";
        unset($_SESSION[$nomError]);
    }
}
