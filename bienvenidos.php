<?php
session_start();
//include 'php/conexion_be.php'; // Ajusta ruta si tu archivo está en otro lugar
if (!isset($_SESSION['usuario'])) {
    header("location: index.php");
    exit();
}

$usuario = $_SESSION['usuario'];

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar a {
            color: #ffffff;
            padding: 15px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            flex-grow: 1;
            padding: 30px;
        }

       .submenu {
    list-style: none;
    padding-left: 25px;
    display: none;
}

.submenu li a {
    font-size: 14px;
    color: #ced4da;
}

.sidebar a.submenu-btn {
    cursor: pointer;
}

    </style>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>

    <!-- Menú lateral -->
    <div class="sidebar">
    <h4 class="text-white text-center">Menú</h4>

    <a href="#"><i class="bi bi-house-door-fill"></i> Inicio</a>

    <!-- PERFIL -->
    <a href="#" class="submenu-btn"><i class="bi bi-binoculars-fill"></i> Perfil</a>
    <ul class="submenu">
        <li><a href="#"><i class="bi bi-person-badge"></i> Configurar Perfil</a></li>
        <li><a href="bienvenidos.php?ver=usuarios"><i class="bi bi-person-vcard"></i> Lista de Usuarios</a></li>
    </ul>

    <!-- CONFIGURACIÓN -->
    <a href="#" class="submenu-btn"><i class="bi bi-gear-fill"></i> Configuración</a>
    <ul class="submenu">
        <li><a href="#"><i class="bi bi-gear"></i> Setup</a></li>
    </ul>

    <!-- VENTAS -->
    <a href="#" class="submenu-btn"><i class="bi bi-clipboard-check-fill"></i> Ventas</a>
    <ul class="submenu">
        <li><a href="#"><i class="bi bi-currency-dollar"></i> Vender</a></li>
        <li><a href="#"><i class="bi bi-person-lines-fill"></i> Listar Ventas</a></li>
    </ul>

<!-- PEDIDO -->
    <a href="#" class="submenu-btn"><i class="bi bi-bookmarks-fill"></i> Pedido</a>
    <ul class="submenu">
        <li><a href="#"><i class="bi bi-file-spreadsheet-fill"></i> Mesa</a></li>
        <li><a href="#"><i class="bi bi-bar-chart-steps"></i> Lista Pedidos</a></li>
    </ul>


<!-- COTIZACIÓN -->
    <a href="#" class="submenu-btn"><i class="bi bi-bar-chart-steps"></i> Cotizaciones</a>
    <ul class="submenu">
        <li><a href="#"><i class="bi bi-database-fill"></i> Servicios</a></li>
        <li><a href="#"><i class="bi bi-file-spreadsheet-fill"></i> Cotización</a></li>
        <li><a href="#"><i class="bi bi-bar-chart-steps"></i> Lista Cotizaciónes</a></li>
    </ul>


    <a href="php/cerrar_sesion.php" style="color: red;"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a>
</div>

    <!-- Contenido principal -->
<div class="content">
    <?php
    echo "<h2>Bienvenido, <strong>$usuario</strong> 👋</h2>";

    // Mostrar lista de usuarios si se seleccionó desde el menú
    if (isset($_GET['ver']) && $_GET['ver'] === 'usuarios') {
        include 'php/conexion_be.php';

        $consulta = "SELECT nombre_completo, correo, usuario, perfil FROM usuarios";
        $resultado = mysqli_query($conexion, $consulta);

        echo '<div class="d-flex justify-content-between align-items-center mb-3">';
        echo '<h3>Lista de Usuarios Registrados</h3>';
        echo '<button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalNuevoUsuario">';
        echo '<i class="fas fa-user-plus"></i> Nuevo';
        echo '</button>';
        echo '</div>';
        echo "<table class='table table-bordered mt-3'>";
        echo "<thead class='table-dark'>
                <tr>
                    <th>Foto</th>
                    <th>Nombre Completo</th>
                    <th>Correo</th>
                    <th>Usuario</th>
                    <th>Perfil</th>
                    <th>Acciones</th> <!-- Nueva columna -->
                </tr>
              </thead><tbody>";
        
        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>
                    <td>avatar</td>
                    <td>{$fila['nombre_completo']}</td>
                    <td>{$fila['correo']}</td>
                    <td>{$fila['usuario']}</td>
                    <td>{$fila['perfil']}</td>
                    <td>
                            <button class='btn btn-sm btn-outline-primary' data-bs-toggle='modal' data-bs-target='#modalEditar{$fila['usuario']}'>
                            <i class='bi bi-pencil-square'></i>
                            </button>

                            <!-- Modal flotante para editar -->
                            <div class='modal fade' id='modalEditar{$fila['usuario']}' tabindex='-1' aria-labelledby='modalLabel{$fila['usuario']}' aria-hidden='true'>
                            <div class='modal-dialog'>
                                <div class='modal-content'>
                                <form action='php/editar_usuario.php' method='POST'>
                                    <div class='modal-header'>
                                    <h5 class='modal-title' id='modalLabel{$fila['usuario']}'>Editar Usuario</h5>
                                    <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                                    </div>
                                    <div class='modal-body'>
                                    <input type='hidden' name='usuario_original' value='{$fila['usuario']}'>
                                    <div class='mb-3'>
                                        <label>Nombre Completo</label>
                                        <input type='text' name='nombre_completo' class='form-control' value='{$fila['nombre_completo']}' required>
                                    </div>
                                    <div class='mb-3'>
                                        <label>Correo</label>
                                        <input type='email' name='correo' class='form-control' value='{$fila['correo']}' required>
                                    </div>
                                    <div class='mb-3'>
                                        <label>Usuario</label>
                                        <input type='text' name='usuario' class='form-control' value='{$fila['usuario']}' required>
                                    </div>
                                    <div class='mb-3'>
                                        <label>Perfil</label>
                                        <select name='perfil' class='form-select'>
                                        <option " . ($fila['perfil'] == 'Administrador' ? 'selected' : '') . ">Administrador</option>
                                        <option " . ($fila['perfil'] == 'Usuario' ? 'selected' : '') . ">Usuario</option>
                                        </select>
                                    </div>
                                    </div>
                                    <div class='modal-footer'>
                                    <button type='submit' class='btn btn-primary'>Guardar Cambios</button>
                                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancelar</button>
                                    </div>
                                </form>
                                </div>
                            </div>
                            </div>
                    
                                
                                <a href='php/eliminar_usuario.php?usuario={$fila['usuario']}' class='btn btn-sm btn-outline-danger' title='Eliminar' onclick='return confirm(\"¿Estás seguro de eliminar este usuario?\")'>
                                <i class='bi bi-trash'></i>
                                </a>

                                
                                <button class='btn btn-sm btn-outline-success' data-bs-toggle='modal' data-bs-target='#modalSubir{$fila['usuario']}' title='Subir Documento'>
                                <i class='bi bi-upload'></i>
                                </button>


                                <!-- Modal para subir documento -->
                                    <div class='modal fade' id='modalSubir{$fila['usuario']}' tabindex='-1' aria-labelledby='subirLabel{$fila['usuario']}' aria-hidden='true'>
                                    <div class='modal-dialog'>
                                        <div class='modal-content'>
                                        <form action='php/subir_documento.php' method='POST' enctype='multipart/form-data'>
                                            <div class='modal-header'>
                                            <h5 class='modal-title' id='subirLabel{$fila['usuario']}'>Subir Documento</h5>
                                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Cerrar'></button>
                                            </div>
                                            <div class='modal-body'>
                                            <input type='hidden' name='usuario' value='{$fila['usuario']}'>
                                            <div class='mb-3'>
                                                <label for='documento' class='form-label'>Selecciona el archivo:</label>
                                                <input type='file' name='documento' class='form-control' required accept='.pdf,.doc,.docx,.jpg,.png'>
                                            </div>
                                            </div>
                                            <div class='modal-footer'>
                                            <button type='submit' class='btn btn-success'>Subir</button>
                                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancelar</button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                    </div>

                
                    </td>
        

                </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<p>Selecciona una opción del menú para continuar.</p>";
    }
    ?>
</div>




    <script>
    const botones = document.querySelectorAll(".submenu-btn");

    botones.forEach(boton => {
        boton.addEventListener("click", (e) => {
            e.preventDefault();
            
            const submenu = boton.nextElementSibling;

            if (submenu.style.display === "block") {
                submenu.style.display = "none";
            } else {
                submenu.style.display = "block";
            }
        });
    });
</script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>