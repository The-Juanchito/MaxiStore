<?php
require_once __DIR__.'/config.php';
mysqli_report(MYSQLI_REPORT_OFF);
$conexion=new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME,DB_PORT);
if($conexion->connect_error) exit('Error de conexión. Revisa php/config.php y la base de datos: '.htmlspecialchars($conexion->connect_error));
$conexion->set_charset('utf8mb4');
if(session_status()===PHP_SESSION_NONE) session_start();
