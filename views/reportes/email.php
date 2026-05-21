<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f7f2;
    padding:40px;
}

.container{
    max-width:600px;
    margin:auto;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.header{
    background:#7fbf7f;
    color:white;
    text-align:center;
    padding:30px;
}

.content{
    padding:30px;
    color:#333;
}

.content h2{
    margin-bottom:15px;
}

.info{
    background:#f0f8f0;
    padding:15px;
    border-radius:8px;
    margin-top:20px;
}

.footer{
    background:#e8f5e8;
    text-align:center;
    padding:20px;
    font-size:14px;
    color:#555;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    background:#7fbf7f;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

</style>

</head>
<body>

<div class="container">

    <div class="header">
        <h1>🌴 Hotel Paraiso</h1>
    </div>

    <div class="content">

        <h2>Hola <?= $usuario['name'] ?> 👋</h2>

        <p>
            Tu reserva fue realizada correctamente.
        </p>

        <div class="info">

            <p>
                Gracias por confiar en nosotros.
            </p>

            <p>
                Esperamos que disfrutes una experiencia inolvidable.
            </p>

        </div>

        <a href="<?= SITE_URL ?>" class="btn">
            Ir al Hotel
        </a>

    </div>

    <div class="footer">
        © <?= date('Y') ?> Hotel Paraiso
    </div>

</div>

</body>
</html>