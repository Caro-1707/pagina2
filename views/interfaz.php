<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas</title>
    <link rel="stylesheet" href="<?= SITE_URL ?>views/css/interfaz.css">
</head>
<body>

<div class="dash">

    <!-- HEADER -->
    <div class="topbar">
        <div class="greeting">
            <h1>Hola, <?= htmlspecialchars($_SESSION['user']['name']) ?> 👋</h1>
            <p>Gestiona tus reservas fácilmente</p>
        </div>
        <div class="actions">
            <a href="<?= SITE_URL ?>index.php?action=crearReserva" class="btn btn-primary">
                <i class="ti ti-plus"></i>  Reservas
            </a>
            <a href="<?= SITE_URL ?>index.php?action=generarExcel" class="btn btn-excel">
                <i class="ti ti-file-spreadsheet"></i> Exportar Excel
            </a>
            <a href="<?= SITE_URL ?>index.php?action=logout" class="btn">
                <i class="ti ti-logout"></i> Salir
            </a>
        </div>
    </div>

    <!-- STATS -->
    <?php
        $totalReservas = count($_SESSION['reservas'] ?? []);
        $totalNoches = 0;
        $proximaFecha = null;
        foreach ($_SESSION['reservas'] ?? [] as $r) {
            $inicio = new DateTime($r['fecha_inicio']);
            $fin    = new DateTime($r['fecha_final']);
            $totalNoches += $inicio->diff($fin)->days;
            if (!$proximaFecha || $inicio < $proximaFecha) {
                $proximaFecha = $inicio;
            }
        }
    ?>
    <div class="stats">
        <div class="stat">
            <div class="stat-label">Reservas activas</div>
            <div class="stat-value"><?= $totalReservas ?></div>
        </div>
        <div class="stat">
            <div class="stat-label">Próximo check-in</div>
            <div class="stat-value">
                <?= $proximaFecha ? $proximaFecha->format('d M') : '—' ?>
            </div>
        </div>
        <div class="stat">
            <div class="stat-label">Noches totales</div>
            <div class="stat-value"><?= $totalNoches ?></div>
        </div>
    </div>

    <hr class="divider">

    <!-- TABLA -->
    <div class="tabla-container">
        <p class="section-title">Mis reservas</p>

        <?php if (!empty($_SESSION['reservas'])): ?>

        <div class="cards">
            <?php foreach ($_SESSION['reservas'] as $res): ?>
            <div class="card">
                <div class="card-icon">
                    <i class="ti ti-bed"></i>
                </div>
                <div class="card-body">
                    <div class="card-title">
                        <?= htmlspecialchars($res['categoria']) ?> · <?= $res['numero_camas'] ?> camas
                        <span class="badge"><i class="ti ti-check"></i> Confirmada</span>
                    </div>
                    <div class="card-dates">
                        <span class="date-item">
                            <i class="ti ti-calendar-event"></i>
                            <?= date('d M Y', strtotime($res['fecha_inicio'])) ?>
                        </span>
                        <span>→</span>
                        <span class="date-item">
                            <i class="ti ti-calendar-event"></i>
                            <?= date('d M Y', strtotime($res['fecha_final'])) ?>
                        </span>
                    </div>
                </div>
                <div class="card-actions">
                    <a href="<?= SITE_URL ?>index.php?action=editarReserva&id=<?= $res['id'] ?>" class="act-btn">
                        <i class="ti ti-edit"></i> Editar
                    </a>
                    <a href="<?= SITE_URL ?>index.php?action=generarPDF&id=<?= $res['id'] ?>" class="act-btn">
                        <i class="ti ti-file-type-pdf"></i> PDF
                    </a>
                    <a href="<?= SITE_URL ?>index.php?action=eliminarReserva&id=<?= $res['id'] ?>"
                       class="act-btn danger"
                       onclick="return confirm('¿Eliminar esta reserva?')">
                        <i class="ti ti-trash"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php else: ?>
            <div class="empty">
                <i class="ti ti-calendar-off"></i>
                No tienes reservas aún.
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>