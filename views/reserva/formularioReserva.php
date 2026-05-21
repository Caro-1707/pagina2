<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <title>Reservar Habitación</title>

    <link rel="stylesheet" href="<?= SITE_URL ?>views/css/reserva.css">
</head>

<body>

<div class="container">

    <form 
        action="<?= SITE_URL ?>index.php?action=guardarReserva"
        method="POST"
        class="card"
    >

        <h2>🌿 Reservar Habitación</h2>

        <!-- FECHA INICIO -->
        <div class="input-group">

            <label>Fecha Inicio</label>

            <input 
                type="date"
                name="fecha_inicio"
                id="fecha_inicio"
                min="<?= date('Y-m-d') ?>"
                required
            >

        </div>

        <!-- FECHA FINAL -->
        <div class="input-group">

            <label>Fecha Final</label>

            <input 
                type="date"
                name="fecha_final"
                id="fecha_final"
                min="<?= date('Y-m-d') ?>"
                required
            >

        </div>

        <!-- PERSONAS -->
        <div class="input-group">

            <label>Cantidad de Personas</label>

            <input 
                type="number" 
                name="persona"
                min="1"
                max="4"
                placeholder="Ejemplo: 2"
                required
            >

        </div>

        <!-- CATEGORÍA -->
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

                    <option value="<?= $cat['id'] ?>">
                        <?= $cat['nombre'] ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- TOTAL -->
        <div class="total">

            <h3>
                💰 Total: $
                <span id="total">
                    0
                </span>
            </h3>

        </div>

        <!-- INPUT HIDDEN -->
        <input type="hidden" name="precio" id="precio_hidden">

        <!-- HABITACIONES -->
        <div id="habitaciones" class="habitaciones"></div>

        <!-- BOTÓN -->
        <button type="submit">
            Reservar Ahora
        </button>

        <!-- VOLVER -->
        <a 
            href="<?= SITE_URL ?>index.php?action=interfaz"
            class="back"
        >
            ← Volver
        </a>

    </form>

</div>

<script>

// CARGAR HABITACIONES
document.getElementById('categoria').addEventListener('change', function () {

    let categoria_id = this.value;

    let contenedor = document.getElementById('habitaciones');

    contenedor.innerHTML = "";

    if (categoria_id === '') return;

    fetch("index.php?action=getRoomsByType&categoria_id=" + categoria_id)

    .then(response => response.json())

    .then(data => {

        if (data.ok && data.data.length > 0) {

            let html = "";

            data.data.forEach(hab => {

                html += `

                <label class="card-habitacion">

                    <input 
                        type="radio"
                        name="habitacion_id"
                        value="${hab.id}"
                        data-precio="${hab.precio}"
                    >

                    <div class="info">

                        <h3>🏡 Habitación</h3>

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

            contenedor.innerHTML = html;

        } else {

            contenedor.innerHTML = `
                <p>No hay habitaciones disponibles</p>
            `;
        }
    });
});


// CALCULAR TOTAL
function calcularTotal(){

    let inicio = document.getElementById("fecha_inicio").value;

    let fin = document.getElementById("fecha_final").value;

    let habitacion = document.querySelector('input[name="habitacion_id"]:checked');

    if(!inicio || !fin || !habitacion){

        document.getElementById("total").innerText = 0;

        document.getElementById("precio_hidden").value = 0;

        return;
    }

    let fechaInicio = new Date(inicio);

    let fechaFin = new Date(fin);

    let diferencia = fechaFin - fechaInicio;

    let dias = diferencia / (1000 * 60 * 60 * 24);

    if(dias <= 0){

        document.getElementById("total").innerText = 0;

        document.getElementById("precio_hidden").value = 0;

        return;
    }

    let precio = parseFloat(habitacion.dataset.precio);

    let total = dias * precio;

    document.getElementById("total").innerText =
        total.toLocaleString();

    document.getElementById("precio_hidden").value = precio;
}

// DETECTAR CAMBIOS
document.addEventListener("change", function(e){

    if(

        e.target.id === "fecha_inicio" ||

        e.target.id === "fecha_final" ||

        e.target.name === "habitacion_id"

    ){

        calcularTotal();

    }

});


// VALIDACIÓN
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