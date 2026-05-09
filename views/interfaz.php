<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Interfaz</title>
    <link rel="stylesheet" href="<?= SITE_URL ?>views/css/interfaz.css">
</head>
<body>

<div class="container">

    <!-- 🔥 HEADER MEJORADO -->
    <div class="header">
        <div>
            <h1>Hola, <?= htmlspecialchars($_SESSION['user']['name']) ?> 👋</h1>
            <p>Gestiona tus reservas fácilmente</p>
        </div>

        <div class="acciones">
            <a href="<?= SITE_URL ?>index.php?action=crearReserva" class="btn reservar">
                + Nueva Reserva
            </a>

            <a href="<?= SITE_URL ?>index.php?action=logout" class="btn logout">
                Cerrar sesión
            </a>

        </div>
    </div>

    <!-- 🔹 TABLA -->
    <div class="tabla-container">

        <h2>Mis Reservas</h2>

        <?php if (!empty($_SESSION['reservas'])): ?>

        <table>
            <tr>
                <th>Habitación</th>
                <th>Fecha Inicio</th>
                <th>Fecha Final</th>
                <th>Acciones</th>
            </tr>

            <?php foreach ($_SESSION['reservas'] as $res): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($res['categoria']) ?> -
                        <?= $res['numero_camas'] ?> camas
                    </td>
                    <td><?= $res['fecha_inicio'] ?></td>
                    <td><?= $res['fecha_final'] ?></td>
                    <td>
                        <a href="<?= SITE_URL ?>index.php?action=editarReserva&id=<?= $res['id'] ?>" class="btn-edit">Editar</a>
                        <a href="<?= SITE_URL ?>index.php?action=eliminarReserva&id=<?= $res['id'] ?>"
                           class="btn-delete"
                           onclick="return confirm('¿Eliminar esta reserva?')">Eliminar</a>
                        <a href="<?= SITE_URL ?>index.php?action=generarPDF&id=<?= $res['id'] ?>" class="btn-edit">PDF</a>
                </tr>
            <?php endforeach; ?>
                <a href="index.php?action=sendEmail">Enviando Email</a> <br>
                <a href="index.php?action=sendExcel">Generando Ecxel</a> <br>

        </table>

        <?php else: ?>
            <p class="empty">No tienes reservas aún.</p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>