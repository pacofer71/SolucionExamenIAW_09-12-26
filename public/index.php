<?php
session_start();
require __DIR__ . "/../bd/conexion.php";
require __DIR__ . "/../utils/datos.php";
$q = "select * from amenazas order by id desc";
$datos = mysqli_query($llave, $q);
mysqli_close($llave);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN Tailwind css -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CDN Iconos de FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <!-- CDN Sweetalert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Amenazas</title>
</head>

<body class="bg-orange-100">
    <h2 class="text-center text-2xl text-orange-600 mt-4 font-bold">AMENAZAS</h2>
    <div class="px-24 py-12 mx-auto">

        <!-- Botón crear -->
        <div class="flex flex-row-reverse mb-2">
            <a href="crear.php"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600
                  px-4 py-2.5 text-sm font-medium text-white
                  hover:bg-blue-700 transition">
                <i class="fa-solid fa-plus"></i>
                Crear amenaza
            </a>
            <a href="enunciado.pdf"
                class="mr-4 inline-flex items-center gap-2 rounded-lg bg-green-600
                  px-4 py-2.5 text-sm font-medium text-white
                  hover:bg-green-700 transition">
                <i class="fa-solid fa-eye"></i>
                Ver Enunciado
            </a>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="w-full text-sm text-left text-gray-600">

                <thead class="bg-gray-100 text-xs uppercase text-gray-700">
                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Nombre</th>
                        <th class="px-5 py-4">Descripción</th>
                        <th class="px-5 py-4">Tipo</th>
                        <th class="px-5 py-4 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    <!-- Fila de ejemplo -->
                    <?php foreach ($datos as $dato):
                        $color = $tipos[$dato['tipo']];
                    ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 font-medium text-gray-900">
                                # <?= $dato['id'] ?>
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-900 whitespace-nowrap">
                                <?= $dato['nombre'] ?>
                            </td>

                            <td class="px-5 py-4 max-w-md">
                                <?= $dato['descripcion'] ?>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex w-32 rounded-xl justify-center px-3 py-1 bg-[<?= $color ?>] 
                                     font-medium text-white">
                                    <?= $dato['tipo'] ?>
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <form action="borrar.php" method="post">
                                    <input type="hidden" name="id_amenaza" value="<?= $dato['id'] ?>" />
                                    <div class="flex items-center justify-center gap-3">

                                        <a href="editar.php?cod=<?= $dato['id'] ?>"
                                            title="Editar"
                                            class="text-amber-500 hover:text-amber-700 hover:text-xl">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <button type="submit" onclick="return confirm('¿Eliminar amenaza?')"
                                            title="Eliminar"
                                            class="text-red-600 hover:text-red-800 hover:text-xl">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
    <?php if (isset($_SESSION['mensaje'])): ?>
        <script>
            Swal.fire({
                icon: "success",
                title: "<?= $_SESSION['mensaje'] ?>",
                showConfirmButton: false,
                timer: 1500
            });
        </script>
    <?php
        unset($_SESSION['mensaje']);
    endif;
    ?>
</body>

</html>