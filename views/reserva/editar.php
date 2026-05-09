<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <title>Editar Reserva</title>

    <link rel="stylesheet" href="<?= SITE_URL ?>views/css/editar.css">
</head>

<body>

<div class="container">

    <!-- 🔹 CARD -->
    <div class="card">

        <h2>Editar Reserva</h2>

        <form action="<?= SITE_URL ?>index.php?action=actualizarReserva" method="POST">

            <!-- 🔹 ID -->
            <input 
                type="hidden"
                name="id"
                value="<?= $_SESSION['reserva']['id'] ?>"
            >

            <!-- 🔹 FECHA INICIO -->
            <div class="input-group">

                <label>Fecha Inicio</label>

                <input 
                    type="date"
                    name="fecha_inicio"
                    id="fecha_inicio"
                    min="<?= date('Y-m-d') ?>"
                    value="<?= $_SESSION['reserva']['fecha_inicio'] ?>"
                    required
                >

            </div>

            <!-- 🔹 FECHA FINAL -->
            <div class="input-group">

                <label>Fecha Final</label>

                <input 
                    type="date"
                    name="fecha_final"
                    id="fecha_final"
                    min="<?= date('Y-m-d') ?>"
                    value="<?= $_SESSION['reserva']['fecha_final'] ?>"
                    required
                >

            </div>

            <!-- 🔹 CATEGORÍA -->
            <div class="input-group">

                <label>Categoría</label>

                <select id="categoria" name="categoria_id" required>

                    <option value="">
                        Seleccione categoría
                    </option>

                    <?php
                    $conexion = new Conexion();

                    $conexion->conectar();

                    $conexion->query("SELECT * FROM categorias");

                    $categorias = $conexion->getResult()->fetch_all(MYSQLI_ASSOC);

                    $conexion->desconectar();
                    ?>

                    <?php foreach ($categorias as $cat): ?>

                        <option 
                            value="<?= $cat['id'] ?>"
                            <?= ($cat['id'] == $_SESSION['reserva']['categoria_id']) ? 'selected' : '' ?>
                        >
                            <?= $cat['nombre'] ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- 🔹 HABITACIONES -->
            <div id="habitaciones" class="habitaciones"></div>

            <!-- 🔹 BOTÓN -->
            <button type="submit">
                Actualizar Reserva
            </button>

            <!-- 🔹 VOLVER -->
            <a 
                href="<?= SITE_URL ?>index.php?action=interfaz"
                class="back"
            >
                ← Volver
            </a>

        </form>

    </div>

</div>

<script>

// 🔹 CARGAR HABITACIONES
function cargarHabitaciones(categoria_id, habitacionSeleccionada = null){

    let contenedor = document.getElementById('habitaciones');

    fetch("index.php?action=getRoomsByType&categoria_id=" + categoria_id)

    .then(response => response.json())

    .then(data => {

        let html = "";

        if(data.ok){

            data.data.forEach(hab => {

                let checked = habitacionSeleccionada == hab.id ? 'checked' : '';

                html += `
                    <label class="card-habitacion">

                        <input 
                            type="radio"
                            name="habitacion_id"
                            value="${hab.id}"
                            ${checked}
                        >

                        <div class="info">

                            <h3>Habitación</h3>

                            <p>
                                🛏 ${hab.numero_camas} camas
                            </p>

                            <p class="precio">
                                💲${parseInt(hab.precio).toLocaleString()}
                            </p>

                            <p class="descripcion">
                                ${hab.descripcion}
                            </p>

                        </div>

                    </label>
                `;
            });

        }else{

            html = `
                <p>
                    No hay habitaciones disponibles
                </p>
            `;
        }

        contenedor.innerHTML = html;
    });
}


// 🔹 CAMBIAR CATEGORÍA
document.getElementById('categoria').addEventListener('change', function(){

    cargarHabitaciones(this.value);
});


// 🔹 CARGA AUTOMÁTICA
window.addEventListener('DOMContentLoaded', () => {

    cargarHabitaciones(

        <?= $_SESSION['reserva']['categoria_id'] ?>,

        <?= $_SESSION['reserva']['habitacion_id'] ?>

    );
});


// 🔹 VALIDACIÓN
document.querySelector("form").addEventListener("submit", function(e){

    let inicio = document.getElementById("fecha_inicio").value;

    let fin = document.getElementById("fecha_final").value;

    let habitacion = document.querySelector('input[name="habitacion_id"]:checked');

    let hoy = new Date().toISOString().split('T')[0];

    if(inicio < hoy){

        alert("La fecha inicio no puede ser menor a hoy");

        e.preventDefault();

        return;
    }

    if(fin <= inicio){

        alert("La fecha final debe ser mayor a la inicial");

        e.preventDefault();

        return;
    }

    if(!habitacion){

        alert("Debes seleccionar una habitación");

        e.preventDefault();

        return;
    }

});
</script>

</body>
</html>