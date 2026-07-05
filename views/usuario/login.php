<?php
date_default_timezone_set('America/Panama');
function fecha() {
    $m = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    return date('j') . ' de ' . $m[date('n')-1] . ' del ' . date('Y');
}
function hora() {
    return date('g:i a');
}
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="top-bar">
                <div class="top-bar-left">
                    <div class="circulo-verde"></div>
                    <span>Sistema en Linea</span>
                </div>
                <div class="top-bar-right">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?= fecha() ?></span>
                    <span class="bullet">•</span>
                    <span><?= hora() ?></span>
                    <span class="pipe">|</span>
                    <button class="modo-btn" onclick="toggleModo()"><i class="fas fa-sun" id="icono-modo"></i></button>
                </div>
            </div>
            <div class="login-body">
                <div class="login-left">
                    <img src="../../assets/img/1.png" alt="Fondo">
                </div>
                <div class="login-right">
                    <h1>Bienvenido</h1>
                    <div class="linea"></div>
                    <p>Ingrese para administrar la plantilla</p>
                    <form action="inicio.php">
                        <label>Usuario</label>
                        <div class="input-group">
                            <i class="fas fa-user"></i>
                            <input type="text" name="usuario" placeholder="Ingrese su nombre de usuario">
                        </div>
                        <label>Contraseña</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="contrasena" id="pass" placeholder="Ingrese su contraseña">
                            <i class="fas fa-eye toggle-pass" onclick="togglePass()"></i>
                        </div>
                        <button type="submit">Ingresar</button>
                    </form>
                    <div class="divider">
                        <span></span>
                        <i class="fas fa-shield-halved"></i>
                        <span></span>
                    </div>
                    <p class="autorizado">Solo personal autorizado</p>
                </div>
            </div>
        </div>
    </div>
<script src="../../assets/js/main.js"></script>
</body>
</html>
