<?php
class database {
    public static function Conectar() {
        try {
            $env = parse_ini_file(__DIR__ . '/../.env');
            $host = $env['DB_HOST'];
            $baseDeDatos = $env['DB_NAME'];
            $usuario = $env['DB_USER'];
            $password = $env['DB_PASS'];

            $conexion = new PDO(
                "mysql:host=$host;dbname=$baseDeDatos;charset=utf8",
                $usuario,
                $password
            );

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexion;
        } catch (PDOException $error) {
            echo "Error al conectar con la base de datos: " . $error->getMessage();
            exit; 
        }
    }
}
?>